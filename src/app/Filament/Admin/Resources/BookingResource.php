<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\BookingResource\Pages;
use App\Models\Booking;
use App\Models\Package;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Transaksi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Acara')
                    ->schema([
                        Forms\Components\TextInput::make('customer_name')->required(),
                        Forms\Components\TextInput::make('phone')
                            ->tel()
                            ->required()
                            ->placeholder('08xxxxxxxxxx'),
                        Forms\Components\TextInput::make('event_name')->required(),
                        Forms\Components\Select::make('event_type')
                            ->options([
                                'Pernikahan' => 'Pernikahan',
                                'Ulang Tahun' => 'Ulang Tahun',
                                'Seminar' => 'Seminar',
                                'Konser' => 'Konser',
                                'Acara Perusahaan' => 'Acara Perusahaan',
                                'Lainnya' => 'Lainnya',
                            ])->required(),
                        Forms\Components\DatePicker::make('event_date')->required(),
                        Forms\Components\TextInput::make('total_guests')->numeric()->required(),

                        // FIX DINAMIS: Menggunakan debounce agar input angka porsi katering tidak mematahkan hidrasi state JS
                        Forms\Components\TextInput::make('catering_quantity')
                            ->label('Porsi Katering (Pax)')
                            ->numeric()
                            ->default(0)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set) {
                                self::updateTotalPrice($get, $set);
                            }),

                        Forms\Components\TextInput::make('budget')
                            ->numeric()
                            ->prefix('IDR')
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Kustomisasi Paket & Layanan')
                    ->schema([
                        Forms\Components\Select::make('package_id')
                            ->relationship('package', 'name')
                            ->live()
                            ->required()
                            ->afterStateUpdated(function (Get $get, Set $set) {
                                self::updateTotalPrice($get, $set);
                            }),

                        // REPEATER UTAMA: Di-set live terpusat agar mendeteksi tambah/hapus baris secara instan
                        Forms\Components\Repeater::make('booking_items')
                            ->relationship('services')
                            ->schema([
                                Forms\Components\Select::make('service_id')
                                    ->label('Layanan Tambahan')
                                    ->options(Service::all()->pluck('name', 'id'))
                                    ->live()
                                    ->required()
                                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                        $service = Service::find($state);
                                        $cateringCount = is_numeric($get('../../catering_quantity')) ? (int)$get('../../catering_quantity') : 0;

                                        if ($service) {
                                            $serviceName = strtolower($service->name);
                                            $serviceCategory = strtolower($service->category);

                                            // Tembak harga real-time ke field harga di dalam baris tersebut
                                            if (
                                                str_contains($serviceName, 'katering') ||
                                                str_contains($serviceCategory, 'katering') ||
                                                str_contains($serviceName, 'makanan')
                                            ) {
                                                $set('price', $cateringCount * $service->base_price);
                                            } else {
                                                $set('price', $service->base_price);
                                            }
                                        } else {
                                            $set('price', 0);
                                        }

                                        // Memicu sinkronisasi total akhir dari level scope repeater row
                                        self::updateTotalPrice($get, $set);
                                    }),
                                Forms\Components\TextInput::make('price')
                                    ->label('Harga')
                                    ->numeric()
                                    ->readOnly()
                                    ->prefix('IDR'),
                            ])
                            ->live()
                            ->afterStateUpdated(function (Get $get, Set $set) {
                                self::updateTotalPrice($get, $set);
                            })
                            ->columns(2),
                    ]),

                Forms\Components\Section::make('Total & Status Pembayaran')
                    ->schema([
                        Forms\Components\TextInput::make('total_price')
                            ->label('Estimasi Total Biaya')
                            ->numeric()
                            ->readOnly()
                            ->prefix('IDR')
                            ->extraInputAttributes(['class' => 'font-bold text-lg text-success-600']),

                        Forms\Components\Select::make('status')
                            ->options([
                                'Menunggu Pembayaran' => 'Menunggu Pembayaran',
                                'Menunggu Verifikasi' => 'Menunggu Verifikasi',
                                'Diproses' => 'Diproses',
                                'Selesai' => 'Selesai',
                                'Dibatalkan' => 'Dibatalkan',
                            ])->required(),

                        Forms\Components\FileUpload::make('payment_proof')
                            ->label('Bukti Pembayaran')
                            ->image()
                            ->directory('payments'),
                    ])->columns(3),
            ]);
    }

    /**
     * CORE LOGIC KALKULATOR LIVE SAKTI: Menghitung Akurat Seluruh Aspek Layanan Kebal Bug Type Mismatch
     */
    public static function updateTotalPrice(Get $get, Set $set): void
    {
        $total = 0;

        // 1. Hitung harga dari paket dasar utama (Silver/Gold/Platinum)
        $packageId = $get('package_id');
        if ($packageId) {
            $package = Package::find($packageId);
            if ($package) {
                $total += $package->price;
            }
        }

        // 2. Ambil kuantiti porsi katering dari form informasi acara
        $cateringCount = is_numeric($get('catering_quantity')) ? (int)$get('catering_quantity') : 0;

        // 3. Ambil data baris eceran kustom dari state form secara real-time
        $items = $get('booking_items') ?? [];

        if (!empty($items)) {
            // FIX ARSITEKTUR: Ekstrak ID secara aman baik format Object Collection maupun Array Mentah (Kebal Seeder/Edit mode)
            $serviceIds = [];
            foreach ($items as $item) {
                $id = is_object($item) ? ($item->service_id ?? null) : ($item['service_id'] ?? null);
                if ($id && is_numeric($id)) {
                    $serviceIds[] = (int)$id;
                }
            }

            if (!empty($serviceIds)) {
                // Ambil data master services sekali tembak ke database MariaDB
                $services = Service::whereIn('id', $serviceIds)->get()->keyBy('id');

                foreach ($items as $item) {
                    $currentId = is_object($item) ? ($item->service_id ?? null) : ($item['service_id'] ?? null);

                    if (empty($currentId) || !isset($services[$currentId])) {
                        continue;
                    }

                    $service = $services[$currentId];
                    $serviceName = strtolower($service->name);
                    $serviceCategory = strtolower($service->category);

                    // A. JALUR LAYANAN KATERING: Dikalikan kuantiti porsi katering mandiri
                    if (
                        str_contains($serviceName, 'katering') ||
                        str_contains($serviceCategory, 'katering') ||
                        str_contains($serviceName, 'makanan')
                    ) {
                        $total += ($cateringCount * $service->base_price);
                    }
                    // B. JALUR SELURUH LAYANAN NON-KATERING (Dekorasi, Live Musik, Dokumentasi, MC, dll): Ditambah FLAT
                    else {
                        $total += $service->base_price;
                    }
                }
            }
        }

        // 4. Set harga numerik murni final ke UI Estimasi Total Biaya tanpa takut object crash
        $set('total_price', $total);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('customer_name')->searchable(),
                Tables\Columns\TextColumn::make('phone')->label('No. Telp / WA')->copyable(),
                Tables\Columns\TextColumn::make('event_name')->searchable(),
                Tables\Columns\TextColumn::make('event_type'),
                Tables\Columns\TextColumn::make('package.name')->label('Paket Dasar'),
                Tables\Columns\TextColumn::make('total_price')->money('IDR'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Menunggu Pembayaran' => 'warning',
                        'Menunggu Verifikasi' => 'info',
                        'Diproses' => 'primary',
                        'Selesai' => 'success',
                        'Dibatalkan' => 'danger',
                    }),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),

                // DISINI LOGIC UTAMA VERIFIKASI PEMBAYARAN & PEMICU KIRIM NOTIFIKASI WA TERHUBUNG SAKTI ONE-GATEWAY
                Tables\Actions\Action::make('verifyPayment')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Booking $record) => $record->status === 'Menunggu Verifikasi')
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Pembayaran Manual')
                    ->modalDescription('Pastikan uang masuk di rekening sudah sesuai sebelum menyetujui.')
                    ->action(function (Booking $record) {
                        $record->update(['status' => 'Diproses']);

                        foreach ($record->services as $service) {
                            $record->services()->updateExistingPivot($service->id, [
                                'price' => $service->base_price
                            ]);
                        }

                        // FIX SENIOR: Mengambil data nomor tujuan murni langsung dari record field database klien!
                        $phone = $record->phone;

                        $pesanNotif = "Halo {$record->customer_name},\n\n" .
                                      "Pembayaran Anda untuk acara *{$record->event_name}* telah BERHASIL diverifikasi oleh Admin! ✅\n\n" .
                                      "Pesanan Anda saat ini sedang diproses. Silakan masuk ke dashboard website untuk mengunduh Invoice resmi Anda.\n\n" .
                                      "Terima kasih telah menggunakan layanan EOSKUY!";

                        // Tembak terpusat ke WhatsappService (Normalisasi 08 ke 62 diatur di dalam service murni!)
                        if (class_exists(\App\Services\WhatsappService::class)) {
                            $waService = new \App\Services\WhatsappService();
                            $waService->sendMessage($phone, $pesanNotif);
                        }

                        \Filament\Notifications\Notification::make()
                            ->title('Pembayaran Berhasil Diverifikasi & Notif WA Terkirim!')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('printInvoice')
                    ->label('Cetak Invoice')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('info')
                    ->visible(fn (Booking $record) => in_array($record->status, ['Diproses', 'Selesai']))
                    ->action(function (Booking $record) {
                        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('invoice.pdf', [
                            'booking' => $record,
                            'printed_at' => \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d M Y | H:i') . ' WIB'
                        ]);

                        return response()->streamDownload(function () use ($pdf) {
                            echo $pdf->output();
                        }, 'Invoice-Booking-' . $record->id . '.pdf');
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookings::route('/'),
            'create' => Pages\CreateBooking::route('/create'),
            'edit' => Pages\EditBooking::route('/{record}/edit'),
        ];
    }
}
