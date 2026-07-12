<div class="min-h-screen bg-gray-50">
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0 flex items-center">
                    <span class="text-2xl font-black text-indigo-600 tracking-tight flex items-center gap-1">
                        ✨ EOSKuy!
                    </span>
                </div>
                
                <div class="flex items-center space-x-6">
                    <a href="#" class="text-sm font-bold text-gray-700 hover:text-indigo-600 transition">Beranda</a>
                    <a href="#paket-section" class="text-sm font-bold text-gray-500 hover:text-indigo-600 transition">Paket Bundling</a>
                    <a href="#galeri-section" class="text-sm font-bold text-gray-500 hover:text-indigo-600 transition">Galeri Event</a>
                    <a href="/my-bookings" class="text-sm font-bold text-gray-500 hover:text-indigo-600 transition">Pesanan Saya</a>
                    
                    @if(auth()->check())
                        <form action="/logout" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-sm font-bold text-red-500 hover:text-red-700 transition cursor-pointer">Keluar</button>
                        </form>
                    @else
                        <a href="/login" class="text-sm font-bold text-gray-500 hover:text-indigo-600 transition">Login</a>
                    @endif

                    <a href="/booking-wizard?type=custom" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-xs font-black shadow-md transition transform hover:-translate-y-0.5">
                        Rancang Kustom Paket 🛠️
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="bg-white py-16 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <h1 class="text-4xl sm:text-5xl font-black text-gray-950 tracking-tight leading-none">
                Wujudkan Event Impian Lu Tanpa Ribet
            </h1>
            <p class="text-base text-gray-500 max-w-2xl mx-auto">
                Pilih paket bundling siap pakai yang ekonomis, atau rancang sendiri kebutuhan katering, dekorasi, dan entertainment lu secara transparan lewat kalkulator kustom murni kami.
            </p>
            <div class="pt-2 flex justify-center gap-4">
                <a href="#paket-section" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black px-6 py-3 rounded-xl transition shadow-sm">
                    Lihat Pilihan Paket 📦
                </a>
                <a href="/booking-wizard?type=custom" class="bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-black px-6 py-3 rounded-xl transition">
                    Mulai Dari Nol (Kustom)
                </a>
            </div>
        </div>
    </div>

    <div id="paket-section" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 scroll-mt-16">
        <div class="text-center mb-10">
            <h3 class="text-3xl font-black text-gray-900 tracking-tight">Pilihan Paket Bundling Ekonomis</h3>
            <p class="text-sm text-gray-400 mt-1">Jumlah tamu undangan dan benefit sudah include fix di dalam deskripsi paket</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($packages as $package)
                @if(str_contains(strtolower($package->name), 'custom')) @continue @endif

                <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-2xs flex flex-col justify-between hover:border-indigo-300 transition duration-300">
                    <div class="space-y-4">
                        <span class="text-[10px] font-black uppercase bg-indigo-50 text-indigo-600 px-2.5 py-1 rounded-md tracking-wider inline-block">Best Deal Bundle</span>
                        <h4 class="text-xl font-black text-gray-900">{{ $package->name }}</h4>
                        <p class="text-2xl font-black text-indigo-600 font-mono">
                            IDR {{ number_format($package->price, 0, ',', '.') }}
                        </p>
                        <div class="text-xs text-gray-500 space-y-1 pt-2 border-t whitespace-pre-line leading-relaxed">
                            {{ $package->description }}
                        </div>
                    </div>
                    
                    <a href="/booking-wizard?type=standard&package_id={{ $package->id }}" class="mt-6 w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs py-3 rounded-xl shadow-sm transition block">
                        Ambil Paket Ini 🎯
                    </a>
                </div>
            @empty
                <div class="col-span-full text-center py-8 text-gray-400 text-xs italic">
                    Belum ada master paket bundling standar di Filament Admin.
                </div>
            @endforelse
        </div>
    </div>

    <div id="galeri-section" class="bg-white border-t border-b border-gray-100 py-16 scroll-mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h3 class="text-3xl font-black text-gray-900 tracking-tight">Galeri Dokumentasi Sukses Event</h3>
                <p class="text-sm text-gray-400 mt-1">Kumpulan dokumentasi asli acara yang diorganisir oleh tim profesional EOSKuy!</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @forelse($galleries as $gallery)
                    <div class="bg-gray-50 rounded-2xl overflow-hidden shadow-2xs border border-gray-100 hover:shadow-sm transition group">
                        <div class="overflow-hidden bg-gray-200 relative aspect-4/3">
                            <img src="{{ asset('storage/' . $gallery->image_path) }}" 
                                 alt="{{ $gallery->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-102 transition duration-300">
                        </div>
                        <div class="p-4 bg-white">
                            <h4 class="font-black text-sm text-gray-800 tracking-tight">{{ $gallery->title }}</h4>
                            <span class="text-[10px] text-gray-400 font-medium block mt-1">
                                Success organized • {{ $gallery->created_at->format('d M Y') }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 border border-dashed rounded-2xl bg-gray-50/50 border-gray-200">
                        <span class="text-3xl block">📸</span>
                        <p class="text-xs text-gray-400 font-bold mt-2">Belum ada portofolio gambar. Masukkan data lewat menu 'Galeri Dokumentasi' di Filament Admin, Bro!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>