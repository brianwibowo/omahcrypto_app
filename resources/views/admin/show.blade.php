<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Verifikasi Pendaftaran: {{ $subscription->user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative dark:bg-red-900 dark:border-red-600 dark:text-red-300" role="alert">
                    <strong class="font-bold">Oops! Ada yang salah:</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 grid grid-cols-1 md:grid-cols-3 gap-6">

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

                        {{-- DATA PAKET & ADD-ON (DIPERBAIKI) --}}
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

                    <div class="md:col-span-1 space-y-6">
                        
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
                        </div>

                        <form method="POST" action="{{ route('admin.subscriptions.update', $subscription) }}">
                            @csrf
                            @method('PATCH') 
                            
                            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 p-4 rounded-lg shadow-sm space-y-4">
                                <h3 class="text-lg font-medium border-b pb-2">Aksi Verifikasi</h3>
                                
                                <div>
                                    <x-input-label for="status" :value="__('Keputusan Admin:')" />
                                    <select id="status" name="status" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm text-sm">
                                        <option value="pending" {{ $subscription->status == 'pending' ? 'selected' : '' }} disabled>-- Pilih Keputusan --</option>
                                        <option value="active" {{ $subscription->status == 'active' ? 'selected' : '' }} class="text-green-600 font-bold">✓ SETUJUI (Active)</option>
                                        <option value="revisi" {{ $subscription->status == 'revisi' ? 'selected' : '' }} class="text-orange-600 font-bold">⚠ MINTA REVISI</option>
                                        <option value="failed" {{ $subscription->status == 'failed' ? 'selected' : '' }} class="text-red-600 font-bold">✕ TOLAK (Failed)</option>
                                    </select>
                                </div>

                                <div id="revision-note-container" class="hidden animate-fade-in-down">
                                    <x-input-label for="revision_note" :value="__('Catatan Revisi (Wajib diisi)')" />
                                    <textarea id="revision_note" name="revision_note" rows="3" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm text-sm" placeholder="Contoh: Bukti transfer buram, mohon upload ulang...">{{ old('revision_note', $subscription->revision_note) }}</textarea>
                                </div>

                                <div class="block pt-2">
                                    <label for="admin_has_added_to_discord" class="inline-flex items-start">
                                        <input id="admin_has_added_to_discord" type="checkbox" 
                                               class="mt-1 rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" 
                                               name="admin_has_added_to_discord" value="1"
                                               {{ $subscription->admin_has_added_to_discord ? 'checked' : '' }}>
                                        <span class="ms-2 text-sm text-gray-600 dark:text-gray-400 leading-tight">{{ __('Saya sudah memasukkan user ini ke Discord Community') }}</span>
                                    </label>
                                </div>
                                
                                <div class="pt-2">
                                    <x-primary-button class="w-full justify-center bg-gray-800 hover:bg-gray-700">
                                        {{ __('Simpan Keputusan') }}
                                    </x-primary-button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const statusSelect = document.getElementById('status');
            const revisionContainer = document.getElementById('revision-note-container');
            const revisionNote = document.getElementById('revision_note');

            function toggleRevisionNote() {
                if (statusSelect.value === 'revisi') {
                    revisionContainer.classList.remove('hidden');
                    revisionNote.required = true; // Jadikan wajib jika revisi
                } else {
                    revisionContainer.classList.add('hidden');
                    revisionNote.required = false; // Tidak wajib jika bukan revisi
                }
            }

            // Jalankan saat halaman load
            toggleRevisionNote();

            // Jalankan saat dropdown berubah
            statusSelect.addEventListener('change', toggleRevisionNote);
        });
    </script>
    @endpush

</x-app-layout>