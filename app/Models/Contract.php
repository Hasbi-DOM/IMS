<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contract extends Model
{
    use HasFactory;

    // Wajib didefinisikan karena nama tabelnya bukan 'kontraks'
    protected $table = 'kontrak';

    // Kolom yang diizinkan untuk diisi secara massal (Mass Assignment)
    protected $fillable = [
        'kontrak_no',
        'client_name',
        'otr',
        'down_payment',
        'tenor_bulan',
    ];

    // Casting tipe data agar otomatis terformat
    protected $casts = [
        'otr' => 'decimal:2',
        'down_payment' => 'decimal:2',
        'tenor_bulan' => 'integer',
    ];

    /**
     * Relasi One-to-Many ke tabel JadwalAngsuran
     */
    public function jadwalAngsuran(): HasMany
    {
        return $this->hasMany(JadwalAngsuran::class, 'kontrak_id');
    }

    /**
     * Helper untuk menghitung Angsuran Per Bulan 
     */
    public function hitungAngsuranPerBulan(): float
    {
        $pokokPinjaman = $this->otr - $this->down_payment;
        return $pokokPinjaman / $this->tenor_bulan;
    }
}