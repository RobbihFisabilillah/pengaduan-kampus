<!DOCTYPE html>
<html>
<head>
    <title>Laporan Kerusakan Fasilitas Kampus</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>DATA PENGADUAN KERUSAKAN FASILITAS KAMPUS</h2>
    <p>Tanggal Cetak: {{ date('d-m-Y') }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Mahasiswa</th>
                <th>Judul Laporan</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>Tanggal Masuk</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $key => $report)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $report->user->name }}</td>
                <td>{{ $report->title }}</td>
                <td>{{ $report->category }}</td>
                <td>{{ $report->location }}</td>
                <td>{{ strtoupper($report->status) }}</td>
                <td>{{ $report->created_at->format('d-m-Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>