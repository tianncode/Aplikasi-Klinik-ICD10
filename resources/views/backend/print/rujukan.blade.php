<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Rujukan</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            margin: 40px;
        }

        .kop {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }

        .kop img {
            width: 70px;
            float: left;
            margin-right: 10px;
        }

        .kop .info {
            text-align: center;
            font-size: 12px;
            line-height: 1.4;
        }

        .title {
            text-align: center;
            font-weight: bold;
            margin: 10px 0 15px 0;
            text-decoration: underline;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            vertical-align: top;
            padding: 3px 0;
        }

        .section {
            margin-top: 10px;
            text-align: justify;
        }

        .signature {
            width: 100%;
            margin-top: 60px;
            overflow: hidden;
        }

        .signature-left,
        .signature-right {
            width: 45%;
            display: inline-block;
            vertical-align: top;
        }

        .signature-left {
            text-align: left;
        }

        .signature-right {
            text-align: center;
            float: right;
        }

        .underline {
            display: inline-block;
            margin-top: 60px;
            border-bottom: 1px solid #000;
            width: 200px;
        }

        .bold {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="kop">
        <img src="{{ public_path('images/logo-klinik.png') }}" alt="Logo">
        <div class="info">
            <strong>CHICAGO MEDICAL CENTER</strong><br>
            3650 W Armitage Ave, Chicago<br>
            Telp: + (022) 321 321, + (022) 123 123<br>
            E-mail: CMC@info.com
        </div>
        <div style="clear: both;"></div>
    </div>

    <div class="title">SURAT RUJUKAN</div>

    <table>
        <tr>
            <td width="130">Kepada</td>
            <td>: Yth. {{ $rujukan->dokter->person->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>Di</td>
            <td>: {{ $rujukan->rumahsakit->nama_rs ?? $rujukan->tujuan_rujukan }}</td>
        </tr>
    </table>

    <div class="section">
        Mohon pemeriksaan dan pengobatan lebih lanjut terhadap penderita:
    </div>

    <table style="margin-top: 6px;">
        <tr>
            <td width="130">Nama Pasien</td>
            <td>: {{ $rujukan->pasien->person->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td>: {{ ucfirst($rujukan->pasien->person->sex ?? '-') }}</td>
        </tr>
        <tr>
            <td>Umur</td>
            <td>:
                @php
                    $dob = $rujukan->pasien->person->dob ?? null;
                    $umur = $dob ? \Carbon\Carbon::parse($dob)->age : '-';
                @endphp
                {{ $umur }} {{ $umur !== '-' ? 'Tahun' : '' }}
            </td>
        </tr>
        <tr>
            <td>No. Telp</td>
            <td>: {{ $rujukan->pasien->kontak_darurat ?? '-' }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:
                @php
                    $pob = $rujukan->pasien->person->pob ?? '';
                    $alamatPasien = $rujukan->pasien->alamat ?? '';
                    $alamatPerson = $rujukan->pasien->person->address ?? '';
                    $alamat = $alamatPasien ?: $alamatPerson;
                    $tampilAlamat = trim(($pob ? $pob . ', ' : '') . $alamat);
                @endphp
                {{ $tampilAlamat ?: '-' }}
            </td>
        </tr>
    </table>

    <div class="section">
        <span class="bold">Anamnesa Keluhan :</span><br>
        {{ $rujukan->alasan_rujukan ?? '-' }}
    </div>

    <div class="section">
        <span class="bold">Diagnosa :</span><br>
        {{ $rujukan->diagnosa ?? '-' }}
    </div>

    <div class="section">
        <span class="bold">Tindakan / Terapi yang Diberikan :</span><br>
        {{ $rujukan->terapi ?? '-' }}
    </div>

    <div class="section" style="margin-top: 15px;">
        Demikian surat rujukan ini kami kirim. Kami mohon bantuannya beserta keterangan sebagai balasan surat rujukan
        ini.
        Atas perhatian dan kerja samanya kami ucapkan terima kasih.
    </div>

    <div class="signature">
        <div class="signature-left">
            Mengetahui,<br>
            Kepala Klinik<br><br><br>
            <span class="underline"></span><br>
            ({{ $rujukan->dokter->kepala ?? 'Drg. Rosliani Saragih, MDSc' }})
        </div>

        <div class="signature-right">
            Kupang, {{ \Carbon\Carbon::parse($rujukan->tanggal_rujukan)->translatedFormat('d F Y') }}<br>
            Hormat kami,<br><br><br>
            <span class="underline"></span><br>
            ({{ $rujukan->dokter->person->name ?? '-' }})<br>
            {{ $rujukan->dokter->person->gelar ?? 'Dokter Penanggung Jawab' }}
        </div>
    </div>
</body>

</html>
