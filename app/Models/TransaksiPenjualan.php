<?php

namespace App\Models;

use App\Enums\MetodeBayar;
use App\Enums\StatusPembayaran;
use Database\Factories\TransaksiPenjualanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TransaksiPenjualan extends Model
{
    /** @use HasFactory<TransaksiPenjualanFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kode_transaksi',
        'pelanggan_id',
        'user_id',
        'tanggal',
        'perlu_pengiriman',
        'biaya_pengiriman',
        'total_bayar',
        'metode_bayar',
        'status_pembayaran',
        'tanggal_lunas',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
            'perlu_pengiriman' => 'boolean',
            'biaya_pengiriman' => 'integer',
            'total_bayar' => 'integer',
            'metode_bayar' => MetodeBayar::class,
            'status_pembayaran' => StatusPembayaran::class,
            'tanggal_lunas' => 'date',
        ];
    }

    public function isLunas(): bool
    {
        return $this->status_pembayaran === StatusPembayaran::Lunas;
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class);
    }

    public function jadwalPengirimen(): HasMany
    {
        return $this->hasMany(JadwalPengiriman::class);
    }

    public function jadwalPengiriman(): HasOne
    {
        return $this->hasOne(JadwalPengiriman::class)->latestOfMany();
    }
}
