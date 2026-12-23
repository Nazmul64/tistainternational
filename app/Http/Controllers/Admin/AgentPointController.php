<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgentPoint;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AgentPointController extends Controller
{
    public function index(): View
    {
        $agentPoints = AgentPoint::with('user')
            ->withCount(['orders', 'dispatches'])
            ->latest()
            ->get();

        return view('admin.agents.index', compact('agentPoints'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32', 'unique:users,phone'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => trim($data['email']),
                'phone' => ! empty($data['phone']) ? trim($data['phone']) : null,
                'address' => $data['location'],
                'role' => 'agent',
                'status' => 'active',
                'password' => $data['password'],
            ]);

            AgentPoint::create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'location' => $data['location'],
                'phone' => $data['phone'] ?? null,
                'email' => trim($data['email']),
                'is_active' => true,
                'status' => 'active',
            ]);
        });

        return back()->with('success', "এজেন্ট পয়েন্ট ({$data['name']}) তৈরি হয়েছে! এজেন্ট এখন ইমেইল ও পাসওয়ার্ড দিয়ে ড্যাশবোর্ডে লগইন করতে পারবেন।");
    }

    public function update(Request $request, AgentPoint $agentPoint): RedirectResponse
    {
        $userId = $agentPoint->user_id;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32', 'unique:users,phone,' . $userId],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $userId],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        DB::transaction(function () use ($agentPoint, $data) {
            $agentPoint->update([
                'name' => $data['name'],
                'location' => $data['location'],
                'phone' => $data['phone'] ?? null,
                'email' => trim($data['email']),
            ]);

            if ($agentPoint->user) {
                $userUpdate = [
                    'name' => $data['name'],
                    'email' => trim($data['email']),
                    'phone' => ! empty($data['phone']) ? trim($data['phone']) : null,
                    'address' => $data['location'],
                ];
                if (! empty($data['password'])) {
                    $userUpdate['password'] = $data['password'];
                }
                $agentPoint->user->update($userUpdate);
            }
        });

        return back()->with('success', "এজেন্ট পয়েন্ট ({$agentPoint->name}) সফলভাবে আপডেট করা হয়েছে।");
    }

    public function toggle(AgentPoint $agentPoint): RedirectResponse
    {
        $newState = ! $agentPoint->is_active;
        $agentPoint->update(['is_active' => $newState, 'status' => $newState ? 'active' : 'inactive']);
        $agentPoint->user?->update(['status' => $newState ? 'active' : 'inactive']);

        return back()->with('success', 'এজেন্ট পয়েন্ট স্ট্যাটাস আপডেট করা হয়েছে।');
    }

    public function destroy(AgentPoint $agentPoint): RedirectResponse
    {
        $user = $agentPoint->user;
        $agentPoint->delete();
        $user?->delete();

        return back()->with('success', 'এজেন্ট পয়েন্ট মুছে ফেলা হয়েছে।');
    }
}
