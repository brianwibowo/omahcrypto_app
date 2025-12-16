<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    @if (session('success'))
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-6">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative dark:bg-green-900 dark:border-green-600 dark:text-green-300" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @php
                        $activeSubscription = $subscriptions->firstWhere('status', 'active');
                        $pendingSubscription = $subscriptions->firstWhere('status', 'pending');
                        $revisionSubscription = $subscriptions->firstWhere('status', 'revisi');
                    @endphp

                    @if ($activeSubscription || $pendingSubscription)
                        
                        {{-- STATUS BERLANGGANAN --}}
                        <div class="mb-6 border-b border-gray-200 dark:border-gray-700 pb-4">
                            <h3 class="text-2xl font-bold mb-1">Riwayat Langganan</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Halo <span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ $user->name }}</span>, berikut status keanggotaan Anda.</p>
                        </div>

                        <div class="overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">No</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Paket</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach ($subscriptions as $subscription)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loop->iteration }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold">{{ $subscription->package->name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                @if($subscription->status == 'active')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                                                @elseif($subscription->status == 'pending')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Menunggu</span>
                                                @else
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($subscription->status) }}</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                <a href="{{ route('subscription.show', $subscription) }}" class="text-indigo-600 hover:text-indigo-900">Detail</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    
                    @else

                        @if ($revisionSubscription)
                            {{-- ALERT REVISI --}}
                            <div class="mb-8 bg-orange-50 border border-orange-200 rounded-lg p-4 dark:bg-orange-900/20 dark:border-orange-700">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-orange-400" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.742-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-bold text-orange-800 dark:text-orange-300">Pendaftaran Perlu Revisi</h3>
                                        <div class="mt-2 text-sm text-orange-700 dark:text-orange-400">
                                            <p>"{{ $revisionSubscription->revision_note }}"</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <div class="mb-8">
                            <h3 class="text-2xl font-bold mb-2 text-gray-900 dark:text-white">Formulir Pendaftaran Omah Crypto</h3>
                            <p class="text-gray-500 dark:text-gray-400">Silakan pilih paket dan lengkapi data di bawah ini.</p>
                        </div>

                        <form method="POST" action="{{ route('subscribe.store') }}" enctype="multipart/form-data" class="space-y-6" id="subscribeForm">
                            @csrf 
                            
                            @php
                                $data = $revisionSubscription;
                                $formData = $data ? $data->user_form_data : [];
                            @endphp

                            {{-- DATA DIRI --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="name" :value="__('Nama Lengkap')" />
                                    <x-text-input id="name" class="block mt-1 w-full bg-gray-100 dark:bg-gray-700 cursor-not-allowed opacity-75" type="text" :value="$user->name" readonly />
                                </div>
                                <div>
                                    <x-input-label for="email" :value="__('Email')" />
                                    <x-text-input id="email" class="block mt-1 w-full bg-gray-100 dark:bg-gray-700 cursor-not-allowed opacity-75" type="email" :value="$user->email" readonly />
                                </div>
                                <div>
                                    <x-input-label for="no_wa" :value="__('No. WhatsApp')" />
                                    <x-text-input id="no_wa" class="block mt-1 w-full" type="text" name="no_wa" :value="old('no_wa', $formData['no_wa'] ?? null)" required placeholder="08xxxxxxxxxx" />
                                </div>
                                <div>
                                    <x-input-label for="akun_discord" :value="__('Username Discord (Akan dimasukkan ke Community Discord Omah Crypto')" />
                                    <x-text-input id="akun_discord" class="block mt-1 w-full" type="text" name="akun_discord" :value="old('akun_discord', $formData['akun_discord'] ?? null)" required placeholder="username#1234" />
                                </div>
                            </div>

                            <div>
                                <x-input-label for="alamat" :value="__('Alamat Domisili')" />
                                <textarea id="alamat" name="alamat" rows="2" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>{{ old('alamat', $formData['alamat'] ?? null) }}</textarea>
                            </div>

                            {{-- PILIHAN PAKET & LAYANAN --}}
                            <div class="bg-gray-50 dark:bg-gray-900/50 p-6 rounded-xl border border-gray-200 dark:border-gray-700">
                                <h4 class="font-bold text-lg text-gray-900 dark:text-white mb-4">Pilihan Paket & Layanan</h4>
                                
                                <div class="mb-4">
                                    <x-input-label for="package_id" :value="__('Pilih Paket Langganan')" />
                                    <select id="package_id" name="package_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required onchange="calculateTotal()">
                                        <option value="" data-price="0">-- Pilih Paket --</option>
                                        
                                        @foreach ($packages as $package)
                                            <option value="{{ $package->id }}" 
                                                    data-price="{{ $package->price }}" 
                                                    {{ (old('package_id', $data->package_id ?? null) == $package->id) ? 'selected' : '' }}>
                                                {{ $package->name }} - Rp {{ number_format($package->price, 0, ',', '.') }} ({{ $package->duration_in_days }} Hari)
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label class="inline-flex items-center p-3 w-full border rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors bg-white dark:bg-gray-900 border-gray-300 dark:border-gray-600">
                                        <input type="checkbox" id="addon_mentoring" name="addon_mentoring" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" onchange="calculateTotal()" {{ old('addon_mentoring') ? 'checked' : '' }}>
                                        <span class="ms-3 flex-1">
                                            <span class="block text-sm font-medium text-gray-900 dark:text-gray-100">Mentoring Private 1o1 (Add-on)</span>
                                            <span class="block text-xs text-gray-500">Sesi eksklusif 4x sebulan</span>
                                        </span>
                                        <span class="text-sm font-bold text-indigo-600 dark:text-indigo-400">+ Rp 400.000</span>
                                    </label>
                                </div>

                                <div class="flex justify-between items-center pt-4 border-t border-gray-300 dark:border-gray-600">
                                    <span class="text-lg font-medium text-gray-700 dark:text-gray-300">Total Transfer:</span>
                                    <span id="total_display" class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">Rp 0</span>
                                </div>
                            </div>
                            
                            {{-- INFORMASI PEMBAYARAN --}}
                            <div class="bg-gradient-to-br from-indigo-50 to-blue-50 dark:from-gray-700 dark:to-gray-800 rounded-xl border border-indigo-100 dark:border-gray-600 p-6">
                                <h4 class="font-bold text-lg text-gray-900 dark:text-white mb-4 flex items-center">
                                    <svg class="w-6 h-6 mr-2 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                    </svg>
                                    Metode Pembayaran
                                </h4>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="bg-white dark:bg-gray-900 p-4 rounded-lg shadow-sm border border-gray-100 dark:border-gray-600">
                                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Bank Transfer</p>
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="font-bold text-gray-800 dark:text-gray-200">Bank Mandiri</span>
                                        </div>
                                        <p class="font-mono text-xl font-bold text-gray-900 dark:text-white tracking-wide">1800015799309</p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">a.n <span class="font-semibold">APRIANSYAH WIBOWO</span></p>
                                    </div>

                                    <div class="bg-white dark:bg-gray-900 p-4 rounded-lg shadow-sm border border-gray-100 dark:border-gray-600">
                                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">E-Wallet</p>
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="px-2 py-1 bg-orange-100 text-orange-700 text-xs font-bold rounded">ShopeePay</span>
                                            <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded">GoPay</span>
                                            <span class="px-2 py-1 bg-sky-100 text-sky-700 text-xs font-bold rounded">DANA</span>
                                        </div>
                                        <p class="font-mono text-xl font-bold text-gray-900 dark:text-white tracking-wide">085719713074</p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">a.n <span class="font-semibold">APRIANSYAH WIBOWO</span></p>
                                    </div>
                                </div>
                            </div>

                            {{-- UPLOAD BUKTI dengan Loading Indicator --}}
                            <div class="bg-gray-50 dark:bg-gray-900/50 p-6 rounded-lg border border-gray-200 dark:border-gray-700">
                                @if ($data && $data->proof_of_payment_url)
                                    <div class="mb-4">
                                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Bukti Bayar Sebelumnya:</p>
                                        <img src="{{ asset('storage/' . $data->proof_of_payment_url) }}" class="h-20 w-20 object-cover rounded-md border border-gray-300 dark:border-gray-600">
                                    </div>
                                @endif
                                
                                <x-input-label for="proof_of_payment">
                                    {{ $data ? 'Upload Bukti Pembayaran Baru' : 'Upload Bukti Transfer' }} <span class="text-red-500">*</span>
                                </x-input-label>
                                
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 mb-2">
                                    Format: JPG, PNG, PDF | Maksimal: 5 MB
                                </p>
                                
                                <input id="proof_of_payment" 
                                       class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-white dark:bg-gray-800 dark:border-gray-600 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" 
                                       type="file" 
                                       name="proof_of_payment" 
                                       accept="image/*,application/pdf" 
                                       {{ !$data ? 'required' : '' }} 
                                       onchange="handleFileUpload(event)">
                                
                                {{-- Loading Indicator --}}
                                <div id="uploadProgress" class="mt-4 hidden">
                                    <div class="flex items-center space-x-3 bg-blue-50 dark:bg-blue-900/20 p-3 rounded-lg border border-blue-200 dark:border-blue-800">
                                        <div class="flex-shrink-0">
                                            <svg class="animate-spin h-5 w-5 text-blue-600 dark:text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-blue-800 dark:text-blue-300">Memproses file...</p>
                                            <p id="uploadStatus" class="text-xs text-blue-600 dark:text-blue-400 mt-0.5">Mohon tunggu</p>
                                        </div>
                                    </div>
                                </div>
                                
                                {{-- Success Indicator --}}
                                <div id="uploadSuccess" class="mt-4 hidden">
                                    <div class="flex items-center space-x-3 bg-green-50 dark:bg-green-900/20 p-3 rounded-lg border border-green-200 dark:border-green-800">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-green-800 dark:text-green-300">File berhasil dipilih!</p>
                                            <p id="fileInfo" class="text-xs text-green-600 dark:text-green-400 mt-0.5"></p>
                                        </div>
                                    </div>
                                </div>
                                
                                {{-- Error Indicator --}}
                                <div id="uploadError" class="mt-4 hidden">
                                    <div class="flex items-center space-x-3 bg-red-50 dark:bg-red-900/20 p-3 rounded-lg border border-red-200 dark:border-red-800">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-red-800 dark:text-red-300">Gagal memproses file</p>
                                            <p id="errorMessage" class="text-xs text-red-600 dark:text-red-400 mt-0.5"></p>
                                        </div>
                                    </div>
                                </div>
                                
                                {{-- Image Preview --}}
                                <div id="imagePreview" class="mt-4 hidden">
                                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Preview:</p>
                                    <img id="preview" src="" alt="Preview" class="h-40 w-auto rounded-lg border border-gray-300 dark:border-gray-600 shadow-sm">
                                </div>
                            </div>
                            
                            {{-- AGREEMENT --}}
                            <div class="flex items-start">
                                <input id="agreement" type="checkbox" class="mt-1 w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" name="agreement" required>
                                <label for="agreement" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                                    Saya menyetujui <a href="https://drive.google.com/file/d/1aa3RqZQJPDy-4eIFXeHtc8DMcTnAuV-E/view?usp=sharing" target="_blank" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 underline font-semibold">syarat & ketentuan</a> dan menyatakan data yang diisi benar.
                                </label>
                            </div>

                            <div class="flex items-center justify-end pt-4 border-t border-gray-100 dark:border-gray-700">
                                <x-primary-button class="ms-3 px-8 py-3 bg-indigo-600 hover:bg-indigo-700 focus:ring-indigo-500">
                                    {{ $data ? 'Kirim Perbaikan' : 'Kirim Pendaftaran' }}
                                </x-primary-button>
                            </div>
                        </form>
                    
                    @endif 
                </div>
            </div>
        </div>
    </div>

    <script>
        // Handle File Upload dengan Loading & Validasi
        function handleFileUpload(event) {
            const file = event.target.files[0];
            const progressDiv = document.getElementById('uploadProgress');
            const successDiv = document.getElementById('uploadSuccess');
            const errorDiv = document.getElementById('uploadError');
            const previewContainer = document.getElementById('imagePreview');
            const preview = document.getElementById('preview');
            const uploadStatus = document.getElementById('uploadStatus');
            const fileInfo = document.getElementById('fileInfo');
            const errorMessage = document.getElementById('errorMessage');
            
            // Reset semua indicator
            progressDiv.classList.add('hidden');
            successDiv.classList.add('hidden');
            errorDiv.classList.add('hidden');
            previewContainer.classList.add('hidden');
            
            if (!file) return;
            
            // Validasi ukuran file (max 5MB)
            const maxSize = 5 * 1024 * 1024; // 5MB dalam bytes
            if (file.size > maxSize) {
                errorDiv.classList.remove('hidden');
                errorMessage.textContent = `Ukuran file terlalu besar (${(file.size / 1024 / 1024).toFixed(2)} MB). Maksimal 5 MB.`;
                event.target.value = ''; // Reset input
                return;
            }
            
            // Validasi tipe file
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
            if (!validTypes.includes(file.type)) {
                errorDiv.classList.remove('hidden');
                errorMessage.textContent = 'Format file tidak didukung. Gunakan JPG, PNG, atau PDF.';
                event.target.value = ''; // Reset input
                return;
            }
            
            // Tampilkan loading
            progressDiv.classList.remove('hidden');
            uploadStatus.textContent = 'Memvalidasi file...';
            
            // Simulasi proses upload (karena file belum benar-benar terupload ke server)
            setTimeout(() => {
                uploadStatus.textContent = 'Memproses file...';
                
                setTimeout(() => {
                    // Sembunyikan loading, tampilkan success
                    progressDiv.classList.add('hidden');
                    successDiv.classList.remove('hidden');
                    
                    // Tampilkan info file
                    const fileSizeMB = (file.size / 1024 / 1024).toFixed(2);
                    fileInfo.textContent = `${file.name} (${fileSizeMB} MB) - Siap diupload`;
                    
                    // Preview gambar jika file adalah image
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            preview.src = e.target.result;
                            previewContainer.classList.remove('hidden');
                        }
                        reader.readAsDataURL(file);
                    }
                }, 800);
            }, 500);
        }

        // Preview Gambar (fungsi lama, tetap dipertahankan untuk kompatibilitas)
        function previewImage(event) {
            handleFileUpload(event);
        }

        // Kalkulasi Total Harga Real-time
        function calculateTotal() {
            const packageSelect = document.getElementById('package_id');
            const addonCheckbox = document.getElementById('addon_mentoring');
            const totalDisplay = document.getElementById('total_display');

            const selectedOption = packageSelect.options[packageSelect.selectedIndex];
            let packagePrice = 0;
            
            if (selectedOption && selectedOption.value !== "") {
                packagePrice = parseFloat(selectedOption.getAttribute('data-price')) || 0;
            }

            const addonPrice = addonCheckbox.checked ? 400000 : 0;
            const total = packagePrice + addonPrice;

            const formattedTotal = new Intl.NumberFormat('id-ID', { 
                style: 'currency', 
                currency: 'IDR',
                minimumFractionDigits: 0 
            }).format(total);

            totalDisplay.textContent = formattedTotal;
        }

        // Jalankan saat load
        document.addEventListener('DOMContentLoaded', function() {
            calculateTotal();
        });

        // Validasi form sebelum submit
        document.getElementById('subscribeForm').addEventListener('submit', function(e) {
            const fileInput = document.getElementById('proof_of_payment');
            const file = fileInput.files[0];
            
            if (file) {
                const maxSize = 5 * 1024 * 1024;
                if (file.size > maxSize) {
                    e.preventDefault();
                    alert('Ukuran file terlalu besar! Maksimal 5 MB.');
                    return false;
                }
            }
        });
    </script>
</x-app-layout>