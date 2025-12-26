<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Transaksi;
use Illuminate\Support\Carbon;

class Nasabah extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'alamat',
        'no_hp',
        'status',
        'gender',
        'tanggal_lahir',
        'tanggal_daftar',
    ];

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    public function lastTransaksiDate(): ?string
    {
        return $this->transaksis()->max('tanggal');
    }

    public function inactiveForAYear(): bool
    {
        $last = $this->lastTransaksiDate();
        $pivotDate = $last ? Carbon::parse($last) : ($this->tanggal_daftar ? Carbon::parse($this->tanggal_daftar) : null);
        if (!$pivotDate) return false;
        return $pivotDate->lt(now()->subYear());
    }
}
