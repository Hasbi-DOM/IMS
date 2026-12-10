<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kontrak - {{ $kontrak->client_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .flatpickr-calendar { border-radius: 1rem; box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1); border: none; margin-top: 8px; }
        .flatpickr-day.selected, .flatpickr-day.startRange, .flatpickr-day.endRange { background: #4f46e5; border-color: #4f46e5; font-weight: 600; }
        .flatpickr-day.inRange { background: #e0e7ff; box-shadow: -5px 0 0 #e0e7ff, 5px 0 0 #e0e7ff; color: #4f46e5; }
        .flatpickr-day:hover { background: #f3f4f6; }
        .slide-down { animation: slideDown 0.3s ease-out forwards; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        
        .modal-enter { animation: modalEnter 0.2s ease-out forwards; }
        @keyframes modalEnter { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased min-h-screen">
    
    <nav class="bg-white border-b border-gray-200 px-6 py-4">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <div class="font-bold text-xl text-indigo-600">IMS Finance</div>
            <div>
                @auth
                    <a href="{{ route('kontrak.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 mr-4">Lihat Daftar Kontrak</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-800">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto px-4 py-8">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-6">
            <div>
                <div class="flex items-center text-sm text-gray-500 mb-2">
                    <a href="{{ route('kontrak.index') }}" class="hover:text-indigo-600 transition-colors">Daftar Kontrak</a>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="font-medium text-gray-900">Detail Kontrak</span>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">Jadwal Angsuran</h1>
            </div>
            <div class="mt-4 md:mt-0 flex items-center gap-3">
                <button type="button" onclick="openPenaltyModal()" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-amber-700 bg-amber-100 hover:bg-amber-200 rounded-lg transition-all shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    Cek Denda
                </button>
                
                <a href="{{ route('kontrak.create') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition-all shadow-sm hover:shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Buat Kontrak Baru
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-lg shadow-sm" role="alert">
                <p class="font-bold">Berhasil!</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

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
                    <p class="text-xs text-gray-500 mb-1">Down Payment</p>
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
            
            <!-- Header Tabel & Filter Tanggal -->
            <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <h3 class="text-lg font-bold text-gray-900">Rincian Tagihan</h3>
                    <span class="bg-indigo-50 text-indigo-700 text-xs font-semibold px-3 py-1 rounded-full">
                        Total: {{ $kontrak->tenor_bulan }} Tagihan
                    </span>
                </div>
                
                <!-- Area Filter Tanggal -->
                <div class="flex items-center gap-2 w-full md:w-auto">
                    <div class="relative group w-full md:w-64">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400 group-focus-within:text-indigo-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        
                        <input type="text" id="dateRangeFilter" 
                            class="bg-white border border-gray-300 text-gray-700 text-sm rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 block w-full pl-10 pr-10 p-2.5 cursor-pointer shadow-sm hover:border-indigo-300 transition-all placeholder-gray-400" 
                            placeholder="Filter rentang tanggal..." readonly>
                        
                        <button id="clearDateBtn" type="button" class="hidden absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-red-500 transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <button id="resetFilterBtn" type="button" class="hidden px-3 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 border border-gray-200 rounded-xl transition-all whitespace-nowrap">
                        Reset
                    </button>
                </div>
            </div>

            <!-- BANNER TOTAL TERFILTER -->
            <div id="filteredSummary" class="hidden bg-blue-50 border-b border-blue-100 px-6 py-4 flex flex-col md:flex-row md:items-center justify-between gap-2 slide-down">
                <div class="flex items-center gap-2 text-blue-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm font-medium">Total Angsuran (Berdasarkan Filter):</span>
                </div>
                <div class="text-xl font-bold text-blue-900">
                    <span id="totalFilteredAmount">Rp 0</span>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-sm border-b border-gray-200">
                            <th class="py-4 px-6 font-semibold text-center w-24">Angsuran Ke</th>
                            <th class="py-4 px-6 font-semibold text-right">Angsuran Per Bulan</th>
                            <th class="py-4 px-6 font-semibold text-center">Tanggal Jatuh Tempo</th>
                            <th class="py-4 px-6 font-semibold text-center">Status</th>
                            <th class="py-4 px-6 font-semibold text-center w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100" id="angsuranTableBody">
                        @foreach($kontrak->jadwalAngsuran as $jadwal)
                        <tr class="hover:bg-gray-50/80 transition-colors" 
                            data-date="{{ \Carbon\Carbon::parse($jadwal->tanggal_jatuh_tempo)->format('Y-m-d') }}"
                            data-amount="{{ $jadwal->angsuran_per_bulan }}">
                            <td class="py-4 px-6 text-center font-medium text-gray-600">{{ $jadwal->angsuran_ke }}</td>
                            <td class="py-4 px-6 text-right font-semibold text-gray-800">
                                Rp {{ number_format($jadwal->angsuran_per_bulan, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-6 text-center text-gray-600">
                                {{ \Carbon\Carbon::parse($jadwal->tanggal_jatuh_tempo)->format('d M Y') }}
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
                            <td class="py-4 px-6 text-center">
                                @if(!$jadwal->is_paid)
                                    <form action="{{ route('angsuran.payment', $jadwal->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membayar tagihan angsuran ke-{{ $jadwal->angsuran_ke }}?')">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-white bg-green-600 hover:bg-green-700 rounded-lg transition-colors shadow-sm">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            Bayar
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-gray-400 font-medium italic">Selesai</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        
                        <!-- State Kosong -->
                        <tr id="emptyRow" style="display: none;">
                            <td colspan="5" class="py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                    <p class="text-base font-medium text-gray-900">Tidak ada data</p>
                                    <p class="text-sm">Tidak ada jadwal angsuran pada rentang tanggal tersebut.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Footer Navigation -->
        <div class="mt-8 text-center">
            <a href="{{ route('kontrak.index') }}" class="inline-flex items-center text-gray-500 hover:text-indigo-600 font-medium text-sm transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar Kontrak
            </a>
        </div>
    </div>

    <!-- MODAL CEK DENDA -->
    <div id="penaltyModal" class="fixed inset-0 z-50 hidden bg-black/50 overflow-y-auto h-full w-full backdrop-blur-sm">
        <div class="relative top-20 mx-auto p-6 border w-full max-w-3xl shadow-2xl rounded-2xl bg-white modal-enter">
            <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-4">
                <h3 class="text-xl font-bold text-gray-900">Rincian Denda Keterlambatan</h3>
                <button onclick="closePenaltyModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="mb-4 bg-amber-50 p-3 rounded-lg text-sm text-amber-800 border border-amber-100">
                <p><strong>Aturan Denda:</strong> Keterlambatan 1 hari dikenakan denda 0,1% dari jumlah angsuran yang belum dibayar.</p>
            </div>

            <div class="overflow-x-auto border border-gray-200 rounded-xl">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-sm border-b border-gray-200">
                            <th class="py-3 px-4 font-semibold">Tanggal Jatuh Tempo</th>
                            <th class="py-3 px-4 font-semibold text-center">Hari Keterlambatan</th>
                            <th class="py-3 px-4 font-semibold text-right">Total Denda</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @php $hasPenalty = false; @endphp
                        @foreach($kontrak->jadwalAngsuran as $jadwal)
                            @php
                                $denda = $jadwal->hitungDenda(\Carbon\Carbon::now()->format('Y-m-d'));
                            @endphp
                            
                            @if(!$jadwal->is_paid && $denda['hari_keterlambatan'] > 0)
                                @php $hasPenalty = true; @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="py-3 px-4 text-gray-700">{{ \Carbon\Carbon::parse($jadwal->tanggal_jatuh_tempo)->format('d M Y') }}</td>
                                    <td class="py-3 px-4 text-center font-semibold text-red-600">{{ $denda['hari_keterlambatan'] }} Hari</td>
                                    <td class="py-3 px-4 text-right font-bold text-gray-800">Rp {{ number_format($denda['total_denda'], 0, ',', '.') }}</td>
                                </tr>
                            @endif
                        @endforeach

                        @if(!$hasPenalty)
                            <tr>
                                <td colspan="3" class="py-8 text-center text-gray-500">
                                    <svg class="w-10 h-10 text-green-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <p class="font-medium text-gray-900">Tidak ada denda!</p>
                                    <p class="text-sm">Semua tagihan sudah dibayar atau belum melewati tanggal acuan.</p>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            
            <div class="mt-6 flex justify-end">
                <button onclick="closePenaltyModal()" class="px-5 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const penaltyModal = document.getElementById('penaltyModal');
            
            window.openPenaltyModal = function() {
                penaltyModal.classList.remove('hidden');
            };

            window.closePenaltyModal = function() {
                penaltyModal.classList.add('hidden');
            };

            penaltyModal.addEventListener('click', function(e) {
                if (e.target === penaltyModal) {
                    closePenaltyModal();
                }
            });

            const dateRangeInput = document.getElementById('dateRangeFilter');
            const tableBody = document.getElementById('angsuranTableBody');
            const rows = tableBody.querySelectorAll('tr[data-date]');
            const emptyRow = document.getElementById('emptyRow');
            
            const filteredSummary = document.getElementById('filteredSummary');
            const totalFilteredAmount = document.getElementById('totalFilteredAmount');
            const resetFilterBtn = document.getElementById('resetFilterBtn');
            const clearDateBtn = document.getElementById('clearDateBtn');

            const formatRupiah = (number) => {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number).replace("Rp", "Rp ");
            };

            const fp = flatpickr(dateRangeInput, {
                mode: "range",
                dateFormat: "Y-m-d",
                altInput: true,
                altFormat: "d M Y",
                locale: { rangeSeparator: " - " },
                onChange: function(selectedDates, dateStr) {
                    if (selectedDates.length > 0) {
                        resetFilterBtn.classList.remove('hidden');
                        clearDateBtn.classList.remove('hidden');
                        if (selectedDates.length === 2) {
                            filterTable(selectedDates[0], selectedDates[1]);
                        }
                    } else {
                        resetFilterBtn.classList.add('hidden');
                        clearDateBtn.classList.add('hidden');
                        resetTable();
                    }
                }
            });

            function filterTable(startDate, endDate) {
                let visibleCount = 0;
                let totalAmount = 0;

                rows.forEach(row => {
                    const rowDate = new Date(row.getAttribute('data-date'));
                    rowDate.setHours(0,0,0,0);
                    
                    if (rowDate >= startDate && rowDate <= endDate) {
                        row.style.display = '';
                        visibleCount++;
                        const amount = parseFloat(row.getAttribute('data-amount')) || 0;
                        totalAmount += amount;
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                emptyRow.style.display = visibleCount === 0 ? '' : 'none';
                filteredSummary.classList.remove('hidden');
                totalFilteredAmount.textContent = formatRupiah(totalAmount);
            }

            function resetTable() {
                rows.forEach(row => row.style.display = '');
                emptyRow.style.display = 'none';
                filteredSummary.classList.add('hidden');
                totalFilteredAmount.textContent = 'Rp 0';
            }

            resetFilterBtn.addEventListener('click', function() {
                fp.clear();
            });

            clearDateBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                fp.clear();
            });
        });
    </script>
</body>
</html>