<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class PaymentService
{
    public function __construct(
        private FinanceService $financeService,
        private AuditLogService $auditLog
    ) {}

    public function submitAdvancePayment(Order $order, User $customer, array $data): Payment
    {
        if (Payment::where('transaction_id', trim($data['transaction_id']))->exists()) {
            throw new RuntimeException('Duplicate Transaction ID detected.');
        }

        if ((float) $data['amount'] < (float) $order->advance_amount) {
            throw new RuntimeException("Advance payment must be at least {$order->advance_amount}.");
        }

        return DB::transaction(function () use ($order, $customer, $data) {
            $payment = Payment::create([
                'payment_number' => 'PAY-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'order_id' => $order->id,
                'user_id' => $customer->id,
                'payment_type' => $data['payment_type'] ?? 'advance',
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'],
                'sender_number' => $data['sender_number'] ?? null,
                'transaction_id' => trim($data['transaction_id']),
                'payment_proof' => $data['payment_proof'] ?? null,
                'payment_status' => 'pending_verification',
                'submitted_at' => now(),
            ]);

            $oldStatus = $order->status;
            $order->update([
                'status' => 'pending_payment_verification',
                'payment_status' => 'submitted',
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => $oldStatus,
                'new_status' => 'pending_payment_verification',
                'changed_by' => $customer->id,
                'remarks' => "Advance payment submitted (TXN: {$payment->transaction_id}).",
            ]);

            $this->auditLog->log($customer, 'advance_payment_submitted', 'payments', Payment::class, $payment->id);

            return $payment;
        });
    }

    public function verifyPayment(Payment $payment, User $verifier, bool $approve = true, ?string $rejectionReason = null): Payment
    {
        return DB::transaction(function () use ($payment, $verifier, $approve, $rejectionReason) {
            $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->payment_status === 'verified') {
                throw new RuntimeException('Payment has already been verified.');
            }

            $order = $lockedPayment->order()->lockForUpdate()->firstOrFail();

            if (! $approve) {
                $lockedPayment->update([
                    'payment_status' => 'rejected',
                    'verified_by' => $verifier->id,
                    'verified_at' => now(),
                    'rejection_reason' => $rejectionReason ?? 'Verification failed.',
                ]);

                $order->update([
                    'status' => 'pending_advance_payment',
                    'payment_status' => 'rejected',
                ]);

                $this->auditLog->log($verifier, 'payment_rejected', 'payments', Payment::class, $lockedPayment->id);

                return $lockedPayment;
            }

            $lockedPayment->update([
                'payment_status' => 'verified',
                'verified_by' => $verifier->id,
                'verified_at' => now(),
            ]);

            $paidAdvance = (float) $order->paid_advance + (float) $lockedPayment->amount;
            $remaining = max(0, (float) $order->total_amount - $paidAdvance);

            $oldStatus = $order->status;
            $order->update([
                'paid_advance' => $paidAdvance,
                'remaining_amount' => $remaining,
                'status' => 'pending_agent_confirmation',
                'payment_status' => $remaining <= 0 ? 'paid' : 'partially_paid',
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'old_status' => $oldStatus,
                'new_status' => 'pending_agent_confirmation',
                'changed_by' => $verifier->id,
                'remarks' => "Advance payment verified ({$lockedPayment->payment_number}).",
            ]);

            // Double-entry accounting post
            $account = $this->financeService->getDefaultAccount();
            $this->financeService->postTransaction(
                accountId: $account->id,
                transactionType: 'advance_payment',
                debit: 0,
                credit: (float) $lockedPayment->amount,
                debitAccountName: $account->account_name,
                creditAccountName: 'Customer Advance Liability',
                referenceType: Payment::class,
                referenceId: $lockedPayment->id,
                description: "Advance payment for order {$order->order_number}",
                actor: $verifier
            );

            $this->auditLog->log($verifier, 'payment_verified', 'payments', Payment::class, $lockedPayment->id);

            return $lockedPayment->fresh();
        });
    }
}
