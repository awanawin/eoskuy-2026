<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    protected string $token;

    public function __construct()
    {
        // FIX BULLETPROOF: Membaca token dari config/services.php resmi agar aman saat Laravel di-optimize/cache
        $this->token = config('services.fonnte.token') ?? '';
    }

    /**
     * Fungsi kirim pesan WhatsApp via Fonnte - REVISI FINAL SENIOR
     */
    public function sendMessage(string $target, string $message): bool
    {
        if (empty($this->token)) {
            Log::warning('WhatsApp Service: Token Fonnte tidak ditemukan atau kosong di konfigurasi.');
            return false;
        }

        try {
            // Bersihkan target nomor dari spasi, tanda tambah, atau strip
            $cleanedTarget = preg_replace('/[^0-9]/', '', $target);

            // Normalisasi terpusat: ubah awalan 08xxx menjadi 628xxx murni
            if (str_starts_with($cleanedTarget, '0')) {
                $cleanedTarget = '62' . substr($cleanedTarget, 1);
            }

            // Eksekusi POST request ke API gateway Fonnte
            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])->post('https://api.fonnte.com/send', [
                'target' => $cleanedTarget,
                'message' => $message,
            ]);

            if ($response->successful()) {
                Log::info("WhatsApp Terkirim ke {$cleanedTarget}: " . $response->body());
                return true;
            }

            Log::error("WhatsApp Gagal ke {$cleanedTarget}: " . $response->body());
            return false;

        } catch (\Exception $e) {
            Log::error("WhatsApp Exception Error: " . $e->getMessage());
            return false;
        }
    }
}
