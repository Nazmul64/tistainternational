<?php

namespace App\Services;

use App\Models\User;
use App\Models\WelfareApplication;
use App\Models\WelfareDisbursement;
use App\Models\WelfareVerification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WelfareService
{
    public function __construct(
        private FinanceService $financeService,
        private AuditLogService $auditLog
    ) {}

    public function verifyApplication(WelfareApplication $application, User $officer, string $result, ?string $remarks = null): WelfareVerification
    {
        return DB::transaction(function () use ($application, $officer, $result, $remarks) {
            $verification = WelfareVerification::create([
                'welfare_application_id' => $application->id,
                'verified_by' => $officer->id,
                'verification_type' => 'field_verification',
                'verification_result' => $result,
                'remarks' => $remarks,
                'verified_at' => now(),
            ]);

            $application->update([
                'application_status' => $result === 'passed' ? 'admin_review' : 'rejected',
            ]);

            $this->auditLog->log($officer, 'welfare_verified', 'welfare', WelfareApplication::class, $application->id);

            return $verification;
        });
    }

    public function approveAndDisburse(WelfareApplication $application, User $admin, float $approvedAmount, string $method = 'bKash'): WelfareDisbursement
    {
        return DB::transaction(function () use ($application, $admin, $approvedAmount, $method) {
            $disbursement = WelfareDisbursement::create([
                'welfare_application_id' => $application->id,
                'member_id' => $application->member_id,
                'approved_amount' => $approvedAmount,
                'disbursed_amount' => $approvedAmount,
                'disbursement_method' => $method,
                'transaction_reference' => 'WLF-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'disbursed_by' => $admin->id,
                'disbursed_at' => now(),
            ]);

            $application->update(['application_status' => 'distributed']);

            $account = $this->financeService->getDefaultAccount();
            $this->financeService->postTransaction(
                accountId: $account->id,
                transactionType: 'welfare_disbursement',
                debit: $approvedAmount,
                credit: 0,
                debitAccountName: 'Social Welfare Expense',
                creditAccountName: $account->account_name,
                referenceType: WelfareDisbursement::class,
                referenceId: $disbursement->id,
                description: "Welfare disbursement for {$application->application_number}",
                actor: $admin
            );

            $this->auditLog->log($admin, 'welfare_disbursed', 'welfare', WelfareDisbursement::class, $disbursement->id);

            return $disbursement;
        });
    }
}
