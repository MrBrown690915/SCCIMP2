<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogService
{
    public static function log(string $accion, ? string $modulo = null, ?string $ipAddress = null, ?int $user_id = null): void
    {
        ActivityLog::create([
            'user_id' => $user_id ?? Auth::user()->id,
            'accion' => $accion,
            'modulo' => $modulo,
            'ip_address' => $ipAddress ?? request()->ip()
        ]);
    }
}
