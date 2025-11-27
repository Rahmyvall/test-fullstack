<!doctype html>
<html lang="en">

    <head>
        @include('layouts.header')
    </head>

    <body class="vertical dark">
        <div class="wrapper">

            {{-- TOP NAV / HEADER --}}
            @include('layouts.topnav')

            {{-- SIDEBAR --}}
            @include('layouts.sidebar')

            {{-- MAIN CONTENT --}}
            <main role="main" class="main-content">
                <div class="container-fluid">
                    @yield('content')
                </div>

                {{-- MODALS --}}
                @include('layouts.modals')
            </main>

        </div>

        {{-- FOOTER SCRIPTS --}}
        @include('layouts.footer')
    </body>

</html>
