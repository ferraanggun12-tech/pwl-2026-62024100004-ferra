
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistem Informasi Klinik')</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
        }

        .layout-container {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 25px 30px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .main-content main {
            width: 100%;
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="layout-container">

        @include('partials.navbar')

        <div class="main-content">

            <main>
                @yield('content')
            </main>

            @include('partials.footer')

        </div>

    </div>

    @stack('scripts')

</body>
</html>
