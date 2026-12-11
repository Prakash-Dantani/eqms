<?php

namespace App\Services\DMS;

use App\Models\DocumentAuditLog;
use Illuminate\Support\Facades\Auth;

class AuditLogService
{
    /**
     * Create Audit Log
     */
    public function log(
        int $documentId,
        string $action,
        ?string $description = null,
        ?int $userId = null,
        ?array $oldData = null,
        ?array $newData = null
    ): DocumentAuditLog {

        return DocumentAuditLog::create([
            'document_id' => $documentId,
            'action' => strtoupper($action),
            'performed_by' => $userId ?? Auth::id(),
            'description' => $description,
            'old_data' => $oldData ? json_encode($oldData) : null,
            'new_data' => $newData ? json_encode($newData) : null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function createAuditLog(
        int $documentId,
        int $versionId,
        string $action,
        string $remarks = null
    ): void {

        DocumentAuditLog::create([

            'document_id' => $documentId,

            'document_version_id' => $versionId,

            'action' => $action,

            'performed_by' => Auth::id(),

            'remarks' => $remarks,

            'ip_address' => request()->ip(),

            'browser' => request()->userAgent(),

            'operating_system' => php_uname('s'),

            'device_type' => $this->deviceType(),

        ]);
    }

    private function deviceType(): string
    {
        $agent = strtolower(request()->userAgent());

        if (str_contains($agent, 'mobile')) {
            return 'Mobile';
        }

        if (str_contains($agent, 'tablet')) {
            return 'Tablet';
        }

        return 'Desktop';
    }
}
