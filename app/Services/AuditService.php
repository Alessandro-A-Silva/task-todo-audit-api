<?php

use App\Models\ActivityLog;
use illuminate\Database\Eloquent\Model;
use app\Models\User;

class AuditService
{
    public function log(?User $user, Model $model, string $action, ?array $old = null, ?array $new = null): void
    {
        ActivityLog::create([
            'user_id' => $user?->id,
            'action' => $action,
            'auditable_type' => get_class($model),
            'auditable_id' => $model->getKey(),
            'old_values' => $old,
            'new_values' => $new,
        ]);
    }
}