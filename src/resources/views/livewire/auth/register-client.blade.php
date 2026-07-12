<div class="max-w-md mx-auto mt-6 p-8 bg-white rounded-xl shadow-md border border-gray-100">
    <h2 class="text-2xl font-black mb-2 text-center text-gray-900">Daftar Akun Klien</h2>
    <p class="text-sm text-gray-500 text-center mb-6">Mulai rencanakan acara impian lu bersama EOSKUY</p>
    
    <form wire:submit.prevent="register" class="space-y-4">
        <div>
            <label class="block text-sm font-semibold text-gray-700">Nama Lengkap</label>
            <input type="text" wire:model="name" class="mt-1 block w-full rounded-md border border-gray-300 p-2 shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500" placeholder="Masukkan nama lu" required>
            @error('name') <span class="text-red-500 text-xs font-medium block mt-1">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700">Email</label>
            <input type="email" wire:model="email" class="mt-1 block w-full rounded-md border border-gray-300 p-2 shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500" placeholder="nama@email.com" required>
            @error('email') <span class="text-red-500 text-xs font-medium block mt-1">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700">Kata Sandi</label>
            <input type="password" wire:model="password" class="mt-1 block w-full rounded-md border border-gray-300 p-2 shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500" placeholder="••••••••" required>
            @error('password') <span class="text-red-500 text-xs font-medium block mt-1">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700">Konfirmasi Kata Sandi</label>
            <input type="password" wire:model="password_confirmation" class="mt-1 block w-full rounded-md border border-gray-300 p-2 shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500" placeholder="••••••••" required>
        </div>
        
        <button type="submit" class="w-full mt-2 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-md shadow transition duration-200">
            Daftar Sekarang 🚀
        </button>
    </form>
    
    <div class="mt-4 text-center text-xs text-gray-500">
        Sudah punya akun? <a href="/login" class="text-blue-600 font-bold hover:underline">Masuk disini</a>
    </div>
</div>