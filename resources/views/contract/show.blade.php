<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Angsuran - {{ $kontrak->client_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased py-12">
    <div class="max-w-5xl mx-auto px-4">
        
        <!-- Alert Success -->
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-lg" role="alert">
                <p class="font-bold">Berhasil!</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <!-- Info Kontrak Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 mb-8 overflow-hidden">
            <div class="flex flex-col md:flex-row md:items-center justify-between p-6 border-b border-gray-100 bg-white">
                <div>
                    <p class="text-sm text-gray-500 font-medium mb-1">Nomor Kontrak</p>
                    <h2 class="text-2xl font-bold text-gray-900">{{ $kontrak->kontrak_no }}</h2>
                </div>
                <div class="mt-4 md:mt-0 text-right">
                    <p class="text-sm text-gray-500 font-medium mb-1">Nasabah</p>
                    <h2 class="text-xl font-semibold text-indigo-600">{{ $kontrak->client_name }}</h2>
                </div>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-gray-100 bg-gray-50/50">
                <div class="p-4 text-center">
                    <p class="text-xs text-gray-500 mb-1">Harga OTR</p>
                    <p class="font-bold text-gray-800">Rp {{ number_format($kontrak->otr, 0, ',', '.') }}</p>
                </div>
                <div class="p-4 text-center">
                    <p class="text-xs text-gray-500 mb-1">Down Payment (20%)</p>
                    <p class="font-bold text-gray-800">Rp {{ number_format($kontrak->down_payment, 0, ',', '.') }}</p>
                </div>
                <div class="p-4 text-center">
                    <p class="text-xs text-gray-500 mb-1">Tenor</p>
                    <p class="font-bold text-gray-800">{{ $kontrak->tenor_bulan }} Bulan</p>
                </div>
                <div class="p-4 text-center">
                    <p class="text-xs text-gray-500 mb-1">Angsuran / Bulan</p>
                    <p class="font-bold text-indigo-600">Rp {{ number_format($kontrak->jadwalAngsuran->first()->angsuran_per_bulan, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <!-- Tabel Jadwal Angsuran -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-900">Jadwal Angsuran</h3>
                <span class="bg-indigo-50 text-indigo-700 text-xs font-semibold px-3 py-1 rounded-full">
                    Total: {{ $kontrak->tenor_bulan }} Tagihan
                </span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-sm border-b border-gray-200">
                            <th class="py-4 px-6 font-semibold text-center w-24">Angsuran Ke</th>
                            <th class="py-4 px-6 font-semibold text-right">Angsuran Per Bulan</th>
                            <th class="py-4 px-6 font-semibold text-center">Tanggal Jatuh Tempo</th>
                            <th class="py-4 px-6 font-semibold text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($kontrak->jadwalAngsuran as $jadwal)
                        <tr class="hover:bg-gray-50/80 transition-colors">
                            <td class="py-4 px-6 text-center font-medium text-gray-600">{{ $jadwal->angsuran_ke }}</td>
                            <td class="py-4 px-6 text-right font-semibold text-gray-800">
                                Rp {{ number_format($jadwal->angsuran_per_bulan, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-6 text-center text-gray-600">
                                {{ \Carbon\Carbon::parse($jadwal->tanggal_jatuh_tempo)->format('Y-m-d') }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if($jadwal->is_paid)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Lunas
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        Belum Bayar
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6 text-center">
            <a href="{{ route('kontrak.create') }}" class="text-indigo-600 hover:text-indigo-800 font-medium text-sm">
                &larr; Buat Kontrak Baru
            </a>
        </div>
    </div>
</body>
</html>