<!-- resources/views/dashboard.blade.php -->

@extends('layouts.admin')

@section('main-content')
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">{{ $title ?? __('Dashboard') }}</h1>

    <!-- Dropdown menu for filtering -->
    <!-- <div class="mb-4">
        <label for="filterDropdown">Select Category:</label>
        <select id="filterDropdown" class="form-control">
            <option value="dosen">Dosen</option>
            <option value="jam">Jam</option>
            <option value="matakuliah">Matakuliah</option>
            <option value="ruangan">Ruangan</option>
        </select>
    </div> -->
    

    <div class="row mb-4">
        @foreach ([
            'jumlah_dosen' => 'Total Dosen',
            'jumlah_matakuliah' => 'Total Matakuliah',
            'jumlah_ruangan' => 'Total Ruangan',
            'jumlah_jam' => 'Total Jam',
            'jumlah_hari' => 'Total Hari',
        ] as $key => $label)
            <div class="col-md-4 mb-3">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">{{ $label }}</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $data[$key] ?? 0 }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div id="dataContainer">
        <!-- The content for displaying data will be loaded dynamically here based on the selected category -->
    </div>

    <!-- End of Main Content -->
@endsection

@push('scripts')
    <script>
        // JavaScript code to handle the change event of the dropdown
        document.getElementById('filterDropdown').addEventListener('change', function() {
            // Get the selected value from the dropdown
            var selectedCategory = this.value;

            // Send an AJAX request to get the corresponding data based on the selected category
            axios.get('/get-data/' + selectedCategory)
                .then(function (response) {
                    // Update the content of the dataContainer with the received data
                    document.getElementById('dataContainer').innerHTML = response.data;
                })
                .catch(function (error) {
                    console.error(error);
                });
        });
    </script>
@endpush
