<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(): View
    {
        $suppliers = User::with('supplier')
            ->withCount('supplierFoods')
            ->where('role', 'supplier')
            ->latest()
            ->get();

        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'business_name' => ['required', 'string', 'max:180'],
            'phone' => ['required', 'string', 'max:32', 'unique:users,phone'],
            'email' => ['required', 'email', 'max:191', 'unique:users,email'],
            'address' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        DB::transaction(function () use ($request, $data) {
            $user = User::create([
                'name' => $data['name'],
                'business_name' => $data['business_name'],
                'phone' => trim($data['phone']),
                'email' => trim($data['email']),
                'address' => $data['address'] ?? null,
                'role' => 'supplier',
                'status' => 'active',
                'password' => $data['password'],
            ]);

            if ($role = Role::where('slug', 'supplier')->first()) {
                $user->roles()->syncWithoutDetaching([$role->id]);
            }

            Supplier::create([
                'user_id' => $user->id,
                'supplier_code' => 'SUP-' . strtoupper(Str::random(6)),
                'company_name' => $data['business_name'],
                'contact_person' => $data['name'],
                'phone' => trim($data['phone']),
                'email' => trim($data['email']),
                'business_address' => $data['address'] ?? null,
                'approval_status' => 'approved',
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
            ]);
        });

        return back()->with('success', "সাপ্লাইয়ার ({$data['business_name']}) সফলভাবে তৈরি হয়েছে! এখন ইমেইল ও পাসওয়ার্ড দিয়ে লগইন করতে পারবেন।");
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'supplier', 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'business_name' => ['required', 'string', 'max:180'],
            'phone' => ['required', 'string', 'max:32', 'unique:users,phone,' . $user->id],
            'email' => ['required', 'email', 'max:191', 'unique:users,email,' . $user->id],
            'address' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        DB::transaction(function () use ($user, $data) {
            $updateData = [
                'name' => $data['name'],
                'business_name' => $data['business_name'],
                'phone' => trim($data['phone']),
                'email' => trim($data['email']),
                'address' => $data['address'] ?? null,
            ];
            if (! empty($data['password'])) {
                $updateData['password'] = $data['password'];
            }
            $user->update($updateData);

            $user->supplier?->update([
                'company_name' => $data['business_name'],
                'contact_person' => $data['name'],
                'phone' => trim($data['phone']),
                'email' => trim($data['email']),
                'business_address' => $data['address'] ?? null,
            ]);
        });

        return back()->with('success', "সাপ্লাইয়ার ({$data['business_name']}) সফলভাবে আপডেট করা হয়েছে।");
    }

    public function toggle(User $user): RedirectResponse
    {
        abort_unless($user->role === 'supplier', 404);

        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $user->update(['status' => $newStatus]);
        $user->supplier?->update(['approval_status' => $newStatus === 'active' ? 'approved' : 'suspended']);

        return back()->with('success', 'সাপ্লাইয়ার স্ট্যাটাস আপডেট করা হয়েছে।');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_unless($user->role === 'supplier', 404);

        $user->supplier?->delete();
        $user->delete();

        return back()->with('success', 'সাপ্লাইয়ার মুছে ফেলা হয়েছে।');
    }
}
