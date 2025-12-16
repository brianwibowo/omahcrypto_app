<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Detail Pendaftaran Anda
        </h2>
    </x-slot>
    
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    {{-- KOLOM KIRI: DATA LENGKAP --}}
                    <div class="md:col-span-2 space-y-6">
                        
                        {{-- DATA PENDAFTAR --}}
                        <div>
                            <h3 class="text-lg font-bold border-b border-gray-200 dark:border-gray-700 pb-2 mb-3">Data Pendaftar</h3>
                            <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                                <div class="sm:col-span-1">
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Nama Lengkap</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $subscription->user->name }}</dd>
                                </div>
                                <div class="sm:col-span-1">
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $subscription->user->email }}</dd>
                                </div>
                                <div class="sm:col-span-1">
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">No. WhatsApp</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $subscription->user_form_data['no_wa'] }}</dd>
                                </div>
                                <div class="sm:col-span-1">
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Akun Discord</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $subscription->user_form_data['akun_discord'] }}</dd>
                                </div>
                                <div class="sm:col-span-2">
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Alamat</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $subscription->user_form_data['alamat'] }}</dd>
                                </div>
                            </dl>
                        </div>

                        {{-- DATA PAKET & ADD-ON --}}
                        <div>
                            <h3 class="text-lg font-bold border-b border-gray-200 dark:border-gray-700 pb-2 mb-3">Rincian Paket & Pembayaran</h3>
                            <div class="bg-gray-50 dark:bg-gray-900 p-4 rounded-lg">
                                <dl class="divide-y divide-gray-200 dark:divide-gray-700">
                                    <div class="py-2 flex justify-between text-sm">
                                        <dt class="font-medium text-gray-500 dark:text-gray-400">Paket Dasar</dt>
                                        <dd class="text-gray-900 dark:text-white">{{ $subscription->package->name }} (Rp {{ number_format($subscription->package->price, 0, ',', '.') }})</dd>
                                    </div>

                                    {{-- TAMPILAN STATUS ADD-ON --}}
                                    <div class="py-2 flex justify-between text-sm items-center">
                                        <dt class="font-medium text-gray-500 dark:text-gray-400">Mentoring Private 1o1 (Add-on)</dt>
                                        <dd>
                                            @if($subscription->is_mentoring)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">
                                                    YA (+ Rp 400.000)
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                                                    TIDAK
                                                </span>
                                            @endif
                                        </dd>
                                    </div>

                                    <div class="py-2 flex justify-between text-base font-bold border-t border-gray-300 dark:border-gray-600 mt-2 pt-2">
                                        <dt class="text-gray-900 dark:text-white">Total Tagihan</dt>
                                        <dd class="text-indigo-600 dark:text-indigo-400">
                                            @php
                                                $total = $subscription->package->price + ($subscription->is_mentoring ? 400000 : 0);
                                            @endphp
                                            Rp {{ number_format($total, 0, ',', '.') }}
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </div>
                    
                    {{-- KOLOM KANAN: BUKTI & STATUS --}}
                    <div class="md:col-span-1 space-y-6">
                        
                        {{-- BUKTI PEMBAYARAN dengan Preview yang Bagus --}}
                        <div>
                            <h3 class="text-lg font-bold mb-3">Bukti Pembayaran</h3>
                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-2 bg-gray-50 dark:bg-gray-900">
                                <a href="{{ asset('storage/' . $subscription->proof_of_payment_url) }}" target="_blank" rel="noopener noreferrer" class="block group relative">
                                    <img src="{{ asset('storage/' . $subscription->proof_of_payment_url) }}" 
                                         alt="Bukti Pembayaran" 
                                         class="rounded-lg w-full object-contain max-h-64 mx-auto group-hover:opacity-75 transition">
                                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                        <span class="bg-black bg-opacity-50 text-white px-3 py-1 rounded-full text-xs">Klik untuk perbesar</span>
                                    </div>
                                </a>
                            </div>
                            <a href="{{ asset('storage/' . $subscription->proof_of_payment_url) }}" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="mt-2 block text-center text-sm text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-200 font-medium">
                                📥 Lihat Ukuran Penuh
                            </a>
                        </div>
                        
                        {{-- STATUS PENDAFTARAN --}}
                        <div class="bg-gray-50 dark:bg-gray-900 p-4 rounded-lg shadow border border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-bold mb-4">Status Pendaftaran</h3>
                            
                            <div class="space-y-3">
                                @if($subscription->status == 'pending')
                                    <div class="text-center">
                                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300">
                                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Sedang Diproses
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-600 dark:text-gray-400 text-center mt-2 leading-relaxed">
                                        Pendaftaran Anda sedang diperiksa oleh Admin. Mohon tunggu maksimal 1x24 jam.
                                    </p>
                                
                                @elseif($subscription->status == 'active')
                                    <div class="text-center">
                                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">
                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Aktif
                                        </span>
                                    </div>
                                    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-3 mt-3">
                                        <p class="text-xs text-green-800 dark:text-green-300 text-center font-medium">
                                            🎉 Selamat! Akun Anda telah aktif. Silakan cek Discord Anda untuk bergabung dengan komunitas.
                                        </p>
                                    </div>
                                
                                @elseif($subscription->status == 'failed')
                                    <div class="text-center">
                                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300">
                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                            </svg>
                                            Ditolak / Gagal
                                        </span>
                                    </div>
                                    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-3 mt-3">
                                        <p class="text-xs text-red-800 dark:text-red-300 text-center">
                                            Maaf, pendaftaran Anda ditolak. Silakan hubungi admin untuk info lebih lanjut.
                                        </p>
                                    </div>
                                @endif
                            </div>
                            
                            {{-- Info Tambahan jika ada checkbox Discord --}}
                            @if($subscription->admin_has_added_to_discord)
                                <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center text-xs text-green-600 dark:text-green-400">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Sudah ditambahkan ke Discord
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>