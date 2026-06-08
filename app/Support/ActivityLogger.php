<?php

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class ActivityLogger
{
    public static function log(string $action, ?Model $subject = null, array $changes = [], ?string $label = null): void
    {
        try {
            ActivityLog::create([
                'user_id' => Auth::check() ? Auth::id() : null,
                'action' => $action,
                'subject_type' => $subject?->getMorphClass(),
                'subject_id' => $subject?->getKey(),
                'subject_label' => $label ?? self::guessLabel($subject),
                'changes' => empty($changes) ? null : $changes,
                'ip_address' => request()?->ip(),
                'user_agent' => substr(request()?->userAgent() ?? '', 0, 255),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Fail silently to never break primary flow.
            report($e);
        }
    }

    protected static function guessLabel(?Model $subject): ?string
    {
        if (!$subject) return null;
        foreach (['name','title','email','id'] as $attr) {
            if (isset($subject->$attr)) return (string)$subject->$attr;
        }
        return null;
    }
}
