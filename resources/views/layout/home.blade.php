<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PP. Taman Baru</title>
    <link rel="icon" href="{{ asset('assets/img/putih.png') }}" type="image/png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/program_unggulan.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/galeri.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}">
</head>

<body>

    @include('components.navbar')

    @include('pages.hero')

    @include('pages.program_unggulan')

    @include('pages.galeri')

    @include('components.footer')


    <!-- JS -->
    <script src="{{ asset('assets/js/navbar.js') }}"></script>
    <script src="{{ asset('assets/js/galeri.js') }}"></script>
</body>

</html>
