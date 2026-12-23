<?php

namespace App\Services;

use App\Models\EmiInstallment;
use App\Models\EmiPayment;
use App\Models\EmiPlan;
use App\Models\Sponsorship;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class EmiService
{
    public function __construct(
        private FinanceService $financeService,
        private AuditLogService $auditLog
    ) {}

    public function createEmiPlan(Sponsorship $sponsorship, User $admin, array $data): EmiPlan
    {
        if ($sponsorship->approval_status !== 'approved') {
            throw new RuntimeException('EMI Plan cannot be created without an approved Sponsorship.');
        }

        return DB::transaction(function () use ($sponsorship, $admin, $data) {
            $principal = (float) $sponsorship->amount_bdt;
            $months = (int) $data['total_installments'];
            $interestRate = (float) ($data['interest_rate'] ?? 0);
            $graceMonths = (int) ($data['grace_period_months'] ?? 0);

            $totalInterest = round($principal * ($interestRate / 100), 2);
            $totalPayable = round($principal + $totalInterest, 2);
            $monthlyAmount = round($totalPayable / $months, 2);
            $startDate = Carbon::parse($data['start_date'] ?? now()->addMonths($graceMonths + 1));
            $endDate = (clone $startDate)->addMonths($months - 1);

            $plan = EmiPlan::create([
                'sponsorship_id' => $sponsorship->id,
                'member_id' => $sponsorship->member_id,
                'principal_amount' => $principal,
                'currency' => $sponsorship->currency,
                'total_installments' => $months,
                'installment_amount' => $monthlyAmount,
                'interest_type' => $data['interest_type'] ?? 'none',
                'interest_rate' => $interestRate,
                'total_payable' => $totalPayable,
                'grace_period_months' => $graceMonths,
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'status' => 'active',
            ]);

            $monthlyPrincipal = round($principal / $months, 2);
            $monthlyInterest = round($totalInterest / $months, 2);

            for ($i = 1; $i <= $months; $i++) {
                EmiInstallment::create([
                    'emi_plan_id' => $plan->id,
                    'installment_number' => $i,
                    'due_date' => (clone $startDate)->addMonths($i - 1)->toDateString(),
                    'principal_amount' => $monthlyPrincipal,
                    'interest_amount' => $monthlyInterest,
                    'total_amount' => $monthlyAmount,
                    'paid_amount' => 0,
                    'remaining_amount' => $monthlyAmount,
                    'status' => 'pending',
                ]);
            }

            $this->auditLog->log($admin, 'emi_plan_created', 'emi', EmiPlan::class, $plan->id);

            return $plan->load('installments');
        });
    }

    public function recordAndVerifyEmiPayment(EmiInstallment $installment, User $verifier, array $data): EmiPayment
    {
        return DB::transaction(function () use ($installment, $verifier, $data) {
            $locked = EmiInstallment::whereKey($installment->id)->lockForUpdate()->firstOrFail();

            $amount = (float) $data['amount'];
            $payment = EmiPayment::create([
                'emi_installment_id' => $locked->id,
                'member_id' => $locked->plan->member_id,
                'payment_number' => 'EMI-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'amount' => $amount,
                'payment_method' => $data['payment_method'] ?? 'Bank Transfer',
                'transaction_id' => $data['transaction_id'] ?? ('EMITXN-' . strtoupper(Str::random(8))),
                'payment_status' => 'verified',
                'verified_by' => $verifier->id,
                'verified_at' => now(),
            ]);

            $newPaid = (float) $locked->paid_amount + $amount;
            $newRemaining = max(0, (float) $locked->total_amount - $newPaid);

            $locked->update([
                'paid_amount' => $newPaid,
                'remaining_amount' => $newRemaining,
                'status' => $newRemaining <= 0 ? 'paid' : 'partially_paid',
                'paid_at' => $newRemaining <= 0 ? now() : null,
            ]);

            $plan = $locked->plan;
            if (! $plan->installments()->where('status', '!=', 'paid')->exists()) {
                $plan->update(['status' => 'closed']);
            }

            $account = $this->financeService->getDefaultAccount();
            $this->financeService->postTransaction(
                accountId: $account->id,
                transactionType: 'emi_payment',
                debit: 0,
                credit: $amount,
                debitAccountName: $account->account_name,
                creditAccountName: 'EMI Receivable',
                referenceType: EmiPayment::class,
                referenceId: $payment->id,
                description: "EMI installment #{$locked->installment_number} payment",
                actor: $verifier
            );

            $this->auditLog->log($verifier, 'emi_payment_verified', 'emi', EmiPayment::class, $payment->id);

            return $payment;
        });
    }
}
