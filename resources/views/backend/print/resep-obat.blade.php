<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Resep Obat</title>
    <style>
        @page {
            size: A5 portrait;
            margin: 10mm;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #000;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 4px;
            margin-bottom: 8px;
        }

        .header img {
            width: 50px;
            height: 50px;
            position: absolute;
            left: 15px;
            top: 10px;
        }

        .info {
            margin-bottom: 10px;
            font-size: 11px;
        }

        .info-table {
            width: 100%;
            margin-top: 5px;
        }

        .info-table td {
            vertical-align: top;
            padding: 2px 0;
        }

        h4 {
            text-align: center;
            margin: 8px 0;
            text-decoration: underline;
        }

        .resep-list {
            margin-top: 10px;
        }

        .resep-item {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .resep-item .r {
            font-weight: bold;
            width: 30px;
        }

        .resep-item .detail {
            flex: 1;
        }

        .resep-item .nama-obat {
            font-weight: 500;
        }

        .resep-item .aturan {
            font-size: 10px;
            font-style: italic;
            margin-left: 15px;
            color: #333;
        }

        .resep-item .jumlah {
            width: 80px;
            text-align: right;
            font-size: 11px;
        }

        .garis {
            border: none;
            border-bottom: 1px dashed #000;
            margin: 4px 0 6px 0;
        }

        .footer {
            text-align: right;
            margin-top: 20px;
            font-size: 11px;
        }

        .footer .ttd {
            margin-top: 40px;
            text-align: right;
        }

        .footer .nama-dokter {
            font-weight: bold;
            margin-top: 2px;
        }

        .qr {
            width: 70px;
            height: 70px;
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

    <table class="info-table">
        <tr>
            <td width="25%">Nama Pasien</td>
            <td>: {{ $order->pasien->person->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>No. RM</td>
            <td>: {{ $order->pasien->no_rm ?? '-' }}</td>
        </tr>
        <tr>
            <td>No. Rawat</td>
            <td>: {{ $order->id }}</td>
        </tr>
        <tr>
            <td>Jenis Pasien</td>
            <td>: {{ $order->jenis_pasien ?? 'Umum' }}</td>
        </tr>
        <tr>
            <td>Pemberi Resep</td>
            <td>: {{ $order->dokter->person->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>No. Resep</td>
            <td>: {{ $order->kode_resep ?? '-' }}</td>
        </tr>
    </table>

    <h4>RESEP</h4>

    <div class="resep-list">
        @foreach ($items as $i => $item)
            <div class="resep-item">
                <div class="r">R/</div>
                <div class="detail">
                    <div class="nama-obat">
                        {{ $item->medicine->name ?? '-' }}
                    </div>
                    <div class="aturan">
                        S {{ $item->dosis ?? '-' }} × {{ $item->aturan_pakai ?? '-' }}
                    </div>
                </div>
                <div class="jumlah">
                    {{ $item->jumlah ?? '-' }} {{ $item->satuan ?? '' }}
                </div>
            </div>
            <hr class="garis">
        @endforeach
    </div>


    <div class="footer">
        <div>Cimenyan, {{ now()->format('d/m/Y') }}</div>
        <div class="ttd">
            <img src="{{ public_path('images/ttd-dokter.png') }}" alt="ttd" class="qr"><br>
            <span class="nama-dokter">{{ $order->dokter->person->name ?? '____________' }}</span>
        </div>
    </div>
</body>

</html>
