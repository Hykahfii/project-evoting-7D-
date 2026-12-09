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

        @yield('content')

        @include('admin.partials.footer')

        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    @include('admin.partials.scripts')
    @stack('scripts')

</body>

</html>
