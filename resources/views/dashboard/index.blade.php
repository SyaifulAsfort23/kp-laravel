@extends('layouts.admin')

@section('main-content')
    <h1 class="h3 mb-4 text-gray-800">Dashboard</h1>
    <a href="{{ route('dashboard.index') }}">Dashboard</a>


    <div class="row">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Jumlah Matakuliah</h5>
                    <p class="card-text">{{ $data['jumlah_matakuliah'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Jumlah Dosen</h5>
                    <p class="card-text">{{ $data['jumlah_dosen'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Jumlah Ruangan</h5>
                    <p class="card-text">{{ $data['jumlah_ruangan'] }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
