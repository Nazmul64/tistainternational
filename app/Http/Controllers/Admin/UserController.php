<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with('card')
            ->withCount('orders')
            ->where('role', 'customer')
            ->latest();

        if ($request->filled('search')) {
            $s = trim((string) $request->string('search'));
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")
                    ->orWhere('customer_uid', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $users = $query->paginate(25)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function toggleBlock(User $user): RedirectResponse
    {
        abort_unless($user->role === 'customer', 404);

        $newStatus = $user->status === 'active' ? 'blocked' : 'active';
        $user->update(['status' => $newStatus]);

        $label = $newStatus === 'blocked' ? 'ব্লক করা হয়েছে' : 'আনব্লক (সক্রিয়) করা হয়েছে';

        return back()->with('success', "ইউজার ({$user->name}) সফলভাবে {$label}।");
    }
}
