<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View
    {
        $portal = $request->route('portal') ?? match (true) {
            $request->is('supplier/login') => 'supplier',
            $request->is('agent/login') => 'agent',
            $request->is('admin/login') => 'admin',
            default => 'general',
        };

        return view('auth.login', compact('portal'));
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginInput = trim($data['login']);

        // Allow login by email, phone, customer_uid, or assigned card_number
        $user = User::where('email', $loginInput)
            ->orWhere('phone', $loginInput)
            ->orWhere('customer_uid', $loginInput)
            ->first();

        if (! $user) {
            $card = Card::where('card_number', $loginInput)->whereNotNull('user_id')->first();
            if ($card) {
                $user = $card->user;
            }
        }

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return back()->withInput($request->only('login'))
                ->withErrors(['login' => 'সঠিক ইমেইল/ফোন/আইডি অথবা পাসওয়ার্ড দিন।']);
        }

        if ($user->status !== 'active') {
            return back()->withInput($request->only('login'))
                ->withErrors(['login' => 'আপনার অ্যাকাউন্টটি বর্তমানে নিষ্ক্রিয় রয়েছে।']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    public function showCustomerRegister(): View
    {
        return view('auth.register-customer');
    }

    public function registerCustomer(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'card_number' => ['required', 'string', 'max:64'],
            'phone' => ['required', 'string', 'max:32', 'unique:users,phone'],
            'customer_uid' => ['required', 'string', 'max:64', 'unique:users,customer_uid'],
            'address' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'card_number.required' => 'কার্ড নাম্বার অবশ্যই দিতে হবে।',
            'phone.unique' => 'এই ফোন নাম্বারটি ইতিমধ্যে ব্যবহৃত হয়েছে।',
            'customer_uid.unique' => 'এই আইডিটি ইতিমধ্যে ব্যবহৃত হয়েছে।',
        ]);

        $card = Card::where('card_number', trim($data['card_number']))->first();

        if (! $card) {
            return back()->withInput()
                ->withErrors(['card_number' => 'এই কার্ড নাম্বারটি সঠিক নয়। অ্যাডমিন থেকে ইস্যুকৃত বৈধ কার্ড নাম্বার দিন।']);
        }

        if ($card->status !== 'available' || $card->user_id !== null) {
            return back()->withInput()
                ->withErrors(['card_number' => 'এই কার্ড নাম্বারটি ইতিমধ্যে ব্যবহৃত হয়েছে অথবা নিষ্ক্রিয় আছে।']);
        }

        $user = DB::transaction(function () use ($data, $card) {
            $user = User::create([
                'name' => $data['name'],
                'phone' => trim($data['phone']),
                'customer_uid' => trim($data['customer_uid']),
                'address' => $data['address'] ?? null,
                'role' => 'customer',
                'status' => 'active',
                'password' => $data['password'],
            ]);

            $card->update([
                'status' => 'used',
                'user_id' => $user->id,
                'used_at' => now(),
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('customer.dashboard')
            ->with('success', 'অভিনন্দন! আপনার কার্ড নাম্বার দিয়ে কাস্টমার রেজিস্ট্রেশন সফল হয়েছে।');
    }

    public function showSupplierRegister(): View
    {
        return view('auth.register-supplier');
    }

    public function registerSupplier(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'business_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:32', 'unique:users,phone'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'address' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'business_name' => $data['business_name'],
            'phone' => trim($data['phone']),
            'email' => trim($data['email']),
            'address' => $data['address'],
            'role' => 'supplier',
            'status' => 'active',
            'password' => $data['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('supplier.dashboard')
            ->with('success', 'সাপ্লাইয়ার রেজিস্ট্রেশন সফল হয়েছে! এখন আপনি অ্যাডমিনের কাছে খাবার সাবমিট করতে পারবেন।');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'সফলভাবে লগআউট হয়েছেন।');
    }

    public function redirectDashboard(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('login');
        }

        return $this->redirectByRole($user);
    }

    private function redirectByRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'supplier' => redirect()->route('supplier.dashboard'),
            'agent' => redirect()->route('agent.dashboard'),
            default => redirect()->route('customer.dashboard'),
        };
    }
}
