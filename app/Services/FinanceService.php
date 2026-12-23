<?php

namespace App\Services;

use App\Models\FinancialAccount;
use App\Models\FinancialLedger;
use App\Models\FinancialTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class FinanceService
{
    public function __construct(private AuditLogService $auditLog) {}

    public function postTransaction(
        int $accountId,
        string $transactionType,
        float $debit,
        float $credit,
        string $debitAccountName,
        string $creditAccountName,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $description = null,
        ?User $actor = null,
        string $currency = 'BDT',
        float $exchangeRate = 1.0
    ): FinancialTransaction {
        return DB::transaction(function () use (
            $accountId, $transactionType, $debit, $credit, $debitAccountName,
            $creditAccountName, $referenceType, $referenceId, $description, $actor, $currency, $exchangeRate
        ) {
            $account = FinancialAccount::whereKey($accountId)->lockForUpdate()->firstOrFail();

            $newBalance = (float) $account->current_balance + $credit - $debit;
            $account->current_balance = $newBalance;
            $account->save();

            $txn = FinancialTransaction::create([
                'transaction_number' => 'TXN-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'account_id' => $account->id,
                'transaction_type' => $transactionType,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'debit' => $debit,
                'credit' => $credit,
                'balance_after' => $newBalance,
                'currency' => $currency,
                'exchange_rate' => $exchangeRate,
                'transaction_date' => now()->toDateString(),
                'description' => $description,
                'created_by' => $actor?->id,
            ]);

            $amount = max($debit, $credit);
            FinancialLedger::create([
                'transaction_id' => $txn->id,
                'ledger_type' => $transactionType,
                'debit_account' => $debitAccountName,
                'credit_account' => $creditAccountName,
                'amount' => $amount,
                'description' => $description,
            ]);

            $this->auditLog->log($actor, 'financial_transaction_posted', 'finance', FinancialTransaction::class, $txn->id, null, [
                'transaction_number' => $txn->transaction_number,
                'debit' => $debit,
                'credit' => $credit,
            ]);

            return $txn;
        });
    }

    public function reverseTransaction(FinancialTransaction $original, string $reason, User $actor): FinancialTransaction
    {
        if ($original->is_reversal) {
            throw new RuntimeException('Cannot reverse a reversal transaction.');
        }

        return DB::transaction(function () use ($original, $reason, $actor) {
            $txn = $this->postTransaction(
                accountId: $original->account_id,
                transactionType: 'reversal',
                debit: (float) $original->credit,
                credit: (float) $original->debit,
                debitAccountName: 'Reversal Debit',
                creditAccountName: 'Reversal Credit',
                referenceType: FinancialTransaction::class,
                referenceId: $original->id,
                description: "Reversal of {$original->transaction_number}: {$reason}",
                actor: $actor,
                currency: $original->currency,
                exchangeRate: (float) $original->exchange_rate
            );

            $txn->update([
                'is_reversal' => true,
                'reversed_transaction_id' => $original->id,
            ]);

            return $txn;
        });
    }

    public function getDefaultAccount(): FinancialAccount
    {
        return FinancialAccount::firstOrCreate(
            ['account_number' => 'TISTA-MAIN-001'],
            [
                'account_name' => 'TISTA Main Operating Account',
                'account_type' => 'cash',
                'opening_balance' => 0,
                'current_balance' => 0,
                'currency' => 'BDT',
                'status' => 'active',
            ]
        );
    }
}
