<?php

namespace App\Services;

use App\Enums\ProductionStatus;
use App\Enums\TransactionType;
use App\Models\Activity;
use App\Models\Budget;
use App\Models\Production;
use App\Models\SalaryPayment;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use App\Support\Fmt;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Domain service KonveksiFin: kas, anggaran, produksi, dan payroll.
 */
class KonveksiService
{
    /** @deprecated Use ProductionStatus enum */
    public const STATUS_DRAFT = 'belum_dikirim';

    /** @deprecated Use ProductionStatus enum */
    public const STATUS_PENDING = 'menunggu';

    /** @deprecated Use ProductionStatus enum */
    public const STATUS_VERIFIED = 'terverifikasi';

    /** @deprecated Use ProductionStatus enum */
    public const STATUS_REJECTED = 'ditolak';

    public const PRODUCTS = ['Topi', 'Dasi'];

    public const EXPENSE_CATEGORIES = [
        'Bahan Baku',
        'Gaji',
        'Listrik & Air',
        'Transportasi',
        'Perawatan Mesin',
        'Lain-lain',
    ];

    public const INCOME_SOURCES = [
        'Pesanan Pelanggan',
        'Penjualan Langsung',
        'Modal Pemilik',
        'Lain-lain',
    ];

    public const BUDGET_WARNING = 80;

    /**
     * Generate sequential business code without loading all rows.
     */
    public function nextCode(string $prefix): string
    {
        $map = [
            't' => Transaction::class,
            'b' => Budget::class,
            'p' => Production::class,
            'g' => SalaryPayment::class,
            'a' => Activity::class,
        ];

        $model = $map[$prefix] ?? null;
        if ($model === null) {
            return $prefix.(string) (time() % 100000).Str::lower(Str::random(2));
        }

        $lastCode = $model::query()
            ->where('code', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('code');

        if (is_string($lastCode) && preg_match('/^'.preg_quote($prefix, '/').'(\d+)$/', $lastCode, $matches)) {
            return $prefix.((int) $matches[1] + 1);
        }

        return $prefix.'1';
    }

    public function logActivity(string $text): void
    {
        Activity::query()->create([
            'code' => $this->nextCode('a'),
            'ts' => now(),
            'text' => $text,
        ]);
    }

    /**
     * @return array{businessName: string, rates: array<string, int|float>}
     */
    public function settings(): array
    {
        return [
            'businessName' => (string) Setting::getValue('businessName', 'KonveksiFin'),
            'rates' => (array) Setting::getValue('rates', ['Topi' => 2500, 'Dasi' => 1800]),
        ];
    }

    public function filterMonth(Builder $query, string $column, ?string $month): Builder
    {
        if (! $month || ! preg_match('/^\d{4}-\d{2}$/', $month)) {
            return $query;
        }

        $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth()->toDateString();
        $end = Carbon::createFromFormat('Y-m', $month)->endOfMonth()->toDateString();

        return $query->whereBetween($column, [$start, $end]);
    }

    /**
     * @param  Collection<int, Transaction>|null  $transactions
     * @return array{masuk: float, keluar: float, saldo: float}
     */
    public function cashSummary(?Collection $transactions = null): array
    {
        if ($transactions !== null) {
            $masuk = (float) $transactions->where('jenis', TransactionType::Income)->sum('nominal');
            $keluar = (float) $transactions->where('jenis', TransactionType::Expense)->sum('nominal');
        } else {
            $masuk = (float) Transaction::query()->income()->sum('nominal');
            $keluar = (float) Transaction::query()->expense()->sum('nominal');
        }

        return [
            'masuk' => $masuk,
            'keluar' => $keluar,
            'saldo' => $masuk - $keluar,
        ];
    }

    /**
     * @return array{masuk: float, keluar: float, saldo: float}
     */
    public function cashSummaryForMonth(?string $month = null): array
    {
        $query = Transaction::query();
        $this->filterMonth($query, 'tanggal', $month);

        $masuk = (float) (clone $query)->income()->sum('nominal');
        $keluar = (float) (clone $query)->expense()->sum('nominal');

        return [
            'masuk' => $masuk,
            'keluar' => $keluar,
            'saldo' => $masuk - $keluar,
        ];
    }

    /**
     * @return array<int, array{key: string, label: string, masuk: float, keluar: float}>
     */
    public function monthlySeries(int $count = 6, ?string $endMonth = null): array
    {
        $end = $endMonth
            ? Carbon::createFromFormat('Y-m', $endMonth)->startOfMonth()
            : now()->startOfMonth();

        $series = [];
        for ($i = 0; $i < $count; $i++) {
            $cursor = $end->copy()->subMonths($count - 1 - $i);
            $key = $cursor->format('Y-m');
            $summary = $this->cashSummaryForMonth($key);
            $series[] = [
                'key' => $key,
                'label' => Fmt::monthShort($key),
                'masuk' => $summary['masuk'],
                'keluar' => $summary['keluar'],
            ];
        }

        return $series;
    }

    /**
     * @return array{used: float, remaining: float, percent: int, level: string}
     */
    public function budgetStatus(Budget $budget, string $month): array
    {
        $used = (float) $this->filterMonth(Transaction::query()->expense(), 'tanggal', $month)
            ->where('kategori', $budget->kategori)
            ->sum('nominal');

        $nominal = (float) $budget->nominal;
        $percent = $nominal > 0 ? (int) round(($used / $nominal) * 100) : 0;
        $level = $percent >= 100 ? 'over' : ($percent >= self::BUDGET_WARNING ? 'warn' : 'ok');

        return [
            'used' => $used,
            'remaining' => $nominal - $used,
            'percent' => $percent,
            'level' => $level,
        ];
    }

    /**
     * @return array{menunggu: int, terverifikasi: int, ditolak: int}
     */
    public function productionCounts(?string $month = null): array
    {
        $pending = (int) Production::query()->pending()->sum('jumlah');

        $verifiedQuery = Production::query()->verified();
        $rejectedQuery = Production::query()->where('status', ProductionStatus::Rejected);

        if ($month) {
            $verifiedQuery->forMonth($month);
            $rejectedQuery->forMonth($month);
        }

        return [
            'menunggu' => $pending,
            'terverifikasi' => (int) $verifiedQuery->sum('fisik'),
            'ditolak' => (int) $rejectedQuery->sum('jumlah'),
        ];
    }

    /**
     * @return list<string>
     */
    public function periods(): array
    {
        $prodMonths = Production::query()
            ->selectRaw("strftime('%Y-%m', tanggal) as ym")
            ->distinct()
            ->pluck('ym')
            ->all();

        $txMonths = Transaction::query()
            ->selectRaw("strftime('%Y-%m', tanggal) as ym")
            ->distinct()
            ->pluck('ym')
            ->all();

        $keys = array_values(array_unique(array_filter(array_merge(
            $prodMonths,
            $txMonths,
            [now()->format('Y-m')]
        ))));

        rsort($keys);

        return $keys;
    }

    /**
     * @param  array<string, int|float>|null  $rates
     * @return array<string, mixed>
     */
    public function buildPayroll(User $user, string $period, ?array $rates = null): array
    {
        $rates ??= $this->settings()['rates'];

        $entries = Production::query()
            ->forUser($user->id)
            ->notDraft()
            ->forMonth($period)
            ->get();

        $verified = $entries->where('status', ProductionStatus::Verified);
        $lines = [];

        foreach (self::PRODUCTS as $produk) {
            $jumlah = (int) $verified->where('produk', $produk)->sum('fisik');
            if ($jumlah > 0) {
                $tarif = (float) ($rates[$produk] ?? 0);
                $lines[] = [
                    'produk' => $produk,
                    'jumlah' => $jumlah,
                    'tarif' => $tarif,
                    'subtotal' => $jumlah * $tarif,
                ];
            }
        }

        $payment = SalaryPayment::query()
            ->where('user_id', $user->id)
            ->where('period', $period)
            ->first();

        $total = $payment
            ? (float) $payment->amount
            : (float) array_sum(array_column($lines, 'subtotal'));

        return [
            'user' => $user,
            'period' => $period,
            'dicatat' => (int) $entries->sum('jumlah'),
            'terverifikasi' => (int) $verified->sum('fisik'),
            'menunggu' => (int) $entries->where('status', ProductionStatus::Pending)->sum('jumlah'),
            'lines' => $lines,
            'total' => $total,
            'paid' => (bool) $payment,
            'paidAt' => $payment?->paid_at ? Carbon::parse($payment->paid_at)->format('Y-m-d') : null,
        ];
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function payrollRows(string $period): Collection
    {
        $rates = $this->settings()['rates'];
        $employees = User::query()->employees()->get();

        $productions = Production::query()
            ->notDraft()
            ->forMonth($period)
            ->get()
            ->groupBy('user_id');

        $payments = SalaryPayment::query()
            ->where('period', $period)
            ->get()
            ->keyBy('user_id');

        return $employees->map(function (User $user) use ($period, $rates, $productions, $payments) {
            $entries = $productions->get($user->id, collect());
            $verified = $entries->where('status', ProductionStatus::Verified);
            $lines = [];

            foreach (self::PRODUCTS as $produk) {
                $jumlah = (int) $verified->where('produk', $produk)->sum('fisik');
                if ($jumlah > 0) {
                    $tarif = (float) ($rates[$produk] ?? 0);
                    $lines[] = [
                        'produk' => $produk,
                        'jumlah' => $jumlah,
                        'tarif' => $tarif,
                        'subtotal' => $jumlah * $tarif,
                    ];
                }
            }

            $payment = $payments->get($user->id);
            $total = $payment
                ? (float) $payment->amount
                : (float) array_sum(array_column($lines, 'subtotal'));

            return [
                'user' => $user,
                'period' => $period,
                'dicatat' => (int) $entries->sum('jumlah'),
                'terverifikasi' => (int) $verified->sum('fisik'),
                'menunggu' => (int) $entries->where('status', ProductionStatus::Pending)->sum('jumlah'),
                'lines' => $lines,
                'total' => $total,
                'paid' => (bool) $payment,
                'paidAt' => $payment?->paid_at ? Carbon::parse($payment->paid_at)->format('Y-m-d') : null,
            ];
        });
    }
}
