<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Bukti Pembayaran</title>
    <style>
        @page {
            size: A5 portrait;
            margin: 1.5cm;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #000;
        }

        .header {
            text-align: center;
            margin-bottom: 5px;
        }

        .header img {
            width: 60px;
            height: auto;
            margin-bottom: 4px;
        }

        .header h2 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
        }

        .header p {
            margin: 1px 0;
            font-size: 11px;
        }

        .line {
            border-bottom: 1px solid #000;
            margin: 6px 0 10px 0;
        }

        .title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .info {
            margin-bottom: 8px;
        }

        .info table {
            width: 100%;
            font-size: 12px;
        }

        .info td:first-child {
            width: 40%;
            vertical-align: top;
        }

        .info td:last-child {
            width: 60%;
        }

        .content {
            margin-top: 10px;
        }

        .content table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        .content td {
            padding: 3px 0;
        }

        .content td:nth-child(2) {
            text-align: right;
            width: 100px;
        }

        .total {
            margin-top: 10px;
            font-weight: bold;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 12px;
        }

        .terbilang {
            margin-top: 10px;
            font-style: italic;
            font-size: 11px;
        }
    </style>
</head>

<body>
    <div class="header">
        {{-- logo klinik --}}
        <img src="{{ public_path('images/logo-klinik.png') }}" alt="Logo">
        <div>
            <strong>CHICAGO MEDICAL CENTER</strong><br>
            3650 W Armitage Ave, Chicago<br>
            Telp: + (022) 321 321, + (022) 123 123<br>
            E-mail: CMC@info.com
        </div>
    </div>

    <div class="line"></div>

    <div class="title">BUKTI PEMBAYARAN</div>

    <div class="info">
        <table>
            <tr>
                <td>Sudah diterima dari</td>
                <td>: {{ $pembayaran->visit->pasien->person->name }}</td>
            </tr>
            <tr>
                <td>Nama Pasien</td>
                <td>: {{ $pembayaran->visit->pasien->person->name }}</td>
            </tr>
            <tr>
                <td>Nama Dokter</td>
                <td>: {{ $pembayaran->visit->dokter->person->name ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="content">
        <strong>Untuk Pembayaran:</strong>
        <table>
            @foreach ($pembayaran->visit->charges as $charge)
                <tr>
                    <td>{{ $charge->charge->name }}</td>
                    <td>Rp {{ number_format($charge->total, 0, ',', '.') }}</td>
                </tr>
            @endforeach

            @if ($pembayaran->visit->medicineOrders && $pembayaran->visit->medicineOrders->count() > 0)
                <tr>
                    <td colspan="2"><strong>Obat-obatan</strong></td>
                </tr>
                @php $totalObat = 0; @endphp
                @foreach ($pembayaran->visit->medicineOrders as $order)
                    @foreach ($order->items as $item)
                        @php
                            $subtotal = ($item->jumlah ?? 1) * ($item->harga ?? 0);
                            $totalObat += $subtotal;
                        @endphp
                        <tr>
                            <td>
                                {{ $item->medicine->name ?? 'Obat' }}
                                <br>
                                <small>{{ $item->jumlah ?? 1 }} ×
                                    Rp{{ number_format($item->harga ?? 0, 0, ',', '.') }}</small>
                            </td>
                            <td style="text-align:right;">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                @endforeach

                {{-- Total keseluruhan obat --}}
                <tr>
                    <td><strong>Total Obat</strong></td>
                    <td style="text-align:right;"><strong>Rp {{ number_format($totalObat, 0, ',', '.') }}</strong></td>
                </tr>
            @endif


        </table>

        <div class="total">
            <table style="width:100%; border-collapse: collapse;">
                <tr>
                    <td style="vertical-align: top; white-space: nowrap;">
                        <strong>Total Pembayaran</strong>
                    </td>
                    <td style="text-align:right; vertical-align: top; white-space: nowrap;">
                        <strong>Rp {{ number_format($pembayaran->total, 0, ',', '.') }}</strong><br>
                        <span style="font-size: 9px; color: #302f2f; margin-left: 6px;">
                            (Terbilang: {{ \App\Helpers\TerbilangHelper::rupiah($pembayaran->total) }} rupiah)
                        </span>
                    </td>
                </tr>
                <tr>
                    <td>Metode Pembayaran</td>
                    <td style="text-align:right;">{{ ucfirst($pembayaran->method ?? 'Cash') }}</td>
                </tr>
            </table>

        </div>
    </div>

    <div class="footer">
        <p>Bandung, {{ $pembayaran->created_at->translatedFormat('d F Y') }}</p>
    </div>


</body>

</html>
