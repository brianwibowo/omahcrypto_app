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

                    <div class="md:col-span-2 space-y-4">
                        
                        <div>
                            <h3 class="text-lg font-medium">Data Pendaftar</h3>
                            <dl class="mt-2 border-t border-b border-gray-200 dark:border-gray-700 divide-y divide-gray-200 dark:divide-gray-700">
                                <div class="py-3 flex justify-between text-sm font-medium">
                                    <dt class="text-gray-500 dark:text-gray-400">Nama Lengkap</dt>
                                    <dd class="text-gray-900 dark:text-white">{{ $subscription->user->name }}</dd>
                                </div>
                                <div class="py-3 flex justify-between text-sm font-medium">
                                    <dt class="text-gray-500 dark:text-gray-400">Email</dt>
                                    <dd class="text-gray-900 dark:text-white">{{ $subscription->user->email }}</dd>
                                </div>
                                <div class="py-3 flex justify-between text-sm font-medium">
                                    <dt class="text-gray-500 dark:text-gray-400">No. WhatsApp</dt>
                                    <dd class="text-gray-900 dark:text-white">{{ $subscription->user_form_data['no_wa'] }}</dd>
                                </div>
                                <div class="py-3 flex justify-between text-sm font-medium">
                                    <dt class="text-gray-500 dark:text-gray-400">Akun Discord</dt>
                                    <dd class="text-gray-900 dark:text-white">{{ $subscription->user_form_data['akun_discord'] }}</dd>
                                </div>
                                <div class="py-3 flex justify-between text-sm font-medium">
                                    <dt class="text-gray-500 dark:text-gray-400">Alamat</dt>
                                    <dd class="text-gray-900 dark:text-white">{{ $subscription->user_form_data['alamat'] }}</dd>
                                </div>
                            </dl>
                        </div>

                        <div>
                            <h3 class="text-lg font-medium">Data Paket</h3>
                            <dl class="mt-2 border-t border-b border-gray-200 dark:border-gray-700 divide-y divide-gray-200 dark:divide-gray-700">
                                <div class="py-3 flex justify-between text-sm font-medium">
                                    <dt class="text-gray-500 dark:text-gray-400">Paket Dipilih</dt>
                                    <dd class="text-gray-900 dark:text-white">{{ $subscription->package->name }}</dd>
                                </div>
                                <div class="py-3 flex justify-between text-sm font-medium">
                                    <dt class="text-gray-500 dark:text-gray-400">Harga</dt>
                                    <dd class="text-gray-900 dark:text-white">Rp {{ number_format($subscription->package->price, 0, ',', '.') }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <div class="md:col-span-1 space-y-6">
                        
                        <div>
                            <h3 class="text-lg font-medium">Bukti Pembayaran</h3>
                            <div class="mt-2 border border-gray-200 dark:border-gray-700 rounded-lg p-2">
                                <a href="{{ asset('storage/' . $subscription->proof_of_payment_url) }}" target="_blank" rel="noopener noreferrer">
                                    <img src="{{ asset('storage/' . $subscription->proof_of_payment_url) }}" 
                                         alt="Bukti Pembayaran" 
                                         class="rounded-lg w-full object-contain">
                                </a>
                                <a href="{{ asset('storage/' . $subscription->proof_of_payment_url) }}" target="_blank" rel="noopener noreferrer" 
                                   class="mt-2 block text-center text-sm text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-200">
                                    Lihat Ukuran Penuh
                                </a>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.subscriptions.update', $subscription) }}">
                            @csrf
                            @method('PATCH') <div class="bg-gray-50 dark:bg-gray-900 p-4 rounded-lg shadow space-y-4">
                                <h3 class="text-lg font-medium">Aksi Verifikasi</h3>
                                <div>
                                    <x-input-label for="status" :value="__('Ubah Status Menjadi:')" />
                                    <select id="status" name="status" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                        <option value="revisi" {{ $subscription->status == 'revisi' ? 'selected' : '' }}>Revisi (Minta Perbaikan)</option>
                                        <option value="active" {{ $subscription->status == 'active' ? 'selected' : '' }}>Setujui (Active)</option>
                                        <option value="failed" {{ $subscription->status == 'failed' ? 'selected' : '' }}>Tolak (Failed)</option>
                                        <option value="pending" {{ $subscription->status == 'pending' ? 'selected' : '' }} disabled>Diproses (Saat ini)</option>
                                    </select>
                                </div>

                                <div id="revision-note-container" class="hidden">
                                    <x-input-label for="revision_note" :value="__('Alasan Revisi (Wajib diisi)')" />
                                    <textarea id="revision_note" name="revision_note" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('revision_note', $subscription->revision_note) }}</textarea>
                                </div>

                                <div class="block">
                                    <label for="admin_has_added_to_discord" class="inline-flex items-center">
                                        <input id="admin_has_added_to_discord" type="checkbox" 
                                               class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" 
                                               name="admin_has_added_to_discord" value="1"
                                               {{ $subscription->admin_has_added_to_discord ? 'checked' : '' }}>
                                        <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('User sudah dimasukkan ke Discord?') }}</span>
                                    </label>
                                </div>
                                
                                <div>
                                    <x-primary-button class="w-full justify-center">
                                        {{ __('Simpan Perubahan') }}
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

            function toggleRevisionNote() {
                if (statusSelect.value === 'revisi') {
                    revisionContainer.classList.remove('hidden');
                } else {
                    revisionContainer.classList.add('hidden');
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