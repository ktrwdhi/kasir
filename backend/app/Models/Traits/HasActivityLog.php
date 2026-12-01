<?php

namespace App\Models\Traits;

use App\Models\activity_log;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;

trait HasActivityLog
{
    protected static function bootHasActivityLog(): void
    {
        $modelClass = static::class;

        // CREATE
        Event::listen(
            "eloquent.created: {$modelClass}",
            function (Model $model) {
                self::writeActivityLog(
                    $model,
                    'CREATE',
                    null,
                    self::filterValues($model->getAttributes())
                );
            }
        );

        // UPDATE
        Event::listen(
            "eloquent.updated: {$modelClass}",
            function (Model $model) {
                $changes = $model->getChanges();

                $oldValues = [];
                $newValues = [];

                foreach ($changes as $key => $value) {
                    if (in_array($key, [
                        'updated_at',
                        'created_at',
                        'password',
                        'remember_token',
                        'api_token',
                        'access_token',
                    ])) {
                        continue;
                    }

                    $oldValues[$key] = $model->getRawOriginal($key);
                    $newValues[$key] = $value;
                }

                if (!empty($newValues)) {
                    self::writeActivityLog(
                        $model,
                        'UPDATE',
                        self::filterValues($oldValues),
                        self::filterValues($newValues)
                    );
                }
            }
        );

        // DELETE
        Event::listen(
            "eloquent.deleted: {$modelClass}",
            function (Model $model) {
                self::writeActivityLog(
                    $model,
                    'DELETE',
                    self::filterValues($model->getAttributes()),
                    null
                );
            }
        );
    }

    protected static function filterValues(array $values): array
    {
        return collect($values)
            ->except([
                'password',
                'remember_token',
                'api_token',
                'access_token',
            ])
            ->toArray();
    }

    protected static function writeActivityLog(
        Model $model,
        string $action,
        ?array $oldValues,
        ?array $newValues
    ): void {
        activity_log::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'subject_type' => get_class($model),
            'subject_id' => $model->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
        ]);
    }
}
