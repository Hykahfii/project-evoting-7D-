<!DOCTYPE html>
<html lang="id">

<head>
    @include('admin.partials.head')
    @stack('styles')
</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        @include('admin.partials.header')

        <!-- Main Content -->
        @yield('content')

        <!-- Footer -->
        @include('admin.partials.footer')

    </div>
    <!-- END layout-wrapper -->

    <!-- Scripts -->
    @include('admin.partials.scripts')

    <!-- Page Specific Scripts -->
    @stack('scripts')

</body>

</html>
