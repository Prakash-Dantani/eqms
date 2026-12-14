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
        ?int $documentVersionId = null,
        ?string $description = null,
        ?array $oldData = null,
        ?array $newData = null,
        ?int $performedBy = null
    ): DocumentAuditLog {

        return DocumentAuditLog::create([

            'document_id'          => $documentId,

            'document_version_id'  => $documentVersionId,

            'action'               => strtoupper($action),

            'performed_by'         => $performedBy ?? Auth::id(),

            'description'          => $description,

            'remarks'              => $description,

            'old_data'             => $oldData
                ? json_encode($oldData, JSON_UNESCAPED_UNICODE)
                : null,

            'new_data'             => $newData
                ? json_encode($newData, JSON_UNESCAPED_UNICODE)
                : null,

            'ip_address'           => request()->ip(),

            'browser'              => request()->userAgent(),

            'user_agent'           => request()->userAgent(),

            'operating_system'     => PHP_OS_FAMILY,

            'device_type'          => $this->deviceType(),

        ]);
    }

    /**
     * Document History
     */
    public function getDocumentLogs(int $documentId)
    {
        return DocumentAuditLog::with('user')
            ->where('document_id', $documentId)
            ->latest('created_at')
            ->paginate(20);
    }

    /**
     * Version History
     */
    public function getVersionLogs(int $versionId)
    {
        return DocumentAuditLog::with('user')
            ->where('document_version_id', $versionId)
            ->latest('created_at')
            ->get();
    }

    /**
     * Latest Activity
     */
    public function getLatestLog(int $documentId)
    {
        return DocumentAuditLog::where('document_id', $documentId)
            ->latest()
            ->first();
    }

    /**
     * Device Type
     */
    private function deviceType(): string
    {
        $agent = strtolower(request()->userAgent() ?? '');

        if (str_contains($agent, 'mobile')) {
            return 'Mobile';
        }

        if (str_contains($agent, 'tablet')) {
            return 'Tablet';
        }

        return 'Desktop';
    }
}