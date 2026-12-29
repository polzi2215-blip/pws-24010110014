<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuditObserver
{
    private function writeLog(Model $model, string $action, array $changes): void
    {
        $entity = match (class_basename($model)) {
            'Province' => 'province',
            'City' => 'city',
            'District' => 'district',
            default => null,
        };

        if (!$entity || empty($changes)) {
            return;
        }

        Log::channel('audit')->info("{$entity}.{$action}", [
            'user_id' => Auth::guard('api')->id(),
            'id' => $model->getKey(),
            'changes' => $changes,
        ]);
    }

    public function created(Model $model): void
    {
        $changes = [];

        foreach ($model->getAttributes() as $key => $value) {
            if (in_array($key, ['id', 'created_at', 'updated_at', 'deleted_at'])) {
                continue;
            }

            $changes[$key] = [
                'old' => null,
                'new' => $value,
            ];
        }

        $this->writeLog($model, 'created', $changes);
    }

    public function updated(Model $model): void
    {
        $changes = [];

        foreach ($model->getChanges() as $key => $value) {
            if (in_array($key, ['id', 'created_at', 'updated_at', 'deleted_at'])) {
                continue;
            }

            $changes[$key] = [
                'old' => $model->getOriginal($key),
                'new' => $value,
            ];
        }

        $this->writeLog($model, 'updated', $changes);
    }

    public function deleted(Model $model): void
    {
        $changes = [];

        foreach ($model->getAttributes() as $key => $value) {
            if (in_array($key, ['id', 'created_at', 'updated_at', 'deleted_at'])) {
                continue;
            }

            $changes[$key] = [
                'old' => $value,
                'new' => null,
            ];
        }

        $this->writeLog($model, 'deleted', $changes);
    }

    public function restored(Model $model): void
    {
        $changes = [];

        foreach ($model->getAttributes() as $key => $value) {
            if (in_array($key, ['id', 'created_at', 'updated_at', 'deleted_at'])) {
                continue;
            }

            $changes[$key] = [
                'old' => null,
                'new' => $value,
            ];
        }

        $this->writeLog($model, 'restored', $changes);
    }
}