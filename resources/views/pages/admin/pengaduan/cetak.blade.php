<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bukti Laporan Pengaduan - POLIMARIN</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #000;
            line-height: 1.4;
            font-size: 12px;
        }
        /* Style Kop Surat Formal Polimarin */
        .kop-surat {
            border-bottom: 3px solid #000;
            padding-bottom: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        .kop-surat h2 {
            margin: 0;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .kop-surat h1 {
            margin: 2px 0;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .kop-surat .alamat {
            margin: 4px 0 1px 0;
            font-size: 9px;
            font-weight: normal;
        }
        .kop-surat .kontak {
            margin: 0;
            font-size: 9px;
            font-weight: normal;
        }
        
        .judul-dokumen {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 15px;
            margin-bottom: 20px;
        }

        /* Detail Pelapor Style */
        .meta-pelapor {
            width: 100%;
            margin-bottom: 20px;
        }
        .meta-pelapor td {
            padding: 4px 0;
            vertical-align: top;
        }

        /* Style Tabel Aduan */
        table.table-aduan {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        table.table-aduan th, table.table-aduan td {
            border: 1px solid #000;
            padding: 8px 10px;
            text-align: left;
            vertical-align: top;
        }
        table.table-aduan th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
        }
        .text-center {
            text-align: center;
        }

        /* Style Tanda Tangan Melekat Kuat */
        .ttd-container {
            width: 100%;
            margin-top: 30px;
            font-size: 12px;
            page-break-inside: avoid;
        }
        .ttd-table {
            width: 100%;
            border: none !important;
        }
        .ttd-table td {
            border: none !important;
            padding: 0 !important;
        }
        .ttd-space {
            height: 65px;
        }
        .nama-terang {
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="kop-surat">
        <h2>KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</h2>
        <h1>POLITEKNIK MARITIM NEGERI INDONESIA</h1>
        <p class="alamat">Kampus I: Jalan PTP Ngobo, Wringinputih, Bergas, Kabupaten Semarang 50552</p>
        <p class="alamat" style="margin-top: -2px;">Kampus II: Jalan Pawiyatan Luhur I/1 Bendan Duwur, Semarang 50233</p>
        <p class="kontak">Telepon (0298) 3530002, (024) 86457895</p>
        <p class="kontak" style="margin-top: -2px;">Laman www.polimarin.ac.id Surel info@polimarin.ac.id</p>
    </div>

    <div class="judul-dokumen">
        LEMBAR BUKTI REGISTER PENGADUAN LAYANAN UPA TIK
    </div>

    <table class="meta-pelapor">
        <tr>
            <td width="18%">No. Tiket</td>
            <td width="2%">:</td>
            <td width="80%" style="font-weight: bold; color: #5B21B6;">{{ $pengaduan->nomor_ticket ?? $pengaduan->nomor_tiket ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal Masuk</td>
            <td>:</td>
            <td>{{ $pengaduan->created_at->format('l, d F Y - H:i') }} WIB</td>
        </tr>
        <tr>
            <td>Nama Pelapor</td>
            <td>:</td>
            <td>{{ $pengaduan->name ?? 'Anonim' }}</td>
        </tr>
        <tr>
            <td>NIK Pelapor</td>
            <td>:</td>
            <td>{{ $pengaduan->user_nik ?? '-' }}</td>
        </tr>
        <tr>
            <td>No. Telepon</td>
            <td>:</td>
            <td>{{ $pengaduan->user_id && $pengaduan->user ? $pengaduan->user->phone : '-' }}</td>
        </tr>
    </table>

    <table class="table-aduan">
        <thead>
            <tr>
                <th width="75%">Rincian Isi Laporan Pengaduan</th>
                <th width="25%" class="text-center">Status Akhir</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $pengaduan->description }}</td>
                <td class="text-center" style="font-weight: bold; text-transform: uppercase;">
                    {{ $pengaduan->status }}
                </td>
            </tr>
        </tbody>
    </table>

    <div class="ttd-container">
        <table class="ttd-table">
            <tr>
                <td width="55%"></td>
                <td width="45%" style="text-align: left;">
                    <p>Semarang, {{ date('d F Y') }}</p>
                    <p>
                        a.n. Plt. Direktur<br>
                        Plt. Wakil Direktur Bidang Keuangan dan Umum,<br>
                        Kepala UPA TIK,
                    </p>
                    <div class="ttd-space"></div>
                    <p class="nama-terang">Narita Widianti, P.hD</p> 
                    <p>NIP. 198301132015042002</p>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>