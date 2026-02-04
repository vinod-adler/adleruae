<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <link rel="icon" type="image/png" href="{{ asset('images/png_logo.png') }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"/>
    <title>Adler Talent Admin</title>

    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>

    <!-- CSS -->
    <link href="{{ asset('assetss/css/bootstrap.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assetss/css/animate.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assetss/css/paper-dashboard.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assetss/css/datatables.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assetss/css/datatables.css') }}" rel="stylesheet"/>
    <link href="{{ asset('sidebar_assets/css/style.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assetss/css/custom.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assetss/css/font-awesome.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assetss/css/jquery.dataTables.min.css') }}" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('assetss/css/fontawesome-6.min/css/all.min.css') }}">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
</head>
<body>
<div class="wrapper d-flex align-items-stretch">
    @include('admin.layout.sidebar')

    <div class="main-panel flex-grow-1">
        @include('admin.layout.topbar')

        <!-- Content -->
        <div class="content p-4 p-md-5 pt-5">
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
    </div>
</div>

<!-- JS Scripts -->

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('sidebar_assets/js/main.js') }}"></script>
<script src="{{ asset('assetss/js/jquery.dataTables.min.js') }}"></script>

@yield('js')

</body>
</html>
