<?php

namespace App\Models;

use App\Enums\TransactionType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property string $code
 * @property Carbon|null $tanggal
 * @property TransactionType|string $jenis
 * @property string|null $keterangan
 * @property float|string $nominal
 * @property string|null $sumber
 * @property string|null $kategori
 *
 * @method static \Illuminate\Database\Eloquent\Builder|static income()
 * @method static \Illuminate\Database\Eloquent\Builder|static expense()
 * @method static \Illuminate\Database\Eloquent\Builder|static forMonth(string $month, string $column = 'tanggal')
 */
class Transaction extends Model
{
    protected $fillable = [
        'code',
        'tanggal',
        'jenis',
        'keterangan',
        'nominal',
        'sumber',
        'kategori',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'nominal' => 'decimal:2',
            'jenis' => TransactionType::class,
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function scopeIncome(Builder $query): Builder
    {
        return $query->where('jenis', TransactionType::Income);
    }

    public function scopeExpense(Builder $query): Builder
    {
        return $query->where('jenis', TransactionType::Expense);
    }

    public function scopeForMonth(Builder $query, string $month, string $column = 'tanggal'): Builder
    {
        if (! preg_match('/^\d{4}-\d{2}$/', $month)) {
            return $query;
        }

        $start = $month.'-01';
        $end = date('Y-m-t', strtotime($start));

        return $query->whereBetween($column, [$start, $end]);
    }
}
