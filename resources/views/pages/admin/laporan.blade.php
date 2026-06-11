@extends('layouts.admin')



@section('title')

Laporan

@endsection



@section('content')

<main class="h-full pb-16 overflow-y-auto">

  <div class="container grid px-6 mx-auto">

   

    <div class="my-6 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg shadow-md">

  <form action="{{ url('admin/laporan') }}" method="GET" class="flex flex-wrap gap-4 items-end text-sm text-gray-700 dark:text-gray-300">

   

    <div class="flex flex-col">

      <label class="font-semibold mb-1 text-gray-400">Tanggal Mulai</label>

      <input type="date" name="from_date" value="{{ request('from_date') }}"

        class="block w-full p-2 text-sm focus:border-purple-400 focus:outline-none focus:shadow-outline-purple bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md dark:text-gray-200">

    </div>



    <div class="flex flex-col">

      <label class="font-semibold mb-1 text-gray-400">Tanggal Selesai</label>

      <input type="date" name="to_date" value="{{ request('to_date') }}"

        class="block w-full p-2 text-sm focus:border-purple-400 focus:outline-none focus:shadow-outline-purple bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md dark:text-gray-200">

    </div>



    <div class="flex flex-col">

      <label class="font-semibold mb-1 text-gray-400">Status</label>

      <select name="status"

        class="block w-full p-2 text-sm focus:border-purple-400 focus:outline-none focus:shadow-outline-purple bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md dark:text-gray-200">

        <option value="Semua" {{ request('status') == 'Semua' ? 'selected' : '' }}>Semua Status</option>

        <option value="Belum di Proses" {{ request('status') == 'Belum di Proses' ? 'selected' : '' }}>Belum di Proses</option>

        <option value="Sedang di Proses" {{ request('status') == 'Sedang di Proses' ? 'selected' : '' }}>Sedang di Proses</option>

        <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>

      </select>

    </div>



    <div>

      <button type="submit"

        class="px-4 py-2 font-medium text-white transition-colors duration-150 bg-blue-600 border border-transparent rounded-lg active:bg-blue-600 hover:bg-blue-700 focus:outline-none focus:shadow-outline-blue shadow-md cursor-pointer">

        Filter Data

      </button>

    </div>



    <div>

      <a href="{{ url('admin/laporan/cetak?' . http_build_query(request()->all())) }}"

        class="px-4 py-2 font-medium text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple shadow-md inline-block">

        Export ke PDF

      </a>

    </div>



  </form>

</div>



    <div class="w-full mb-8 overflow-hidden rounded-lg shadow-xs">

      <div class="w-full overflow-x-auto">

        @if ($errors->any())

        <div class="alert alert-danger">

          <ul>

            @foreach($errors->all() as $error)

            <li>{{ $error }} </li>

            @endforeach

          </ul>

        </div>

        @endif

        <table class="w-full whitespace-no-wrap">

          <thead>

            <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">

              <th class="px-4 py-3">No</th>

              <th class="px-4 py-3">NIK</th>

              <th class="px-4 py-3">Nama</th>

              <th class="px-4 py-3">Pengaduan</th>

              <th class="px-4 py-3">Tanggal</th>

              <th class="px-4 py-3">Status</th>

            </tr>

          </thead>

          <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">

            @forelse ($pengaduan as $item)

            <tr class="text-gray-700 dark:text-gray-400 ">

              <td class="px-4 py-3 text-sm">

                {{ $item->id }}

              </td>

              <td class="px-4 py-3 text-sm">

                {{ $item->user_nik }}

              </td>

              <td class="px-4 py-3 text-sm">

                {{ $item->name }}

              </td>

              <td class="px-4 py-3 text-sm">

                {{ $item->description }}

              </td>

              <td class="px-4 py-3 text-sm">

                {{ $item->created_at->format('l, d F Y') }}

              </td>

             

              @if($item->status =='Belum di Proses')

              <td class="px-4 py-3 text-xs">

                <span class="px-2 py-1 font-semibold leading-tight text-red-700 bg-red-100 rounded-md dark:text-red-100 dark:bg-red-700">

                  {{ $item->status }}

                </span>

              </td>

              @elseif ($item->status =='Sedang di Proses')

              <td class="px-4 py-3 text-xs">

                <span class="px-2 py-1 font-semibold leading-tight text-orange-700 bg-orange-100 rounded-md dark:text-white dark:bg-orange-600">

                  {{ $item->status }}

                </span>

              </td>

              @else

              <td class="px-4 py-3 text-xs">

                <span class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-md dark:bg-green-700 dark:text-green-100">

                  {{ $item->status }}

                </span>

              </td>

              @endif

            </tr>

            @empty

            <tr>

              <td colspan="7" class="text-center text-gray-400 py-4">

                Data Kosong

              </td>

            </tr>

            @endforelse

          </tbody>

        </table>

      </div>

    </div>



  </div>

</main>

@endsection 

