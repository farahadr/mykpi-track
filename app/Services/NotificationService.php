<?php

namespace App\Libraries;

use App\Models\NotificationModel;
use Config\Services;

class NotificationService
{
    public static function notify($userId, $email, $message)
    {
        // 1. Save notification to DB
        $notificationModel = new NotificationModel();
        $notificationModel->insert([
            'user_id' => $userId,
            'message' => $message,
            'is_read' => 0
        ]);

        // 2. Send email
        $emailService = Services::email();
        $emailService->setTo($email);
        $emailService->setSubject('MyKPI Track Notification');
        $emailService->setMessage($message);
        try {
            $sent = $emailService->send();
            if (! $sent) {
                log_message('error', 'Services\NotificationService: email send failed for ' . $email . ' - ' . $emailService->printDebugger(['headers']));
            } else {
                log_message('debug', 'Services\NotificationService: email sent to ' . $email);
            }
        } catch (\Throwable $e) {
            log_message('error', 'Services\\NotificationService: exception while sending email to ' . $email . ' - ' . $e->getMessage());
        }
    }
}
