<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Data Media</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            color: #333;
        }
        .header h3 {
            margin: 5px 0;
            color: #666;
            font-weight: normal;
        }
        .info {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            width: 150px;
        }
        .footer {
            margin-top: 50px;
            text-align: right;
        }
        .signature {
            margin-top: 70px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>DATA MEDIA</h1>
        <h3>Manajemen Media</h3>
        <hr>
    </div>

    <div class="info">
        <table>
            <tr>
                <th>Nomor</th>
                <td>: {{ $media->nomor }}</td>
            </tr>
            <tr>
                <th>Tanggal</th>
                <td>: {{ $media->tanggal->format('d F Y') }}</td>
            </tr>
            <tr>
                <th>Nama Media</th>
                <td>: {{ $media->nama_media }}</td>
            </tr>
            <tr>
                <th>Nama Redaksi</th>
                <td>: {{ $media->nama_redaksi }}</td>
            </tr>
            <tr>
                <th>Nomor HP</th>
                <td>: {{ $media->nomor_hp }}</td>
            </tr>
            <tr>
                <th>Keterangan</th>
                <td>: {{ $media->keterangan ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Jakarta, {{ date('d F Y') }}</p>
        <div class="signature">
            <p>Hormat kami,</p>
            <br><br><br>
            <p>(_______________________)</p>
        </div>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Cetak
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background-color: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Tutup
        </button>
    </div>
</body>
</html>