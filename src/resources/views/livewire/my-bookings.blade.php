<div class="max-w-5xl mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-100 mt-2">
    <h3 class="text-2xl font-black text-gray-900 mb-6 border-b pb-3 border-gray-100">Riwayat Pemesanan Acara Lu</h3>

    @if(session()->has('success'))
        <div class="bg-green-50 text-green-800 p-4 rounded-md mb-4 text-sm font-semibold border border-green-200">{{ session('success') }}</div>
    @endif
    @if(session()->has('error'))
        <div class="bg-red-50 text-red-800 p-4 rounded-md mb-4 text-sm font-semibold border border-red-200">{{ session('error') }}</div>
    @endif

    @if($bookings->isEmpty())
        <div class="text-center py-12 text-gray-500 font-medium">
            Lu belum pernah buat pesanan acara apapun. <a href="/" class="text-blue-600 hover:underline font-bold">Mulai Buat Pesanan Pertama Lu</a>
        </div>
    @else
        <div class="overflow-x-auto rounded-lg border border-gray-100 shadow-xs">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-700 font-bold border-b border-gray-100 text-xs uppercase tracking-wider">
                        <th class="p-4">Rincian Acara</th>
                        <th class="p-4">Tanggal Pelaksanaan</th>
                        <th class="p-4">Total Biaya</th>
                        <th class="p-4">Status Pemesanan</th>
                        <th class="p-4 text-center">Aksi Administrasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm text-gray-600 bg-white">
                    @foreach($bookings as $booking)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="p-4">
                                <span class="block font-black text-gray-900 text-base">#{{ $booking->id }} - {{ $booking->event_name }}</span>
                                <span class="text-xs text-gray-400 font-bold bg-gray-100 px-2 py-0.5 rounded-full mt-1 inline-block">{{ $booking->event_type }} ({{ $booking->total_guests }} Pax)</span>
                            </td>
                            <td class="p-4 align-middle font-medium text-gray-700">{{ \Carbon\Carbon::parse($booking->event_date)->format('d M Y') }}</td>
                            <td class="p-4 align-middle font-black text-blue-600 text-base">IDR {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td class="p-4 align-middle">
                                <span class="px-3 py-1 text-xs font-black rounded-full uppercase tracking-wide
                                    @if($booking->status === 'Menunggu Pembayaran') bg-yellow-50 text-yellow-700 border border-yellow-200
                                    @elseif($booking->status === 'Menunggu Verifikasi') bg-blue-50 text-blue-700 border border-blue-200
                                    @elseif($booking->status === 'Diproses') bg-indigo-50 text-indigo-700 border border-indigo-200
                                    @elseif($booking->status === 'Selesai') bg-green-50 text-green-700 border border-green-200
                                    @else bg-red-50 text-red-700 border border-red-200 @endif">
                                    {{ $booking->status }}
                                </span>
                            </td>
                            <td class="p-4 text-center align-middle">
                                @if($booking->status === 'Menunggu Pembayaran')
                                    <form wire:submit.prevent="uploadProof({{ $booking->id }})" class="flex flex-col items-center space-y-2 bg-gray-50 p-3 rounded-lg border border-gray-200 max-w-xs mx-auto shadow-2xs">
                                        <span class="text-xs font-bold text-gray-500">Unggah Gambar Bukti Transfer:</span>
                                        <input type="file" wire:model="payment_proof" class="text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer" required>
                                        @error('payment_proof') <span class="text-red-500 text-xs font-medium block">{{ $message }}</span> @enderror
                                        <button type="submit" class="w-full text-xs bg-blue-600 text-white py-1.5 px-3 rounded-md font-black hover:bg-blue-700 transition shadow-xs">
                                            Kirim Bukti Pembayaran 📤
                                        </button>
                                    </form>
                                @endif

                                @if($booking->status === 'Menunggu Verifikasi')
                                    <span class="text-xs text-gray-400 block font-semibold italic bg-gray-50 py-2 rounded border border-dashed">⏳ Menunggu persetujuan admin...</span>
                                @endif

                                @if(in_array($booking->status, ['Diproses', 'Selesai']))
                                    <button type="button" wire:click="downloadInvoice({{ $booking->id }})" class="bg-emerald-600 text-white py-2 px-4 rounded-md text-xs font-extrabold hover:bg-emerald-700 transition inline-flex items-center shadow shadow-emerald-200">
                                        📥 Unduh Faktur PDF (Resmi)
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>