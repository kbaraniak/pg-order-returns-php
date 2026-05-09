<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AuditLogger
{
    public static function log(
        string $loggableType,
        string|int $loggableId,
        string $action,
        array $oldValue = [],
        array $newValue = [],
        ?string $actorType = null,
        string|int|null $actorId = null
    ): void {
        if (! DB::getSchemaBuilder()->hasTable('audit_logs')) {
            return;
        }

        DB::table('audit_logs')->insert([
            'id' => (string) Str::uuid(),
            'loggable_type' => $loggableType,
            'loggable_id' => (string) $loggableId,
            'action' => $action,
            'old_value' => json_encode($oldValue, JSON_UNESCAPED_UNICODE),
            'new_value' => json_encode($newValue, JSON_UNESCAPED_UNICODE),
            'actor_type' => $actorType,
            'actor_id' => $actorId !== null ? (string) $actorId : null,
            'timestamp' => now(),
        ]);
    }
}
