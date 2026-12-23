<?php

namespace App\Services;

use App\Models\Agent;
use App\Models\AgentPoint;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AgentService
{
    public function __construct(private AuditLogService $auditLog) {}

    public function createAgentAndPoint(User $admin, array $data): array
    {
        return DB::transaction(function () use ($admin, $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => trim($data['email']),
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? ($data['location'] ?? null),
                'role' => 'agent',
                'status' => 'active',
                'must_change_password' => true,
                'password' => $data['password'],
            ]);

            if ($role = Role::where('slug', 'agent')->first()) {
                $user->roles()->syncWithoutDetaching([$role->id]);
            }

            $agent = Agent::create([
                'user_id' => $user->id,
                'agent_code' => 'AGT-' . strtoupper(Str::random(6)),
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? ($data['location'] ?? null),
                'nid_number' => $data['nid_number'] ?? null,
                'status' => 'active',
                'created_by' => $admin->id,
            ]);

            $agentPoint = AgentPoint::create([
                'user_id' => $user->id,
                'agent_id' => $agent->id,
                'area_id' => $data['area_id'] ?? null,
                'point_code' => 'AP-' . strtoupper(Str::random(6)),
                'name' => $data['point_name'] ?? $data['name'],
                'location' => $data['location'],
                'phone' => $data['phone'] ?? null,
                'email' => trim($data['email']),
                'opening_time' => $data['opening_time'] ?? '09:00',
                'closing_time' => $data['closing_time'] ?? '21:00',
                'is_active' => true,
                'status' => 'active',
            ]);

            $agentPoint->assignedUsers()->attach($user->id, [
                'is_primary' => true,
                'assigned_at' => now(),
            ]);

            $this->auditLog->log($admin, 'agent_and_point_created', 'agents', AgentPoint::class, $agentPoint->id);

            return ['user' => $user, 'agent' => $agent, 'agent_point' => $agentPoint];
        });
    }
}
