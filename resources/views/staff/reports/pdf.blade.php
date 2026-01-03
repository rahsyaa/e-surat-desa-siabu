<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengajuan Surat</title>
    <style>
        @page {
            margin: 1cm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10pt;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #000;
        }
        .header h1 {
            margin: 0;
            font-size: 16pt;
            font-weight: bold;
        }
        .header p {
            margin: 5px 0;
            font-size: 10pt;
        }
        .info {
            margin: 20px 0;
            padding: 10px;
            background-color: #f5f5f5;
            border-left: 4px solid #4F46E5;
        }
        .info p {
            margin: 3px 0;
            font-size: 9pt;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #4F46E5;
            color: white;
            padding: 8px;
            text-align: left;
            font-size: 9pt;
            font-weight: bold;
        }
        td {
            padding: 6px 8px;
            border-bottom: 1px solid #ddd;
            font-size: 9pt;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .status {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8pt;
            font-weight: bold;
        }
        .status-pending { background-color: #FEF3C7; color: #92400E; }
        .status-verified { background-color: #DBEAFE; color: #1E40AF; }
        .status-approved { background-color: #E9D5FF; color: #6B21A8; }
        .status-completed { background-color: #D1FAE5; color: #065F46; }
        .status-rejected { background-color: #FEE2E2; color: #991B1B; }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 9pt;
        }
        .signature {
            margin-top: 50px;
            text-align: right;
        }
        .signature p {
            margin: 3px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PENGAJUAN SURAT</h1>
        <p>DESA SIABU, KECAMATAN SALO</p>
        <p>KABUPATEN BANGKINANG</p>
    </div>

    <div class="info">
        <p><strong>Periode:</strong> 
            @if(isset($filters['start_date']) && $filters['start_date'])
                {{ date('d F Y', strtotime($filters['start_date'])) }}
            @else
                Awal
            @endif
            s/d
            @if(isset($filters['end_date']) && $filters['end_date'])
                {{ date('d F Y', strtotime($filters['end_date'])) }}
            @else
                {{ date('d F Y') }}
            @endif
        </p>
        <p><strong>Status:</strong> {{ isset($filters['status']) && $filters['status'] ? ucfirst($filters['status']) : 'Semua Status' }}</p>
        <p><strong>Total Data:</strong> {{ $submissions->count() }} pengajuan</p>
        <p><strong>Digenerate:</strong> {{ $generatedAt }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">No. Pengajuan</th>
                <th width="15%">NIK</th>
                <th width="20%">Nama</th>
                <th width="20%">Jenis Surat</th>
                <th width="12%">Tanggal</th>
                <th width="13%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($submissions as $index => $submission)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $submission->submission_number }}</td>
                <td>{{ $submission->user->nik }}</td>
                <td>{{ $submission->user->name }}</td>
                <td>{{ $submission->letterType->name }}</td>
                <td>{{ $submission->created_at->format('d/m/Y') }}</td>
                <td>
                    @if($submission->status == 'pending')
                        <span class="status status-pending">Pending</span>
                    @elseif($submission->status == 'verified')
                        <span class="status status-verified">Verified</span>
                    @elseif($submission->status == 'approved')
                        <span class="status status-approved">Approved</span>
                    @elseif($submission->status == 'completed')
                        <span class="status status-completed">Completed</span>
                    @else
                        <span class="status status-rejected">Rejected</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p><em>Laporan ini digenerate secara otomatis oleh sistem</em></p>
    </div>

    <div class="signature">
        <p>Siabu, {{ date('d F Y') }}</p>
        <p>Staff Desa</p>
        <br><br><br>
        <p>_______________________</p>
    </div>
</body>
</html>