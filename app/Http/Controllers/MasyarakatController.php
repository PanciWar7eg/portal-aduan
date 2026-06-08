<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Tanggapan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;
use File;

class MasyarakatController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
{
    // Cek apakah ada user yang login
    $user = Auth::check() ? Auth::user()->nik : null;

    return view('pages.masyarakat.index', ['liat' => $user]);
}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.masyarakat.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required',
            'image' => 'required',
        ]);

        $nik = Auth::user()->nik;
        $id = Auth::user()->id;
        $name = Auth::user()->name;

        $data = $request->all();
        $data['user_nik'] = $nik;
        $data['user_id'] = $id;
        $data['name'] = $name;
        $data['image'] = $request->file('image')->store('assets/laporan', 'public');



        Alert::success('Berhasil', 'Pengaduan terkirim');
        Pengaduan::create($data);
        return redirect('user/pengaduan');
    }

    public function storePublic(Request $request)
{
    // 1. Validasi
    $request->validate([
        'description' => 'required',
        'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        'name' => 'required', 
    ]);

    // 2. Generate Nomor Tiket (INI YANG KURANG)
    $tgl = date('Ymd');
    $random = strtoupper(\Illuminate\Support\Str::random(4));
    $nomorTiket = 'TIK-' . $tgl . '-' . $random;

    // 3. Persiapan Data
    $data = $request->all();
    $data['nomor_tiket'] = $nomorTiket; // <--- MASUKKIN KE ARRAY DATA
    $data['user_nik'] = null; 
    $data['user_id'] = null;  
    $data['name'] = $request->name;
    $data['image'] = $request->file('image')->store('assets/laporan', 'public');
    $data['status'] = 'Belum di Proses'; 

    // 4. Eksekusi
    Pengaduan::create($data);
    
    // Tampilin nomor tiket di alert biar user bisa liat kodenya
   Alert::success('Berhasil!', 'Laporan Anda terkirim. SIMPAN NOMOR TIKET INI: ' . $nomorTiket);
    return redirect('/'); 
}

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function lihat()
    {


        $user = Auth::user()->pengaduan()->orderBy('created_at', 'DESC')->get();

        return view('pages.masyarakat.detail', [
            'items' => $user
        ]);
    }

    public function show($id)
    {
        $item = Pengaduan::with([
            'details', 'user'
        ])->findOrFail($id);

        $tangap = Tanggapan::where('pengaduan_id', $id)->first();

        return view('pages.masyarakat.show', [
            'item' => $item,
            'tangap' => $tangap
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
