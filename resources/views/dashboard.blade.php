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
                        
                        <div class="mb-6">
                            <h3 class="text-2xl font-bold mb-2">Riwayat Langganan Anda</h3>
                            <p class="text-gray-600 dark:text-gray-400">Selamat datang kembali, <span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ $user->name }}</span>. Berikut adalah status langganan Anda.</p>
                        </div>

                        <div class="overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-lg shadow">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">No</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Jenis Pilihan</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tanggal Berlangganan</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Langganan Berakhir</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach ($subscriptions as $subscription)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $loop->iteration }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">{{ $subscription->package->name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                {{ $subscription->subscription_start_date ? \Carbon\Carbon::parse($subscription->subscription_start_date)->format('d M Y') : '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                {{ $subscription->subscription_end_date ? \Carbon\Carbon::parse($subscription->subscription_end_date)->format('d M Y') : '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                @if($subscription->status == 'pending')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300">Diproses</span>
                                                @elseif($subscription->status == 'active')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">Aktif</span>
                                                @elseif($subscription->status == 'revisi')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300">Revisi</span>
                                                @elseif($subscription->status == 'expired')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">Berakhir</span>
                                                @else
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300">Ditolak/Gagal</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                <a href="{{ route('subscription.show', $subscription) }}" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-md transition-colors">
                                                    Lihat Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    
                    @else

                        @if ($revisionSubscription)
                            <div class="mb-6 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg dark:bg-yellow-900/20 dark:border-yellow-600" role="alert">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.742-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-bold text-yellow-800 dark:text-yellow-300">Perlu Revisi</p>
                                        <p class="mt-1 text-sm text-yellow-700 dark:text-yellow-400">Pendaftaran Anda perlu diperbaiki. Mohon periksa catatan dari admin di bawah dan kirim ulang formulir Anda.</p>
                                        <blockquote class="mt-3 pl-4 border-l-2 border-yellow-500 italic text-sm text-yellow-800 dark:text-yellow-300 bg-yellow-100 dark:bg-yellow-900/40 p-2 rounded">
                                            "{{ $revisionSubscription->revision_note }}"
                                        </blockquote>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <div class="mb-6">
                            <h3 class="text-2xl font-bold mb-2">Lengkapi Pendaftaran Anda</h3>
                            <p class="text-gray-600 dark:text-gray-400">Satu langkah lagi untuk bergabung. Silakan lengkapi data di bawah ini.</p>
                        </div>

                        <form method="POST" action="{{ route('subscribe.store') }}" enctype="multipart/form-data">
                            @csrf 
                            
                            @php
                                $data = $revisionSubscription;
                                $formData = $data ? $data->user_form_data : [];
                            @endphp

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="name" :value="__('Nama Lengkap (Sesuai KTP)')" />
                                    <x-text-input id="name" class="block mt-1 w-full bg-gray-100 dark:bg-gray-700 cursor-not-allowed" type="text" name="name" :value="$user->name" required readonly />
                                </div>
                                <div>
                                    <x-input-label for="email" :value="__('Email Aktif')" />
                                    <x-text-input id="email" class="block mt-1 w-full bg-gray-100 dark:bg-gray-700 cursor-not-allowed" type="email" name="email" :value="$user->email" required readonly />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                                <div>
                                    <x-input-label for="no_wa" :value="__('No. WhatsApp (Aktif)')" />
                                    <x-text-input id="no_wa" class="block mt-1 w-full" type="text" name="no_wa" :value="old('no_wa', $formData['no_wa'] ?? null)" required placeholder="Contoh: 08123456789" />
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Format: 08xxxxxxxxxx</p>
                                </div>
                                <div>
                                    <x-input-label for="akun_discord" :value="__('Akun Discord')" />
                                    <x-text-input id="akun_discord" class="block mt-1 w-full" type="text" name="akun_discord" :value="old('akun_discord', $formData['akun_discord'] ?? null)" required placeholder="Contoh: budicrypto#1234" />
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Username#1234</p>
                                </div>
                            </div>

                            <div class="mt-6">
                                <x-input-label for="alamat" :value="__('Alamat (Domisili)')" />
                                <textarea id="alamat" name="alamat" rows="3" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required placeholder="Masukkan alamat lengkap Anda">{{ old('alamat', $formData['alamat'] ?? null) }}</textarea>
                            </div>

                            <div class="mt-6">
                                <x-input-label :value="__('Pilih Paket Langganan')" class="mb-3" />
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach ($packages as $package)
                                    @php
                                        $checked = (old('package_id', $data->package_id ?? null) == $package->id);
                                    @endphp
                                    <label for="package-{{ $package->id }}" class="relative flex cursor-pointer rounded-lg border p-4 shadow-sm focus:outline-none {{ $checked ? 'border-indigo-600 ring-2 ring-indigo-600' : 'border-gray-300 dark:border-gray-600' }} hover:border-indigo-400 transition-all">
                                        <input id="package-{{ $package->id }}" type="radio" name="package_id" value="{{ $package->id }}" class="sr-only" {{ $checked ? 'checked' : '' }} required>
                                        <span class="flex flex-1">
                                            <span class="flex flex-col">
                                                <span class="block text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $package->name }}</span>
                                                <span class="mt-1 flex items-center text-sm text-gray-500 dark:text-gray-400">Durasi: {{ $package->duration_in_days }} hari</span>
                                                <span class="mt-2 text-lg font-bold text-indigo-600 dark:text-indigo-400">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                                            </span>
                                        </span>
                                        @if($checked)
                                        <svg class="h-5 w-5 text-indigo-600 absolute top-4 right-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        @endif
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            
                            <div class="mt-6 p-5 bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-gray-900 dark:to-gray-800 rounded-lg border border-indigo-200 dark:border-gray-700">
                                <h4 class="font-semibold text-gray-900 dark:text-gray-100 mb-3 flex items-center">
                                    <svg class="h-5 w-5 mr-2 text-indigo-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z" />
                                        <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd" />
                                    </svg>
                                    Informasi Pembayaran
                                </h4>
                                <div class="space-y-2 text-sm text-gray-700 dark:text-gray-300">
                                    <p class="flex items-start">
                                        <span class="font-medium mr-2">Bank:</span>
                                        <span>BCA / Mandiri / BNI</span>
                                    </p>
                                    <p class="flex items-start">
                                        <span class="font-medium mr-2">No. Rekening:</span>
                                        <span class="font-mono bg-white dark:bg-gray-800 px-2 py-1 rounded">1234567890</span>
                                    </p>
                                    <p class="flex items-start">
                                        <span class="font-medium mr-2">A.n:</span>
                                        <span>Nama Pemilik Rekening</span>
                                    </p>
                                </div>
                            </div>

                            <div class="mt-6">
                                @if ($data && $data->proof_of_payment_url)
                                    <div class="mb-4 p-4 bg-gray-50 dark:bg-gray-900 rounded-lg border border-gray-200 dark:border-gray-700">
                                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Bukti Bayar Saat Ini (Ditolak/Revisi):</p>
                                        <div class="flex items-center space-x-3">
                                            <img src="{{ asset('storage/' . $data->proof_of_payment_url) }}" alt="Bukti Pembayaran" class="h-20 w-20 object-cover rounded border border-gray-300 dark:border-gray-600 cursor-pointer hover:opacity-80 transition" onclick="window.open(this.src, '_blank')">
                                            <a href="{{ asset('storage/' . $data->proof_of_payment_url) }}" target="_blank" class="inline-flex items-center text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300">
                                                <svg class="h-4 w-4 mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                </svg>
                                                Lihat Gambar Penuh
                                            </a>
                                        </div>
                                    </div>
                                @endif
                                
                                <x-input-label for="proof_of_payment">
                                    {{ $data ? 'Upload Bukti Pembayaran BARU (Kosongkan jika tidak ada perubahan)' : 'Upload Bukti Pembayaran (JPG, PNG, PDF)' }}
                                </x-input-label>
                                <input id="proof_of_payment" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 mt-1" type="file" name="proof_of_payment" accept="image/*,application/pdf" {{ !$data ? 'required' : '' }} onchange="previewImage(event)">
                                
                                <!-- Preview Image -->
                                <div id="imagePreview" class="mt-4 hidden">
                                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Preview:</p>
                                    <img id="preview" src="" alt="Preview" class="max-w-xs h-auto rounded-lg border border-gray-300 dark:border-gray-600 shadow">
                                </div>
                            </div>
                            
                            <div class="block mt-6">
                                <label for="agreement" class="inline-flex items-start">
                                    <input id="agreement" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800 mt-1" name="agreement" required>
                                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">
                                        {{ __('Saya menyetujui syarat dan ketentuan yang berlaku serta menyatakan bahwa data yang saya isi adalah benar dan dapat dipertanggungjawabkan.') }}
                                    </span>
                                </label>
                            </div>

                            <div class="flex items-center justify-end mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                                <x-primary-button class="ms-3 px-6 py-3">
                                    {{ $data ? 'Kirim Ulang Pendaftaran' : 'Kirim Pendaftaran' }}
                                </x-primary-button>
                            </div>
                        </form>
                    
                    @endif 
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('preview');
            const previewContainer = document.getElementById('imagePreview');
            
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                }
                
                reader.readAsDataURL(file);
            } else {
                previewContainer.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>