<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class AdminDisputeService
{
    public static function resolveCase(string $caseId, string $decision, ?string $adminId = null, ?string $note = null): bool
    {
        $decision = trim(mb_strtolower($decision));
        if (! in_array($decision, ['approved', 'rejected'], true)) {
            return false;
        }

        return DB::transaction(function () use ($caseId, $decision, $adminId, $note) {
            $resolved = self::resolveInTable('reklamacje', $caseId, $decision, $adminId, $note);
            if (! $resolved) {
                $resolved = self::resolveInTable('zwroty', $caseId, $decision, $adminId, $note);
            }

            return $resolved;
        });
    }

    protected static function resolveInTable(string $table, string $caseId, string $decision, ?string $adminId, ?string $note): bool
    {
        if (! DB::getSchemaBuilder()->hasTable($table)) {
            return false;
        }

        $row = DB::table($table)->where('id', $caseId)->first();
        if (! $row) {
            return false;
        }

        if (DB::getSchemaBuilder()->hasColumn($table, 'admin_status') && ($row->admin_status ?? null) === 'resolved') {
            return true;
        }

        $update = [];
        if (DB::getSchemaBuilder()->hasColumn($table, 'admin_status')) {
            $update['admin_status'] = 'resolved';
        }
        if (DB::getSchemaBuilder()->hasColumn($table, 'admin_decision')) {
            $update['admin_decision'] = $decision;
        }
        if (DB::getSchemaBuilder()->hasColumn($table, 'seller_response') && $note !== null) {
            $update['seller_response'] = $note;
        }
        if (DB::getSchemaBuilder()->hasColumn($table, 'resolved_at')) {
            $update['resolved_at'] = now();
        }
        if (DB::getSchemaBuilder()->hasColumn($table, 'resolved_by')) {
            $update['resolved_by'] = $adminId;
        }

        if ($update !== []) {
            DB::table($table)->where('id', $caseId)->update($update);
        }

        $orderId = (string) $row->nr_zamowienia;

        if ($decision === 'approved') {
            $paymentId = DB::table('platnosci')
                ->where('zamowienie_id', $orderId)
                ->orderBy('data', 'desc')
                ->value('id');

            if ($paymentId) {
                DB::table('platnosci')->where('id', $paymentId)->update([
                    'status' => 'zwrócona',
                    'data' => now(),
                ]);
            }
        }

        AuditLogger::log(
            loggableType: $table,
            loggableId: $caseId,
            action: 'admin_resolve',
            oldValue: [
                'admin_status' => $row->admin_status ?? null,
                'admin_decision' => $row->admin_decision ?? null,
            ],
            newValue: [
                'admin_status' => 'resolved',
                'admin_decision' => $decision,
            ],
            actorType: 'admin',
            actorId: $adminId
        );

        DomainEventNotifier::notifyComplaintResolved($orderId, $decision);

        return true;
    }
}
