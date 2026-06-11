<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Pengaduan;
use App\Models\Tanggapan;
use App\Models\User;
use PDF;


class AdminController extends Controller
{
    public function __invoke()
    {
    }

    public function index($id)
    {

        $item = Pengaduan::with([
            'details', 'user'
        ])->findOrFail($id);

        return view('pages.admin.tanggapan.add', [
            'item' => $item
        ]);
    }

    public function masyarakat()
    {

        $data = DB::table('users')->where('roles', '=', 'USER')->get();

        return view('pages.admin.masyarakat', [
            'data' => $data
        ]);
    }

    // Tambahkan parameter Request $request di dalam kurung fungsi laporan
    public function laporan(Request $request)
    {
        // 1. Ambil inputan filter dari request form (tanggal & status)
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $status = $request->input('status');

        // 2. Query dasar dari model Pengaduan
        $query = Pengaduan::query();

        // 3. Jalankan logika filter jika input tanggal diisi oleh admin
        if ($fromDate && $toDate) {
            $query->whereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
        }

        // 4. Jalankan logika filter jika status dipilih dan bukan "Semua"
        if ($status && $status != 'Semua') {
            $query->where('status', $status);
        }

        // 5. Ambil datanya dan urutkan dari yang terbaru (Sesuai kodingan asli lu DESC)
        $pengaduan = $query->orderBy('created_at', 'DESC')->get();

        // 6. Lempar semua data ke view biasa (termasuk data filter biar inputan ga ilang pas di-refresh)
        return view('pages.admin.laporan', [
            'pengaduan' => $pengaduan,
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'statusSelected' => $status
        ]);
    }

    // Update fungsi cetak agar bisa menerima filter data yang sama
    public function cetak(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $status = $request->input('status');

        $query = Pengaduan::query();

        if ($fromDate && $toDate) {
            $query->whereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
        }

        if ($status && $status != 'Semua') {
            $query->where('status', $status);
        }

        // Ambil data yang sudah tersaring
        $pengaduan = $query->orderBy('created_at', 'DESC')->get();

        // Menggunakan view pengaduan asli milik lu, tapi datanya sudah ter-filter
       $pdf = PDF::loadview('pages.admin.pengaduan', [
    'pengaduan' => $pengaduan
])->setPaper('a4', 'portrait'); // Ganti ke portrait
        return $pdf->download('laporan-pengaduan-' . date('d-m-Y') . '.pdf');
    }



    public function pdf($id)
    {

        $pengaduan = Pengaduan::find($id);

        $pdf = PDF::loadview('pages.admin.pengaduan.cetak', compact('pengaduan'))->setPaper('a4');
        return $pdf->download('laporan-pengaduan.pdf');
    }
}
