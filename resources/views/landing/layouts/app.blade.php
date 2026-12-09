<!doctype html>
<html class="no-js" lang="id">
    <head>
        @include('landing.partials.head')
        @stack('styles')
    </head>
    <body>
        @unless (request()->routeIs('bilik-suara') || request()->is('bilik-suara*'))
            @include('landing.partials.header')
        @endunless

        <main>
            @yield('content')
        </main>

        @include('landing.partials.footer')

        @include('landing.partials.scripts')
        @stack('scripts')
    </body>
</html>
