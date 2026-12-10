<?php

namespace App\Http\Controllers;

use App\Models\Kontrak;
use App\Models\JadwalAngsuran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ContractController extends Controller
{
    /**
     * Menampilkan daftar semua kontrak (Soal 1 - List Data)
     */
    public function index()
    {
        // Mengambil semua data kontrak, diurutkan dari yang terbaru
        // withCount() untuk menghitung berapa banyak jadwal angsuran yang dimiliki
        $kontraks = Kontrak::withCount('jadwalAngsuran')
                            ->latest()
                            ->get();

        return view('kontrak.index', compact('kontraks'));
    }

    /**
     * Menyimpan kontrak baru dan otomatis generate jadwal angsuran (Soal 1)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kontrak_no'  => 'required|string|unique:kontrak,kontrak_no|max:20',
            'client_name' => 'required|string|max:100',
            'otr'         => 'required|numeric|min:1000',
            'down_payment_percentage' => 'nullable|numeric|min:5',
            'tenor_bulan' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $downPayment = $validated['otr'] * ( $validated['down_payment_percentage'] / 100 );

            $kontrak = Kontrak::create([
                'kontrak_no'   => $validated['kontrak_no'],
                'client_name'  => $validated['client_name'],
                'otr'          => $validated['otr'],
                'down_payment' => $downPayment,
                'tenor_bulan'  => $validated['tenor_bulan'],
            ]);

            $angsuranPerBulan = $kontrak->hitungAngsuranPerBulan();

            $tanggalJatuhTempoPertama = Carbon::now()->addMonth()->startOfMonth()->addDays(24);

            for ($i = 1; $i <= $kontrak->tenor_bulan; $i++) {
                JadwalAngsuran::create([
                    'kontrak_id'          => $kontrak->id,
                    'angsuran_ke'         => $i,
                    'angsuran_per_bulan'  => round($angsuranPerBulan),
                    'tanggal_jatuh_tempo' => $tanggalJatuhTempoPertama->copy()->addMonths($i - 1),
                    'is_paid'             => false,
                    'tanggal_bayar'       => null,
                ]);
            }

            DB::commit();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Kontrak berhasil dibuat dan jadwal angsuran telah digenerate.',
                    'data'    => $kontrak->load('jadwalAngsuran')
                ], 201);
            }

            return redirect()->route('kontrak.index')
                             ->with('success', 'Kontrak berhasil dibuat & 18 bulan jadwal angsuran telah ter-generate!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            
            return back()->withInput()->with('error', 'Gagal membuat kontrak: ' . $e->getMessage());
        }
    }
}