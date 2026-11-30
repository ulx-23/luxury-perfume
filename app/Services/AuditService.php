<?php

namespace App\Services;

use App\Models\AuditLogModel;
use App\Models\NotificationModel;

class AuditService
{
    public static function log(
        string $action,
        string $module,
        ?string $description = null,
        ?string $targetType = null,
        string|int|null $targetId = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): void {
        try {
            $user = session()->get('auth_user');
            $req  = service('request');

            $model = new AuditLogModel();
            $model->insert([
                'user_id'     => $user['id'] ?? null,
                'user_name'   => $user['full_name'] ?? 'System/Guest',
                'user_role'   => $user['role_name'] ?? 'guest',
                'action'      => $action,
                'module'      => $module,
                'target_type' => $targetType,
                'target_id'   => $targetId !== null ? (string) $targetId : null,
                'description' => $description,
                'old_values'  => $oldValues !== null ? json_encode($oldValues, JSON_UNESCAPED_UNICODE) : null,
                'new_values'  => $newValues !== null ? json_encode($newValues, JSON_UNESCAPED_UNICODE) : null,
                'ip_address'  => method_exists($req, 'getIPAddress') ? $req->getIPAddress() : '127.0.0.1',
                'user_agent'  => method_exists($req, 'getUserAgent') ? substr((string) $req->getUserAgent(), 0, 250) : 'CLI',
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'AuditService error: ' . $e->getMessage());
        }
    }

    public static function notifyUser(
        ?int $userId,
        string $type,
        string $title,
        string $message,
        ?string $actionUrl = null,
        ?string $targetRole = null
    ): void {
        try {
            $notif = new NotificationModel();
            $notif->insert([
                'user_id'     => $userId,
                'target_role' => $targetRole,
                'type'        => $type,
                'title'       => $title,
                'message'     => $message,
                'action_url'  => $actionUrl,
                'is_read'     => 0,
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Notification error: ' . $e->getMessage());
        }
    }
}
