<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Kontrak Baru - IMS Finance</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .fade-in { animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">
    
    <nav class="bg-white border-b border-gray-200 px-6 py-4">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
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

    <div class="max-w-3xl mx-auto px-4 py-10 fade-in">
        
        <!-- Header Halaman -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Buat Kontrak Baru</h1>
            <p class="text-gray-500 mt-1">Masukkan data nasabah untuk menghasilkan jadwal angsuran.</p>
            
            @guest
                <!-- Pesan Informasi Login -->
                <div class="mt-4 flex items-center gap-2 bg-blue-50 text-blue-700 px-4 py-3 rounded-lg text-sm font-medium border border-blue-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Silakan login untuk melihat seluruh kontrak yang Anda buat.
                </div>
            @endguest
        </div>

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
                {{ session('error') }}
            </div>
        @endif

        <!-- Card Form -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-indigo-600 px-8 py-4 flex items-center justify-between">
                <h2 class="text-white font-semibold text-lg">Formulir Data Kontrak</h2>
                <a href="{{ route('home') }}" class="text-indigo-200 hover:text-white text-sm">&larr; Kembali</a>
            </div>
            
            <form action="{{ route('kontrak.store') }}" method="POST" class="p-8">
                @csrf
                <input type="hidden" name="preview_angsuran" id="preview_angsuran_input">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- No Kontrak -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Kontrak</label>
                        <input type="text" name="kontrak_no" value="{{ old('kontrak_no') }}" placeholder="Contoh: AGR00001" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                        @error('kontrak_no') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Nama Client -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Nasabah</label>
                        <input type="text" name="client_name" value="{{ old('client_name') }}" placeholder="Contoh: SUGUS" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                        @error('client_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- OTR (Harga Mobil) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Harga Mobil (OTR)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 font-medium">Rp</span>
                            <input type="number" id="otr" name="otr" value="{{ old('otr') }}" placeholder="Contoh: 240000000" required
                                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors font-semibold text-gray-800">
                        </div>
                        @error('otr') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Input DP Persentase -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Down Payment (%)</label>
                        <div class="relative">
                            <input type="number" id="down_payment_percentage" name="down_payment_percentage" value="{{ old('down_payment_percentage') }}" placeholder="Contoh: 20" required min="5" max="100"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors font-semibold text-gray-800">
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 font-medium">%</span>
                        </div>
                        @error('down_payment_percentage') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Tenor -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tenor (Bulan)</label>
                        <input type="number" id="tenor" name="tenor_bulan" value="{{ old('tenor_bulan') }}" placeholder="Contoh: 18" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                        @error('tenor_bulan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Real-time Calculator Preview -->
                <div class="bg-indigo-50 rounded-xl p-6 mb-8 border border-indigo-100">
                    <h3 class="text-sm font-bold text-indigo-800 uppercase tracking-wider mb-4">Kalkulasi Otomatis</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-500 text-sm">Total Down Payment</p>
                            <p id="preview_dp" class="text-xl font-bold text-gray-800">Rp 0</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Angsuran / Bulan</p>
                            <p id="preview_angsuran" class="text-xl font-bold text-indigo-600">Rp 0</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end gap-4">
                    <button type="reset" id="resetBtn" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        Reset Form
                    </button>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-colors">
                        Generate Jadwal Angsuran
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const otrInput = document.getElementById('otr');
        const tenorInput = document.getElementById('tenor');
        const dpInput = document.getElementById('down_payment_percentage');
        const previewDp = document.getElementById('preview_dp');
        const previewAngsuran = document.getElementById('preview_angsuran');
        const angsuranValue = document.getElementById('preview_angsuran_input');
        const resetBtn = document.getElementById('resetBtn');

        const formatRupiah = (number) => {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number).replace("Rp", "Rp ");
        }

        const calculate = () => {
            const otr = parseFloat(otrInput.value) || 0;
            const tenor = parseInt(tenorInput.value) || 1;
            const dpPercent = parseFloat(dpInput.value) || 0;
            
            let bunga = 0;
            if (tenor > 0 && tenor <= 12) {
                bunga = 12/100;
            } else if (tenor > 12 && tenor <= 24) {
                bunga = 14/100;
            } else {
                bunga = 16.5/100;
            }
            
            const dp = otr * (dpPercent / 100);
            const angsuran = ((otr - dp) + ((otr - dp) * bunga)) / tenor;

            previewDp.textContent = formatRupiah(dp);
            previewAngsuran.textContent = formatRupiah(Math.round(angsuran));

            angsuranValue.value = Math.round(angsuran);
        }

        otrInput.addEventListener('input', calculate);
        tenorInput.addEventListener('input', calculate);
        dpInput.addEventListener('input', calculate);
        
        resetBtn.addEventListener('click', () => {
            setTimeout(calculate, 10);
        });
        
        calculate();
    </script>
</body>
</html>