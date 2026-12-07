<?php

namespace App\Services;

use App\Models\JournalAudit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditService
{
    public static function log(
        string $action,
        string $entite,
        ?int $entiteId = null,
        ?array $avant = null,
        ?array $apres = null,
        ?int $userId = null,
        ?string $ip = null
    ): JournalAudit {
        return JournalAudit::query()->create([
            'user_id' => $userId ?? Auth::id(),
            'action' => $action,
            'entite' => $entite,
            'entite_id' => $entiteId,
            'avant' => $avant,
            'apres' => $apres,
            'adresse_ip' => $ip ?? Request::ip(),
        ]);
    }
}