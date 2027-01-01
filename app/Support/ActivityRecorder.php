<?php

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Event;

class ActivityRecorder
{
    public static function register(): void
    {
        foreach (['created', 'updated', 'deleted'] as $action) {
            Event::listen("eloquent.{$action}: *", function (string $event, array $data) use ($action) {
                self::record($action, $data[0]);
            });
        }
    }

    private static function record(string $action, $model): void
    {
        if ($model instanceof ActivityLog || ! str_starts_with(get_class($model), 'App\\Models\\') || ! auth()->check()) {
            return;
        }

        $fields = array_diff(
            array_keys($action === 'updated' ? $model->getChanges() : []),
            ['password', 'remember_token', 'updated_at']
        );

        if ($action === 'updated' && ! $fields && ! $model->wasChanged('password')) {
            return;
        }

        try {
            ActivityLog::create([
                'user_name' => auth()->user()->name,
                'action' => $action,
                'model' => class_basename($model),
                'model_id' => $model->getKey(),
                'fields' => implode(', ', $fields),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
