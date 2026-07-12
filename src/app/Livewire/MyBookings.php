<?php

namespace App\Livewire;

use App\Models\Booking;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

class MyBookings extends Component
{
    use WithFileUploads;

    // State untuk upload bukti transfer
    public $payment_proof;
    public ?int $selectedBookingId = null;

    public function mount()
    {
        // Proteksi: Wajib login
        if (!Auth::check()) {
            return redirect()->route('login');
        }
    }

    /**
     * Aksi Mengunggah Bukti Pembayaran Manual
     */
    public function uploadProof($bookingId)
    {
        $this->validate([
            'payment_proof' => 'required|image|max:2048', // Batasan maks 2MB
        ]);

        $booking = Booking::where('id', $bookingId)
            ->where('customer_name', Auth::user()->name) // Pastikan hanya bisa edit pesanan miliknya sendiri
            ->firstOrFail();

        // Simpan file ke direktori public/payments
        $path = $this->payment_proof->store('payments', 'public');

        // Update path bukti pembayaran & ubah state ke Menunggu Verifikasi sesuai PRD
        $booking->update([
            'payment_proof' => $path,
            'status' => 'Menunggu Verifikasi',
        ]);

        session()->flash('success', 'Bukti pembayaran berhasil diunggah! Menunggu verifikasi admin.');

        // Reset state input file
        $this->reset(['payment_proof', 'selectedBookingId']);
    }

    /**
     * Klien Mengunduh Invoice PDF Mandiri via Front-End
     */
    public function downloadInvoice($bookingId)
    {
        $booking = Booking::where('id', $bookingId)
            ->where('customer_name', Auth::user()->name)
            ->firstOrFail();

        // Pastikan invoice hanya bisa diunduh kalau admin Filament udah approve statusnya
        if (!in_array($booking->status, ['Diproses', 'Selesai'])) {
            session()->flash('error', 'Invoice belum diterbitkan. Silakan selesaikan pembayaran.');
            return;
        }

        // FIX SAKTI: Menyuntikkan array data yang bersih dari $record typo dan melengkapi variabel 'printed_at'
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('invoice.pdf', [
            'booking' => $booking,
            'printed_at' => \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d M Y | H:i') . ' WIB'
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Invoice-' . $booking->id . '.pdf');
    }

    #[Layout('welcome')]
    public function render()
    {
        // Tarik semua data booking milik user yang sedang login dari MariaDB
        $bookings = Booking::where('customer_name', Auth::user()->name)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.my-bookings', [
            'bookings' => $bookings
        ]);
    }
}
