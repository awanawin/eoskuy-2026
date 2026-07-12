<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-md border border-gray-100 mt-2 space-y-6">
    <div class="text-center border-b pb-4 border-gray-100">
        <h3 class="text-2xl font-black text-gray-900">Rincian Pembayaran Transaksi</h3>

        <p class="text-xs text-gray-400 mt-1">
            Kode Order: <strong class="text-blue-600">#{{ $booking->id }}</strong> |
            Waktu Keluar Invoice: <strong class="text-gray-700">{{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d F Y | H:i:s') }} WIB</strong>
        </p>
    </div>

    <div class="bg-gray-50 p-5 rounded-xl border border-gray-200 space-y-3">
        <div class="flex justify-between items-center border-b pb-2 border-gray-200 text-xs">
            <div>
                <span class="text-[10px] font-bold text-gray-400 uppercase block">Nama Acara:</span>
                <strong class="text-gray-900 text-sm">{{ $booking->event_name }}</strong>
            </div>
            <div class="text-right">
                <span class="text-[10px] font-bold text-gray-400 uppercase block">Metode:</span>
                <span class="px-2 py-0.5 font-bold text-white text-[10px] rounded bg-{{ ($booking->package_id && $booking->package?->name !== 'Custom') ? 'blue' : 'emerald' }}-600">
                    {{ ($booking->package_id && $booking->package?->name !== 'Custom') ? 'Paket Bundling' : 'Kustom Murni' }}
                </span>
            </div>
        </div>

        @if($booking->package_id && $booking->package && $booking->package?->name !== 'Custom')
            <div class="text-xs flex justify-between bg-blue-50 p-2 rounded border border-blue-100">
                <span class="text-blue-800 font-bold">Paket Terpilih:</span>
                <span class="text-gray-900 font-extrabold">{{ $booking->package->name }}</span>
            </div>
        @else
            <div class="text-xs space-y-1">
                <span class="text-emerald-800 font-bold block mb-1">Rincian Komponen Layanan Lu:</span>
                @forelse($booking->services as $service)
                    <div class="flex justify-between text-gray-600 pl-1 py-0.5 border-b border-gray-100 last:border-0">
                        <span>• {{ $service->name }}</span>
                        <span class="font-mono font-bold text-gray-900">IDR {{ number_format($service->pivot->price, 0, ',', '.') }}</span>
                    </div>
                @empty
                    <span class="text-gray-400 italic text-[11px]">Tidak ada komponen tambahan.</span>
                @endforelse
            </div>
        @endif

        <div class="flex justify-between items-center pt-2 border-t border-gray-200">
            <span class="text-xs font-bold text-gray-700">Total Yang Harus Dibayar:</span>
            <span class="text-2xl font-black text-blue-600">IDR {{ number_format($booking->total_price, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="bg-blue-50/30 border border-blue-200 p-4 rounded-xl text-xs space-y-2">
        <h4 class="font-bold text-blue-900">🏦 Rekening Tujuan Transfer BCA Manual:</h4>
        <p class="font-mono bg-white p-2.5 rounded border text-gray-800 tracking-wide">
            No. Rek: <strong>8823-1192-0012</strong><br>
            A.N: <strong>PT EOSKUY KARYA CIPTA</strong>
        </p>
    </div>

    <form wire:submit.prevent="uploadProof" class="space-y-4 pt-2 border-t">
        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">Upload File Foto Bukti Transfer:</label>
            <input type="file" wire:model="payment_proof" class="text-xs w-full border p-2 rounded-lg bg-gray-50" required>
            @error('payment_proof') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-xl text-xs font-black hover:bg-blue-700 transition cursor-pointer">
            Kirim Bukti Pembayaran 📤
        </button>
    </form>
</div>
