<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

        <!-- Styles -->
        <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">

        <link rel="stylesheet" href="{{ asset('css/app.css') }}">

        {{-- Yambahan --}}
        <link rel="stylesheet" href={{asset("dist/css/datatables.min.css")}}>
        <link rel="stylesheet" href={{asset("dist/css/dropzone.min.css")}}>
        {{-- <link href="https://cdnjs.cloudflare.com/ajax/libs/air-datepicker/2.2.3/css/datepicker.css" rel="stylesheet" /> --}}
        <link rel="stylesheet" href="{{ asset('air-datepicker/dist/css/datepicker.min.css') }}">
        <link rel="stylesheet" href={{asset("dist/css/select2.min.css")}}>

        <!-- Scripts -->
        <script src="{{ asset('js/app.js') }}" defer></script>
        <script src="{{asset('js/bootstrap.min.js')}}"></script>
        @stack('css')
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
            <div class="col">

            </div>
            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
    <script src={{asset("plugins/jquery/jquery.min.js")}}></script>
    @stack('js')
</html>
