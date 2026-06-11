<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengaduan Pelayanan - POLIMARIN</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #000;
            line-height: 1.3;
            font-size: 11px;
        }
        /* Style Kop Surat Formal Polimarin */
        .kop-surat {
            border-bottom: 3px solid #000;
            padding-bottom: 6px;
            margin-bottom: 15px;
            position: relative;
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
            margin: 3px 0 1px 0;
            font-size: 9px;
            font-weight: normal;
        }
        .kop-surat .kontak {
            margin: 0;
            font-size: 9px;
            font-weight: normal;
        }
        
        .judul-laporan {
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 10px;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        /* Style Tabel Utama - Dibuat Super Padat & Pas Portrait */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 4px 5px; /* Padding tipis biar gak makan banyak space kosong */
            text-align: left;
            vertical-align: top;
            font-size: 10px; /* Ukuran teks isi tabel dibuat ringkas */
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }

        /* Style Tanda Tangan Model Portrait Pas */
        .ttd-container {
            width: 100%;
            margin-top: 20px;
            font-size: 11px;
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
            height: 55px;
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

    <div class="judul-laporan">
        LAPORAN REKAPITULASI PORTAL LAYANAN ADUAN UPA TIK<br>
        POLITEKNIK MARITIM NEGERI INDONESIA<br>
        <span style="font-size: 10px; font-weight: normal; text-transform: none; font-style: italic;">
            Periode Penarikan: {{ request('from_date') ?? '-' }} s/d {{ request('to_date') ?? '-' }} | Status: {{ request('status') ?? 'Semua' }}
        </span>
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%" class="text-center">No</th>
                <th width="18%" class="text-center">No. Tiket</th>
                <th width="12%">NIK</th>
                <th width="16%">Nama Pelapor</th>
                <th width="26%">Isi Pengaduan</th>
                <th width="12%" class="text-center">Tanggal</th>
                <th width="6%" class="text-center">Jam</th>
                <th width="6%" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pengaduan as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center" style="font-weight: bold; font-size: 9px;">{{ $item->nomor_ticket ?? $item->nomor_tiket ?? '-' }}</td>
                <td>{{ $item->user_nik ?? '-' }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->description }}</td>
                <td class="text-center">{{ $item->created_at->format('d/m/Y') }}</td>
                <td class="text-center">{{ $item->created_at->format('H:i') }}</td>
                <td class="text-center" style="font-weight: bold; font-size: 9px;">
                    {{ $item->status }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center" style="color: #555; font-style: italic; padding: 10px;">
                    Tidak ada data pengaduan yang ditemukan pada sistem.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="ttd-container">
        <table class="ttd-table">
            <tr>
                <td width="60%"></td>
                <td width="40%" style="text-align: left;">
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