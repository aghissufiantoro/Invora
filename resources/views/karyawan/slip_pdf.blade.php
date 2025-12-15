<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Slip Gaji Karyawan</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
        }

        .container {
            width: 700px;
            margin: auto;
            padding: 20px;
            border: 1px solid #000;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        h2, h3 {
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table td {
            padding: 6px;
        }

        .table-bordered td, .table-bordered th {
            border: 1px solid #000;
        }

        .right {
            text-align: right;
        }

        .signature {
            margin-top: 40px;
            width: 100%;
            text-align: right;
        }

        .signature p {
            margin-bottom: 70px;
        }

        .info-table td {
            padding: 3px 5px;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- Header Perusahaan -->
    <div class="header">
        <h2><strong>TOKO KAROMAH</strong></h2>
        <h4>Slip Gaji Karyawan</h4>
        <p>Periode: {{ date('F Y') }}</p>
        <hr>
    </div>

    <!-- Informasi Karyawan -->
    <table class="info-table">
        <tr>
            <td><strong>Nama</strong></td>
            <td>: {{ $karyawan->nama }}</td>
        </tr>
        <tr>
            <td><strong>No HP</strong></td>
            <td>: {{ $karyawan->no_hp }}</td>
        </tr>
        <tr>
            <td><strong>Alamat</strong></td>
            <td>: {{ $karyawan->alamat }}</td>
        </tr>
        <tr>
            <td><strong>Total Kehadiran</strong></td>
            <td>: {{ $karyawan->kehadiran }} Hari</td>
        </tr>
    </table>

    <br>

    <!-- Rincian Gaji -->
    <table class="table-bordered">
        <tr>
            <th>Keterangan</th>
            <th class="right">Jumlah</th>
        </tr>

        <tr>
            <td>Gaji per Shift</td>
            <td class="right">Rp{{ number_format($karyawan->gaji, 0, ',', '.') }}</td>
        </tr>

        <tr>
            <td>Total Kehadiran</td>
            <td class="right">{{ $karyawan->kehadiran }} Hari</td>
        </tr>

        <tr>
            <td><strong>Total Gaji</strong></td>
            <td class="right"><strong>Rp{{ number_format($totalGaji, 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    <!-- Tanda Tangan -->
    <div class="signature">
        <p>Surabaya, {{ date('d F Y') }}</p>
        <p><strong>Owner</strong></p>
        <p style="margin-top: -50px;"><br><br>____________________________</p>
    </div>

</div>

</body>
</html>
