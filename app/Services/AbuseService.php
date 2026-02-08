<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Carbon;

class AbuseService
{
    public function checkRegistrationAbuse(string $ip): void
    {
        $recent = User::query()
            ->where('last_ip', $ip)
            ->where('created_at', '>=', Carbon::now()->subDay())
            ->count();

        if ($recent >= 5) {
            AuditLog::query()->create([
                'action' => 'suspicious_registration_ip',
                'context' => ['ip' => $ip, 'count_24h' => $recent],
                'ip_address' => $ip,
            ]);
        }
    }

    public function logSuspicious(string $action, array $context, ?int $userId, ?string $ip): void
    {
        AuditLog::query()->create([
            'user_id' => $userId,
            'action' => $action,
            'context' => $context,
            'ip_address' => $ip,
        ]);
    }
}
