<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Perhiasan</title>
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
        .signature { margin-top: 40px; display: flex; justify-content: space-between; }
        .signature-box { width: 250px; text-align: center; }
        .signature-space { height: 60px; }
        .underline { text-decoration: underline; font-weight: bold; }
        .clear { clear: both; }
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
        <h1>SURAT KETERANGAN PERHIASAN</h1>
        <p>Nomor: {{ $letterNumber }}</p>
    </div>

    <div class="content">
        <p>Yang bertanda tangan di bawah ini, Kepala Desa {{ $village->village_name }}, {{ $village->district }}, {{ $village->regency }}, menerangkan dengan sebenarnya bahwa:</p>
    </div>

    <div class="data-table">
        <table>
            <tr><td>NAMA</td><td>:</td><td><strong>{{ strtoupper($user->name) }}</strong></td></tr>
            <tr><td>Jenis Kelamin</td><td>:</td><td>{{ $user->gender }}</td></tr>
            <tr><td>Tempat/Tgl. Lahir</td><td>:</td><td>{{ $user->place_of_birth }}, {{ $user->date_of_birth->format('d F Y') }}</td></tr>
            <tr><td>Agama</td><td>:</td><td>{{ $user->religion }}</td></tr>
            <tr><td>Pekerjaan</td><td>:</td><td>{{ $user->occupation ?? 'Idol' }}</td></tr>
            <tr><td>Status</td><td>:</td><td>{{ $user->marital_status }}</td></tr>
            <tr><td>NIK</td><td>:</td><td>{{ $user->nik }}</td></tr>
            <tr><td>Alamat</td><td>:</td><td>{{ $user->full_address }}</td></tr>
        </table>
    </div>

    <div class="content">
        <p><strong>MENERANGKAN BAHWA:</strong></p>
        <p style="margin-left: 40px;">
            - Menurut pengakuannya orang tersebut diatas benar-benar mempunyai sebuah perhiasan Berlian yang berupa <strong>{{ strtoupper($formData['jewelry_type'] ?? 'CINCIN Berlian') }}</strong> dengan berat <strong>± {{ $formData['jewelry_weight'] ?? '44' }} Gram</strong>, yang berasal dari toko emas <strong>{{ strtoupper($formData['store_name'] ?? 'SDSDFDS') }}</strong> di DFDSFD, adapun barang tersebut akan dijual.<br>
            - Surat Keterangan / Nota Pembelian dari toko yang asli telah hilang.<br>
            - Surat Keterangan ini bukan sebagai pengganti Surat Keterangan / Nota Pembelian Asli dari toko yang telah hilang.
        </p>
    </div>

    <div class="content">
        <p>Surat ini dipergunakan untuk <strong>Menerangkan kebenaran nama diatas sesuai pengakuannya yang sedang menguasai perhiasan tersebut.</strong></p>
        <p style="text-align: center; margin: 10px 0;"><strong>Nyanyi</strong></p>
    </div>

    <div class="content">
        <p>Demikian surat keterangan ini dibuat dengan sebenar-benarnya dan digunakan sebagaimana mestinya.</p>
    </div>

    <div class="signature">
        <div class="signature-box">
            <p>{{ $village->village_name }}, {{ $date }}</p>
            <p>T.T Bersangkutan</p>
            <div class="signature-space"></div>
            <p class="underline">{{ strtoupper($user->name) }}</p>
        </div>
        
        <div class="signature-box">
            <p>{{ $village->village_name }}, {{ $date }}</p>
            <p>Kepala Desa {{ $village->village_name }}</p>
            <div class="signature-space"></div>
            <p class="underline">{{ strtoupper($village->village_head_name ?? '_______________') }}</p>
        </div>
    </div>
</body>
</html>