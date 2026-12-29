<?php

namespace App\Models;

trait Auditable
{
    protected static function bootAuditable(): void
    {
        foreach (['created', 'updated', 'deleted'] as $event) {
            static::$event(function ($model) use ($event) {
                if (auth()->check()) {
                    AuditLog::create([
                        'actor_user_id' => auth()->id(),
                        'action' => $event,
                        'entity_type' => class_basename($model),
                        'entity_id' => $model->getKey(),
                    ]);
                }
            });
        }
    }
}
