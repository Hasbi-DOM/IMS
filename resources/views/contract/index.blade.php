<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kontrak - IMS Finance</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased min-h-screen">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 pb-6 border-b border-gray-200">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Daftar Kontrak</h1>
                <p class="text-gray-500 mt-1">Selamat datang, <span class="font-semibold text-indigo-600">{{ Auth::user()->name }}</span></p>
            </div>
            <div class="mt-4 md:mt-0 flex items-center gap-4">
                <a href="{{ route('kontrak.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-5 py-2.5 rounded-lg text-sm font-medium hover:bg-indigo-700 transition-colors shadow-sm shadow-indigo-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    Buat Kontrak Baru
                </a>
                
                <form action="{{ route('logout') }}" method="POST" class="inline-block">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 bg-white border border-red-200 text-red-600 px-5 py-2.5 rounded-lg text-sm font-medium hover:bg-red-50 transition-colors shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Alert Success -->
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-lg shadow-sm" role="alert">
                <p class="font-bold">Berhasil!</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <!-- Card Tabel Kontrak -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-sm border-b border-gray-200">
                            <th class="py-4 px-6 font-semibold">No Kontrak</th>
                            <th class="py-4 px-6 font-semibold">Nama Nasabah</th>
                            <th class="py-4 px-6 font-semibold text-right">Harga OTR</th>
                            <th class="py-4 px-6 font-semibold text-right">Down Payment</th>
                            <th class="py-4 px-6 font-semibold text-center">Tenor</th>
                            <th class="py-4 px-6 font-semibold text-center">Jumlah Tagihan</th>
                            <th class="py-4 px-6 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($kontraks as $kontrak)
                        <tr class="hover:bg-gray-50/80 transition-colors">
                            <td class="py-4 px-6 font-semibold text-gray-900">{{ $kontrak->kontrak_no }}</td>
                            <td class="py-4 px-6 text-gray-600">{{ $kontrak->client_name }}</td>
                            <td class="py-4 px-6 text-right font-medium text-gray-800">
                                Rp {{ number_format($kontrak->otr, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-6 text-right text-gray-600">
                                Rp {{ number_format($kontrak->down_payment, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-6 text-center text-gray-600">{{ $kontrak->tenor_bulan }} Bln</td>
                            <td class="py-4 px-6 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                    {{ $kontrak->jadwal_angsuran_count }} Tagihan
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <!-- Tombol Lihat Detail -->
                                <a href="{{ route('kontrak.show', $kontrak->id) }}" class="inline-flex items-center gap-1 text-sm font-medium text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition-colors">
                                    Lihat Detail
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <!-- Tampilan Jika Data Kosong -->
                        <tr>
                            <td colspan="7" class="py-12 px-6 text-center text-gray-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p class="text-lg font-medium text-gray-900 mb-1">Belum ada data kontrak</p>
                                <p class="text-sm">Silakan buat kontrak baru terlebih dahulu.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>