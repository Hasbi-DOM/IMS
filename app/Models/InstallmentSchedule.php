<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class InstallmentSchedule extends Model
{
    use HasFactory;

    protected $table = 'jadwal_angsuran';

    protected $fillable = [
        'kontrak_id',
        'angsuran_ke',
        'angsuran_per_bulan',
        'tanggal_jatuh_tempo',
        'is_paid',
        'tanggal_bayar',
    ];

    protected $casts = [
        'angsuran_ke' => 'integer',
        'angsuran_per_bulan' => 'decimal:2',
        'tanggal_jatuh_tempo' => 'date',
        'is_paid' => 'boolean',
        'tanggal_bayar' => 'date',
    ];

    public function kontrak(): BelongsTo
    {
        return $this->belongsTo(Kontrak::class, 'kontrak_id');
    }

    /**
     * Helper untuk menghitung Denda Keterlambatan
     * 
     * @param string
     * @return array
     */
    public function hitungDenda(string $tanggalAcuan = '2024-08-14'): array
    {
        if ($this->is_paid) {
            return [
                'hari_keterlambatan' => 0,
                'total_denda' => 0
            ];
        }

        $jatuhTempo = Carbon::parse($this->tanggal_jatuh_tempo);
        $batasAcuan = Carbon::parse($tanggalAcuan);

        // Jika tanggal acuan lebih kecil dari jatuh tempo, berarti belum telat
        if ($batasAcuan->lessThan($jatuhTempo)) {
            return [
                'hari_keterlambatan' => 0,
                'total_denda' => 0
            ];
        }

        // Hitung selisih hari keterlambatan
        $hariTerlambat = $jatuhTempo->diffInDays($batasAcuan);
        
        // Hitung denda: 0.1% (0.001) x angsuran per bulan x hari terlambat
        $totalDenda = 0.001 * $this->angsuran_per_bulan * $hariTerlambat;

        return [
            'hari_keterlambatan' => $hariTerlambat,
            'total_denda' => $totalDenda
        ];
    }
}