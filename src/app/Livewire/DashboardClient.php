<?php

namespace App\Livewire;

use App\Models\Package;
use App\Models\Gallery; // <- IMPORT SAKTI: Hubungkan model Gallery database lu ke sini
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

class DashboardClient extends Component
{
    public function mount()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
    }

    #[Layout('welcome')]
    public function render()
    {
        return view('livewire.dashboard-client', [
            'packages' => Package::all(), // Data master paket standar (tetap aman & sedia dipakai)
            'galleries' => Gallery::latest()->get() // Data master foto galeri portofolio terbaru dari Filament Admin
        ]);
    }
}