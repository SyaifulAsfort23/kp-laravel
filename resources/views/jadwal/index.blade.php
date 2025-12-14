@extends('layouts.admin')

@section('main-content')
    <h1 class="h3 mb-4 text-gray-800">{{ $title ?? __('Jadwal') }}</h1>

    <!-- Add Jadwal Button -->
    <a href="{{ route('jadwal.create') }}" class="btn btn-primary mb-3">Tambah Jadwal Baru</a>

    <!-- Success Message -->
    @if (session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <!-- Table -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Matakuliah</th>
                <th>Dosen</th>
                <th>Periode</th>
                <th>Jumlah Mahasiswa</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jadwals as $index => $jadwal)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $jadwal->matakuliah->nama_matakuliah }}</td>
                    <td>{{ $jadwal->dosen->nama }}</td>
                    <td>{{ $jadwal->periode->name }}</td>
                    <td>{{ $jadwal->jumlah_mhs }}</td>
                    <td>
                        <!-- Edit Button -->
                        <a href="{{ route('jadwal.edit', $jadwal->id) }}" class="btn btn-sm btn-primary">Edit</a>

                        <!-- Delete Button -->
                        <form action="{{ route('jadwal.destroy', $jadwal->id) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin untuk menghapus jadwal ini?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $jadwals->links() }}
    </div>

@endsection
