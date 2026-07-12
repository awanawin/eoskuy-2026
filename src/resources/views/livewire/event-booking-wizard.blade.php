<div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-md border border-gray-100 mt-2">

    @if($bookingType === 'standard')
        <form wire:submit.prevent="storeBooking" class="space-y-6">
            <h3 class="text-2xl font-black text-gray-900 border-l-4 border-blue-600 pl-2">Detail Pemesanan Paket</h3>

            <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                <span class="text-xs font-bold text-blue-800 uppercase block">Paket Pilihan Lu:</span>
                <strong class="text-gray-900 text-lg">{{ App\Models\Package::find($selectedPackageId)?->name }}</strong>
                <span class="block text-sm font-bold text-blue-700 mt-1">Harga Fix: IDR {{ number_format($totalPrice, 0, ',', '.') }}</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Nama Acara</label>
                    <input type="text" wire:model="event_name" class="mt-1 block w-full rounded-md border border-gray-300 p-2 focus:ring-1 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Nomor Telepon (Notifikasi WA)</label>
                    <input type="text" wire:model="customer_phone" class="mt-1 block w-full rounded-md border border-gray-300 p-2 focus:ring-1 focus:ring-blue-500" placeholder="Contoh: 08123456789" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Jenis Acara</label>
                    <select wire:model="event_type" class="mt-1 block w-full rounded-md border border-gray-300 p-2 bg-white focus:ring-1 focus:ring-blue-500">
                        <option value="Pernikahan">Pernikahan</option>
                        <option value="Ulang Tahun">Ulang Tahun</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Tanggal Pelaksanaan</label>
                    <input type="date" wire:model="event_date" class="mt-1 block w-full rounded-md border border-gray-300 p-2 focus:ring-1 focus:ring-blue-500" required>
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-3 px-4 rounded-xl font-bold hover:bg-blue-700 transition shadow-sm cursor-pointer">
                Lanjut ke Pembayaran Paket →
            </button>
        </form>
    @else
        <form wire:submit.prevent="storeBooking" class="space-y-6">
            <h3 class="text-2xl font-black text-gray-900 border-l-4 border-emerald-600 pl-2">Kalkulator Kustom Paket Acara</h3>

            <div class="bg-gray-50 p-5 rounded-xl border space-y-4 border-gray-200">
                <h4 class="font-bold text-sm text-gray-800 border-b border-gray-200 pb-1">1. Informasi Rencana & Kontak</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-600">Nama Acara / Keperluan</label>
                        <input type="text" wire:model="event_name" class="mt-1 block w-full rounded-md border border-gray-300 p-2 bg-white focus:ring-1 focus:ring-emerald-500" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600">Nomor Telepon Kirim Notifikasi</label>
                        <input type="text" wire:model="customer_phone" class="mt-1 block w-full rounded-md border border-gray-300 p-2 bg-white focus:ring-1 focus:ring-emerald-500" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600">Jenis Acara</label>
                        <select wire:model="event_type" class="mt-1 block w-full rounded-md border border-gray-300 p-2 bg-white focus:ring-1 focus:ring-emerald-500">
                            <option value="Pernikahan">Pernikahan</option>
                            <option value="Ulang Tahun">Ulang Tahun</option>
                            <option value="Seminar">Seminar</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600">Tanggal Pelaksanaan</label>
                        <input type="date" wire:model="event_date" class="mt-1 block w-full rounded-md border border-gray-300 p-2 bg-white focus:ring-1 focus:ring-emerald-500" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600">Jumlah Undangan Acara (Orang)</label>
                        <input type="text" wire:model.live.debounce.250ms="total_guests" class="mt-1 block w-full rounded-md border border-gray-300 p-2 bg-white focus:ring-1 focus:ring-emerald-500" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-amber-700">Kebutuhan Porsi Katering (Pax)</label>
                        <input type="text" wire:model.live.debounce.250ms="catering_quantity" class="mt-1 block w-full rounded-md border border-amber-300 bg-amber-50/30 p-2 focus:ring-1 focus:ring-amber-500 font-bold" placeholder="Masukkan jumlah porsi katering">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600">Batas Anggaran Maksimal Lu (Budget)</label>
                    <input type="number" wire:model="budget" class="mt-1 block w-full rounded-md border border-gray-300 p-2 bg-white focus:ring-1 focus:ring-emerald-500" required>
                </div>
            </div>

            <div class="space-y-6">
                <h4 class="font-bold text-sm text-gray-800 border-b border-gray-200 pb-1">2. Pilih Komponen Layanan Tambahan</h4>

                @foreach($groupedServices as $categoryName => $services)
                    <div class="bg-white border border-gray-200 p-5 rounded-xl space-y-3 shadow-2xs">
                        <h5 class="font-black text-sm text-blue-600 uppercase tracking-wide">
                            ✨ Kategori: {{ $categoryName }}
                        </h5>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($services as $service)
                                @php
                                    $isCatering = str_contains(strtolower($service->name), 'katering') ||
                                                  str_contains(strtolower($service->category), 'katering') ||
                                                  str_contains(strtolower($service->name), 'makanan');
                                    $currentQty = is_numeric($catering_quantity) ? (int)$catering_quantity : 0;
                                @endphp
                                <label class="flex items-center justify-between p-3 border border-gray-100 rounded-lg cursor-pointer bg-gray-50/50 hover:bg-gray-50 transition select-none">
                                    <div class="flex items-center">
                                        <input type="checkbox" wire:model.live="selectedServices.{{ $service->id }}" class="rounded border-gray-300 text-emerald-600 w-4 h-4 mr-3 focus:ring-emerald-500 cursor-pointer">
                                        <div>
                                            <span class="block font-bold text-gray-900 text-xs">{{ $service->name }}</span>
                                            @if($isCatering)
                                                <span class="text-[10px] text-amber-600 font-bold bg-amber-50 px-1.5 py-0.5 rounded-full inline-block mt-0.5">
                                                    Biaya: IDR {{ number_format($service->base_price, 0, ',', '.') }} x {{ $currentQty }} Porsi
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <span class="text-xs font-extrabold text-gray-700">
                                        IDR {{ number_format($isCatering ? ($currentQty * $service->base_price) : $service->base_price, 0, ',', '.') }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-emerald-50 border border-emerald-200 p-5 rounded-xl flex flex-col sm:flex-row justify-between items-center shadow-xs gap-4 mt-8">
                <div class="text-center sm:text-left">
                    <span class="text-xs font-bold text-emerald-800 uppercase block">Total Rancangan Kustom (Live):</span>
                    <span class="text-3xl font-black text-emerald-700 tracking-tight">IDR {{ number_format($totalPrice, 0, ',', '.') }}</span>
                </div>
                <button type="submit" class="w-full sm:w-auto bg-emerald-600 text-white font-black text-base px-8 py-3.5 rounded-xl hover:bg-emerald-700 transition shadow-md cursor-pointer">
                    Kunci Pesanan & Bayar Sekarang 🚀
                </button>
            </div>
        </form>
    @endif
</div>