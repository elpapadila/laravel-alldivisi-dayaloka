<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Website CPA</title>

    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📊</text></svg>">

    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css">

    <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

    <style>
        #dataTable th, #dataTable td { white-space: nowrap; vertical-align: middle; }
        .kolom-alamat { width: 250px !important; min-width: 250px !important; white-space: normal !important; }
        .text-limit { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; line-height: 1.5; }
        .table-responsive { overflow-x: auto !important; width: 100%; }

        /* PERBAIKAN: Paksa kotak search Select2 muncul dan bisa diklik */
        .select2-container { z-index: 9999 !important; }
        .select2-search__field { color: #495057 !important; background-color: #fff !important; border: 1px solid #ced4da !important; width: 100% !important; }

        @media (max-width: 768px) {
        /* 1. Hilangkan 'lahan kosong' di pinggir container */
        .container-fluid {
            padding-left: 10px !important;
            padding-right: 10px !important;
        }

        /* 2. Pastikan card form mengambil lebar maksimal yang tersedia */
        .card {
            margin: 0 0 20px 0 !important;
            width: 100% !important;
        }

        /* 3. Beri sedikit napas di dalam kotak input agar tidak sesak */
        .card-body {
            padding: 15px !important;
        }

        /* 4. Paksa kolom form-group untuk tidak memiliki margin samping berlebih */
        .col-lg-10, .col-md-6 {
            padding-left: 5px !important;
            padding-right: 5px !important;
        }
    }
    </style>
</head>

<body id="page-top">
    <div id="wrapper">
        @include('layouts.sidebar')
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                @include('layouts.navbar')
                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"></h1>
                    </div>
                    @yield('content')
                </div>
            </div>
            @include('layouts.footer')
        </div>
    </div>

    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

    @stack('scripts')
</body>
</html>
