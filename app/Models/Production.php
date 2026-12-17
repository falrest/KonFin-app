<?php

namespace App\Models;

use App\Enums\ProductionStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $code
 * @property int $user_id
 * @property string $produk
 * @property int $jumlah
 * @property Carbon|null $tanggal
 * @property string|null $catatan
 * @property ProductionStatus|string $status
 * @property int|null $fisik
 * @property string|null $alasan
 * @property Carbon|null $verified_at
 *
 * @method static \Illuminate\Database\Eloquent\Builder|static pending()
 * @method static \Illuminate\Database\Eloquent\Builder|static verified()
 * @method static \Illuminate\Database\Eloquent\Builder|static notDraft()
 * @method static \Illuminate\Database\Eloquent\Builder|static forUser(int $userId)
 * @method static \Illuminate\Database\Eloquent\Builder|static forMonth(string $month, string $column = 'tanggal')
 */
class Production extends Model
{
    protected $fillable = [
        'code',
        'user_id',
        'produk',
        'jumlah',
        'tanggal',
        'catatan',
        'status',
        'fisik',
        'alasan',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'verified_at' => 'datetime',
            'jumlah' => 'integer',
            'fisik' => 'integer',
            'status' => ProductionStatus::class,
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', ProductionStatus::Pending);
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('status', ProductionStatus::Verified);
    }

    public function scopeNotDraft(Builder $query): Builder
    {
        return $query->where('status', '!=', ProductionStatus::Draft);
    }

    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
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
