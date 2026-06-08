@extends('layouts.admin')

@section('title')
Detail Pengaduan
@endsection

@section('content')
<main class="h-full pb-16 overflow-y-auto">
  <div class="container grid px-6 mx-auto">
    <h2 class="my-6 text-2xl font-semibold text-center text-gray-700 dark:text-gray-200">
      Detail Pengaduan
    </h2>

    <div class="w-full mb-8 overflow-hidden rounded-lg shadow-xs">
      <div class="w-full overflow-x-auto">
        @foreach($item->details as $ite)
        <div class="text-gray-800 text-sm font-semibold px-4 py-4 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 dark:text-gray-400">

          {{-- NOMOR TIKET --}}
          <div class="mb-4 p-3 bg-purple-100 dark:bg-purple-900 rounded-lg">
            <h2 class="text-purple-700 dark:text-purple-200">
              <span class="font-bold">NOMOR TIKET :</span> 
              <span class="font-mono text-lg ml-2">{{ $ite->nomor_tiket ?? '-' }}</span>
            </h2>
          </div>

          {{-- Nama --}}
          <h2>Nama : {{ $ite->name ?? 'Anonim' }}</h2>

          {{-- NIK --}}
          <h2 class="mt-4">NIK : {{ $ite->user_nik ?? '-' }}</h2>

          {{-- No Telepon --}}
          <h2 class="mt-4">No Telepon : 
            @if($item->user)
              {{ $item->user->phone }}
            @else
              <span class="text-red-500 italic font-normal">Tidak tersedia (Laporan Publik)</span>
            @endif
          </h2>

          {{-- Tanggal --}}
          <h2 class="mt-4">Tanggal : {{ $ite->created_at->format('l, d F Y - H:i:s') }}</h2>

          {{-- Status --}}
          <h2 class="mt-4">Status : 
            @if($item->status =='Belum di Proses')
            <span class="px-2 py-1 font-semibold leading-tight text-red-700 bg-red-100 rounded-md dark:text-red-100 dark:bg-red-700">
                  {{ $item->status }}
            </span>
            @elseif ($item->status =='Sedang di Proses')
            <span class="px-2 py-1 font-semibold leading-tight text-orange-700 bg-orange-100 rounded-md dark:text-white dark:bg-orange-600">
                  {{ $item->status }}
            </span>
            @else
            <span class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-md dark:bg-green-700 dark:text-green-100">
                  {{ $item->status }}
            </span>
            @endif
          </h2>
        </div>

        <div class="px-4 py-3 mb-8 flex text-gray-800 bg-white rounded-lg shadow-md dark:bg-gray-800">

          <div class="relative hidden mr-3 md:block dark:text-gray-400">

  <h1 class="text-center mb-8 font-semibold">Foto</h1>

 

  {{-- Cek dulu datanya ada atau nggak, lalu pakai path absolut --}}

  @if($item->image)

    <img class="h-32 w-35 object-cover rounded-lg"

         src="{{ asset('storage/' . $item->image) }}"

         alt="Foto Laporan"

         loading="lazy" />

  @else

    <p class="text-xs text-center">Tidak ada foto</p>

  @endif

</div>
          
          <div class="flex-1 dark:text-gray-400 ml-4">
             <h1 class="text-center mb-8 font-semibold border-b pb-2">Isi Laporan</h1>
             <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
               {{ $item->description }}
             </p>
          </div>
        </div>
        @endforeach

        {{-- Bagian Tanggapan --}}
        <div class="px-4 py-3 mb-8 flex bg-white rounded-lg shadow-md dark:text-gray-400 dark:bg-gray-800">
          <div class="text-center flex-1">
            <h1 class="mb-8 font-semibold border-b pb-2">Tanggapan Admin</h1>
            <p class="text-gray-800 dark:text-gray-400">
              @if (empty($item->tanggapan->tanggapan))
                <span class="italic text-gray-500">Belum ada tanggapan dari petugas.</span>
              @else
                {{ $item->tanggapan->tanggapan }}
              @endif
            </p>
          </div>
        </div>
      </div>

      {{-- Tombol Aksi --}}
      <div class="flex flex-col md:flex-row justify-center gap-4 my-6">
        <a href="{{ url('admin/pengaduan/cetak', $item->id)}}"
          class="px-5 py-3 font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
          Export ke PDF
        </a>
        <a href="{{ route('tanggapan.show', $item->id)}}"
          class="px-5 py-3 font-medium leading-5 text-white transition-colors duration-150 bg-blue-600 border border-transparent rounded-lg active:bg-blue-600 hover:bg-blue-700 focus:outline-none focus:shadow-outline-blue">
          Berikan Tanggapan
        </a>
      </div>
    </div>
  </div>
</main>
@endsection