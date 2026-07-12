<?php

namespace App\Livewire;

use App\Models\Booking;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

class CheckoutPayment extends Component
{
    use WithFileUploads;

    public int $bookingId;
    public $payment_proof;

    public function mount($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $this->bookingId = $id;
    }

    /**
     * Aksi Mengunggah Bukti Gambar Transfer Mandiri dari Halaman Checkout Pembayaran
     */
    public function uploadProof()
    {
        $this->validate([
            'payment_proof' => 'required|image|max:2048', // Batas file maksimal 2MB gambar
        ]);

        $booking = Booking::where('id', $this->bookingId)
            ->where('customer_name', Auth::user()->name)
            ->firstOrFail();

        // Taruh gambar bukti ke direktori public/payments docker
        $path = $this->payment_proof->store('payments', 'public');

        // Update state data transaksi sesuai alur PRD
        $booking->update([
            'payment_proof' => $path,
            'status' => 'Menunggu Verifikasi',
        ]);

        session()->flash('success', 'Bukti pembayaran berhasil terkirim! Sistem kami sedang memvalidasi data Anda.');
        return redirect()->to('/my-bookings');
    }

    #[Layout('welcome')]
    public function render()
    {
        $booking = Booking::where('id', $this->bookingId)
            ->where('customer_name', Auth::user()->name)
            ->firstOrFail();

        return view('livewire.checkout-payment', [
            'booking' => $booking
        ]);
    }
}
