<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Service;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

class EventBookingWizard extends Component
{
    public string $bookingType = 'custom';
    public ?int $selectedPackageId = null;

    // Form data detail acara
    public string $event_name = '';
    public string $event_type = 'Pernikahan';
    public string $event_date = '';
    public string $customer_phone = ''; // Input Nomor Telepon buat Notif

    // Form Input Utama
    public $total_guests = 100;
    public $catering_quantity = 0; // Form Mandiri Jumlah Katering
    public float $budget = 0;

    // State kustomisasi layanan tambahan (ID => true/false)
    public array $selectedServices = [];
    public float $totalPrice = 0;

    public function mount()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $this->bookingType = request()->query('type', 'custom');
        $this->selectedPackageId = request()->query('package_id');

        if ($this->bookingType === 'standard' && $this->selectedPackageId) {
            $package = Package::find($this->selectedPackageId);
            if ($package) {
                $this->totalPrice = $package->price;
                $this->budget = $package->price;
            } else {
                return redirect()->to('/');
            }
        } else {
            $this->bookingType = 'custom';
            $this->selectedPackageId = null;
            $this->calculateTotalPrice();
        }
    }

    /**
     * FIX LIFECYCLE HOOK LIVEWIRE V3: Memastikan dot-notation array (selectedServices.X) memicu hitung ulang secara real-time!
     */
    public function updated($propertyName)
    {
        if (
            in_array($propertyName, ['total_guests', 'catering_quantity']) ||
            str_starts_with($propertyName, 'selectedServices')
        ) {
            $this->calculateTotalPrice();
        }
    }

    /**
     * Core Perhitungan Biaya Dinamis Tembus Semua Komponen Eceran (Seeder & Manual)
     */
    public function calculateTotalPrice()
    {
        $total = 0;

        // 1. JALUR PAKET STANDAR
        if ($this->bookingType === 'standard' && $this->selectedPackageId) {
            $package = Package::find($this->selectedPackageId);
            if ($package) {
                $total += $package->price;
            }
            $this->totalPrice = $total;
            return;
        }

        // 2. JALUR KUSTOM MURNI (Membaca semua jenis aspek servis secara adil)
        $cateringCount = is_numeric($this->catering_quantity) ? (int)$this->catering_quantity : 0;

        if (!empty($this->selectedServices)) {
            $flattenedServices = [];
            foreach ($this->selectedServices as $key => $value) {
                if ($value === true || $value === 1 || $value === "true") {
                    $flattenedServices[] = $key;
                }
            }

            // Memastikan hanya ID bernilai numerik/angka murni yang lolos ke database
            $activeIds = array_unique(array_filter($flattenedServices, 'is_numeric'));

            if (!empty($activeIds)) {
                $services = Service::whereIn('id', $activeIds)->get();
                foreach ($services as $service) {

                    // Normalisasi lowercase string penjamin kecocokan seeder dummy
                    $serviceName = strtolower($service->name);
                    $serviceCategory = strtolower($service->category);

                    // A. KATEGORI KATERING: Dikali kuantiti porsi katering mandiri
                    if (
                        str_contains($serviceName, 'katering') ||
                        str_contains($serviceCategory, 'katering') ||
                        str_contains($serviceName, 'makanan')
                    ) {
                        $total += ($cateringCount * $service->base_price);
                    }
                    // B. KATEGORI NON-KATERING (Dekorasi, Dokumentasi, Musik, WO, dll): Ditambah FLAT murni masuk hitungan live!
                    else {
                        $total += $service->base_price;
                    }
                }
            }
        }

        $this->totalPrice = $total;
    }

    /**
     * Simpan Transaksi Ke Database
     */
    public function storeBooking()
    {
        $this->validate([
            'event_name' => 'required|string|max:255',
            'event_date' => 'required|date|after:today',
            'customer_phone' => 'required|string|min:10|max:15',
            'budget' => 'required|numeric|min:0',
        ]);

        $finalGuests = is_numeric($this->total_guests) ? (int)$this->total_guests : 0;
        $cateringCount = is_numeric($this->catering_quantity) ? (int)$this->catering_quantity : 0;

        if ($this->bookingType === 'standard') {
            $packageId = $this->selectedPackageId;
        } else {
            // Cari paket bernama 'Custom' agar database MariaDB tidak menolak constraint NOT NULL lu
            $customPackage = Package::where('name', 'LIKE', '%Custom%')->first();
            $packageId = $customPackage ? $customPackage->id : Package::first()?->id;
        }

        // Simpan data booking utama
        $booking = Booking::create([
            'booking_code' => 'BKG-' . strtoupper(uniqid()),
            'customer_name' => Auth::user()->name,
            'phone' => $this->customer_phone,
            'event_name' => $this->event_name,
            'event_type' => $this->event_type,
            'event_date' => $this->event_date,
            'total_guests' => $finalGuests,
            'catering_quantity' => $cateringCount,
            'budget' => $this->budget,
            'package_id' => $packageId,
            'total_price' => $this->totalPrice,
            'status' => 'Menunggu Pembayaran', // Sinkronisasi state awal PRD
        ]);

        // Simpan ke tabel pivot layanan kustom
        if ($this->bookingType === 'custom' && !empty($this->selectedServices)) {
            $flattenedServices = [];
            foreach ($this->selectedServices as $key => $value) {
                if ($value === true || $value === 1 || $value === "true") {
                    $flattenedServices[] = $key;
                }
            }

            $activeServiceIds = array_unique(array_filter($flattenedServices, 'is_numeric'));

            if (!empty($activeServiceIds)) {
                $services = Service::whereIn('id', $activeServiceIds)->get();
                foreach ($services as $service) {

                    $serviceName = strtolower($service->name);
                    $serviceCategory = strtolower($service->category);

                    if (
                        str_contains($serviceName, 'katering') ||
                        str_contains($serviceCategory, 'katering') ||
                        str_contains($serviceName, 'makanan')
                    ) {
                        $booking->services()->attach($service->id, ['price' => ($cateringCount * $service->base_price)]);
                    } else {
                        $booking->services()->attach($service->id, ['price' => $service->base_price]);
                    }
                }
            }
        }

        // ---- FIX KIRIM WA SATU PINTU: Kirim nomor mentah ke service, biarkan WhatsappService yang mensterilkan ----
        $phone = $this->customer_phone;

        $message = "Halo " . Auth::user()->name . ",\n\n" .
                   "Pesanan untuk acara *\"" . $this->event_name . "\"* telah berhasil dikunci!\n" .
                   "Total Tagihan: *IDR " . number_format($this->totalPrice, 0, ',', '.') . "*\n\n" .
                   "Silakan lakukan transfer bank dan unggah foto bukti bayar lu di link checkout berikut:\n" .
                   url('/checkout/' . $booking->id) . "\n\n" .
                   "Terima kasih,\n*Team EOSKuy!*";

        if (class_exists(\App\Services\WhatsappService::class)) {
            $waService = new \App\Services\WhatsappService();
            $waService->sendMessage($phone, $message);
        }
        // -------------------------------------------------------------

        return redirect()->to('/checkout/' . $booking->id);
    }

    #[Layout('welcome')]
    public function render()
    {
        $groupedServices = Service::all()->groupBy('category');

        return view('livewire.event-booking-wizard', [
            'groupedServices' => $groupedServices
        ]);
    }
}
