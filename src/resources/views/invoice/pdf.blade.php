<!DOCTYPE html>
<html>
<head>
    <title>Faktur #{{ $booking->id }}</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; line-height: 1.6; color: #333; }
        .invoice-box { max-width: 800px; margin: auto; padding: 10px; }
        .title { font-size: 24px; font-weight: bold; color: #1e3a8a; }
        .table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; margin-top: 20px; }
        .table th { background: #f3f4f6; padding: 8px; border: 1px solid #e5e7eb; }
        .table td { padding: 8px; border: 1px solid #e5e7eb; }
        .text-right { text-align: right; }
        .badge { padding: 4px 8px; background: #d1fae5; color: #065f46; font-size: 12px; font-weight: bold; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table style="width: 100%">
            <tr>
                <td class="title">EOSKUY INVOICE</td>
                <td class="text-right">
                    <strong>No Faktur:</strong> INV/{{ date('Ymd') }}/{{ $booking->id }}<br>
                    <strong>Tanggal Cetak:</strong> {{ $printed_at }}
                </td>
            </tr>
        </table>
        <hr>
        <table style="width: 100%; margin-top: 15px;">
            <tr>
                <td>
                    <strong>Identitas Klien:</strong><br>
                    Nama: {{ $booking->customer_name }}<br>
                    No. Telp / WA: {{ $booking->phone }}
                </td>
                <td class="text-right">
                    <strong>Detail Acara:</strong><br>
                    Nama Acara: {{ $booking->event_name }}<br>
                    Tanggal Pelaksanaan: {{ \Carbon\Carbon::parse($booking->event_date)->format('d M Y') }}<br>
                    Jumlah Tamu: {{ $booking->total_guests }} Tamu
                </td>
            </tr>
        </table>

        <table class="table">
            <thead>
                <tr>
                    <th>Deskripsi Layanan / Paket</th>
                    <th class="text-right">Harga</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Paket Dasar:</strong> {{ $booking->package->name }}</td>
                    <td class="text-right">IDR {{ number_format($booking->package->price, 2, ',', '.') }}</td>
                </tr>
                @foreach($booking->services as $service)
                <tr>
                    <td>Layanan Tambahan: {{ $service->name }} ({{ $service->category }})</td>
                    <td class="text-right">IDR {{ number_format($service->pivot->price, 2, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr style="font-weight: bold; background: #f9fafb;">
                    <td class="text-right">Total Pembayaran:</td>
                    <td class="text-right">IDR {{ number_format($booking->total_price, 2, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <p style="margin-top: 30px;">
            Status Pembayaran: <span class="badge">{{ $booking->status }}</span>
        </p>
    </div>
</body>
</html>
