<?php

namespace App\Services;

use App\Models\ErpNotification;

class NotificationService
{
    public function notify(
        int $userId,
        string $title,
        string $message,
        string $type = 'system',
        ?string $referenceType = null,
        ?int $referenceId = null
    ): ErpNotification {
        return ErpNotification::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'notification_type' => $type,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
        ]);
    }
}
