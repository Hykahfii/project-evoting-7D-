<meta charset="utf-8" />
<title>@yield('title', 'Panel Dashboard — E-Voting ')</title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta content="Panel Panitia & Super Admin Platform E-Voting OSIS" name="description" />
<meta http-equiv="X-UA-Compatible" content="IE=edge" />

<!-- App favicon -->
<link rel="shortcut icon" href="{{ asset('admin/assets/images/favicon.ico') }}">

<!-- Plugins CSS -->
<link href="{{ asset('admin/plugins/datatables/dataTables.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('admin/plugins/datatables/responsive.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('admin/plugins/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />

<!-- App CSS -->
<link href="{{ asset('admin/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('admin/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('admin/assets/css/theme.min.css') }}" rel="stylesheet" type="text/css" />
@if (file_exists(public_path('admin/assets/css/custom.css')))
<link href="{{ asset('admin/assets/css/custom.css') }}" rel="stylesheet" type="text/css" />
@endif

<!-- Ukuran area grafik Morris -->
<style>
    .morris-chart {
        width: 100%;
        height: 250px;
    }
</style>

<!-- Styling seragam DataTables Admin -->
<style>
    .dataTables_wrapper .dataTables_length select {
        min-width: 64px;
        margin: 0 6px;
        display: inline-block;
        width: auto;
    }
    .dataTables_wrapper .dataTables_filter input {
        margin-left: 8px;
        display: inline-block;
        width: auto;
        min-width: 190px;
    }
    .dataTables_wrapper .dataTables_info {
        color: #6c757d;
        font-size: 13px;
        padding-top: 0.75em;
    }
    .dataTables_wrapper .dataTables_paginate {
        padding-top: 0.5em;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0 !important;
        margin: 0 !important;
        border: 0 !important;
        background: transparent !important;
    }
    .dataTables_wrapper .pagination .page-link {
        border-radius: 4px;
        margin: 0 2px;
        font-size: 13px;
    }
    table.js-admin-datatable thead th {
        white-space: nowrap;
        vertical-align: middle !important;
    }
    table.js-admin-datatable tbody td {
        vertical-align: middle !important;
    }
</style>
