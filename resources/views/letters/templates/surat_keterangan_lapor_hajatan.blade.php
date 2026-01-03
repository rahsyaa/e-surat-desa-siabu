<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Lapor Hajatan</title>
    <style>
        @page { margin: 2cm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.5; }
        .header { text-align: center; border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header img { width: 80px; height: 80px; float: left; }
        .header-text { margin-left: 100px; }
        .header-text h2, .header-text h3 { margin: 0; padding: 0; line-height: 1.2; }
        .header-text h2 { font-size: 16pt; font-weight: bold; }
        .header-text h3 { font-size: 14pt; font-weight: bold; }
        .header-text p { margin: 2px 0; font-size: 10pt; }
        .title { text-align: center; margin: 30px 0 20px; }
        .title h1 { margin: 0; font-size: 14pt; text-decoration: underline; }
        .title p { margin: 5px 0 0; font-size: 12pt; }
        .content { text-align: justify; margin: 20px 0; }
        .data-table { margin: 20px 0; }
        .data-table table { width: 100%; }
        .data-table td { padding: 3px 0; vertical-align: top; }
        .data-table td:first-child { width: 200px; }
        .data-table td:nth-child(2) { width: 20px; text-align: center; }
        .signature { margin-top: 40px; }
        .signature-box { float: right; width: 250px; text-align: center; }
        .signature-space { height: 60px; }
        .underline { text-decoration: underline; font-weight: bold; }
        .clear { clear: both; }
        .attention { margin: 20px 0; }
    </style>
</head>
<body>
    <div class="header">
        @if($village->logo)
            <img src="{{ public_path('storage/' . $village->logo) }}" alt="Logo">
        @endif
        <div class="header-text">
            <h2>PEMERINTAH {{ strtoupper($village->regency) }}</h2>
            <h3>{{ strtoupper($village->district) }}</h3>
            <h3>{{ strtoupper($village->village_name) }}</h3>
            <p>{{ $village->address }}</p>
        </div>
    </div>

    <div class="title">
        <h1>SURAT LAPOR HAJATAN</h1>
        <p>Nomor: {{ $letterNumber }}</p>
    </div>

    <div class="content">
        <p>Yang bertanda tangan di bawah ini, Plt. Kepala Desa {{ $village->village_name }}, {{ $village->district }}, {{ $village->regency }}, menerangkan dengan sebenarnya bahwa:</p>
    </div>

    <div class="data-table">
        <table>
            <tr><td>NAMA</td><td>:</td><td><strong>{{ strtoupper($user->name) }}</strong></td></tr>
            <tr><td>Jenis Kelamin</td><td>:</td><td>{{ $user->gender }}</td></tr>
            <tr><td>Tempat/Tgl. Lahir</td><td>:</td><td>{{ $user->place_of_birth }}, {{ $user->date_of_birth->format('d F Y') }}</td></tr>
            <tr><td>Umur</td><td>:</td><td>{{ $user->age }} Tahun</td></tr>
            <tr><td>Agama</td><td>:</td><td>{{ $user->religion }}</td></tr>
            <tr><td>Pekerjaan</td><td>:</td><td>{{ $user->occupation ?? 'Belum Bekerja' }}</td></tr>
            <tr><td>Alamat</td><td>:</td><td>{{ $user->full_address }}</td></tr>
            <tr><td>Kewarganegaraan</td><td>:</td><td>WNI</td></tr>
            <tr><td>Surat Bukti Diri</td><td>:</td><td>KTP</td></tr>
            <tr><td>KTP</td><td>:</td><td>{{ $formData['ktp_number'] ?? $user->nik }}</td></tr>
            <tr><td>KK</td><td>:</td><td>{{ $formData['kk_number'] ?? '' }}</td></tr>
        </table>
    </div>

    <div class="content">
        <p>Orang tersebut akan punya hajat: <strong>PERNIKAHAN</strong> yang dilaksanakan pada:</p>
    </div>

    <div class="data-table">
        <table>
            <tr><td>Hari</td><td>:</td><td>{{ $formData['event_day'] ?? 'Rabu' }}</td></tr>
            <tr><td>Tanggal</td><td>:</td><td>{{ isset($formData['event_date']) ? \Carbon\Carbon::parse($formData['event_date'])->format('d F Y') : '' }}</td></tr>
            <tr><td>Jenis Hiburan</td><td>:</td><td>{{ $formData['entertainment_type'] ?? 'Musik Dj' }}</td></tr>
            <tr><td>Pemilik</td><td>:</td><td>{{ $formData['owner_name'] ?? 'JIMIN' }}</td></tr>
            <tr><td>Alamat</td><td>:</td><td>{{ $formData['event_location'] ?? 'Jalan Kemangi' }}</td></tr>
        </table>
    </div>

    <div class="content">
        <p>Demikian Surat Lapor Hajatan ini dibuat dengan sebenar-benarnya dan digunakan sebagaimana mestinya.</p>
    </div>

    <div class="attention">
        <p><strong>PERHATIAN:</strong></p>
        <p>1. Mohon tidak ditempati main judi dalam bentuk apapun.<br>
        2. Mohon tidak digunakan minum minuman keras jenis apapun.<br>
        3. Bila ketentuan ini diabaikan maka Surat Laporan ini dicabut dan diajukan kepada yang berwenang.</p>
    </div>

    <div class="signature">
        <div class="signature-box">
            <p>{{ $village->village_name }}, {{ $date }}</p>
            <p>Plt. Kepala Desa {{ $village->village_name }}</p>
            <div class="signature-space"></div>
            <p class="underline">{{ strtoupper($village->village_head_name ?? 'CHRIS') }}</p>
        </div>
    </div>
    <div class="clear"></div>
</body>
</html>
