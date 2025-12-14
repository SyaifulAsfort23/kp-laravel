@extends('layouts.admin')

@section('main-content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">{{ $title ?? __('Jadwal') }}</h1>

        <!-- Tampilkan pesan sukses -->
        @if (session('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('message') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <!-- Tampilkan pesan error -->
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <!-- Tampilkan data jadwal -->
        @if(isset($schedule) && !empty($schedule))
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h2 class="m-0 font-weight-bold text-primary">Jadwal Terbaik</h2>
                </div>
                <div class="card-body">
                    <p><strong>Generasi:</strong> {{ $generation }}</p>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Jadwal</th>
                                <th>Ruang</th>
                                <th>Hari</th>
                                <th>Jam</th>
                                <th>Dosen</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Looping data jadwal yang ada dalam $schedule -->
                            @foreach ($schedule as $key => $item)
                                <tr>
                                    <td>{{ intval($key) + 1 }}</td>  <!-- Perbaiki ini -->
                                    <td>{{ $item['jadwal']->nama_matakuliah ?? 'N/A' }}</td>
                                    <td>{{ $item['ruangan']->kode_ruangan ?? 'N/A' }}</td>
                                    <td>{{ $item['hari']->nama ?? 'N/A' }}</td>
                                    <td>{{ $item['jam']->waktu ?? 'N/A' }}</td>
                                    <td>{{ $item['dosen']->nama ?? 'N/A' }}</td> <!-- Menambahkan kolom dosen -->
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <p>Tidak ada jadwal yang tersedia saat ini.</p>
                <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

    </div>
@endsection
