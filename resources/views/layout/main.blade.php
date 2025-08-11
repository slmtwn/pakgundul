<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" href="../assets/img/favicon/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="../assets/img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../assets/img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/img/favicon/favicon-16x16.png">
    <link rel="manifest" href="../assets/img/favicon/site.webmanifest">
    <title>
        Pemerintah Kabupaten Gunungkidul
    </title>
    @include('layout.partial.link')
</head>

<body class="g-sidenav-show  bg-gray-100">
    <!-- sidenav  -->

@include('layout.partial.header')

@yield('content')

@include('layout.partial.footer')
</main>
</body>

</html>
