<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title : '' }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap CSS -->
    <link href="{{ asset('storage/app/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('storage/app/css/custom.css') }}" rel="stylesheet">
    <link href="{{ asset('storage/app/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('storage/app/css/my_style.css') }}" rel="stylesheet">

    <!-- Font Awesome (updated to 6.5.1) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap"
        rel="stylesheet">
    <!-- HTML5 Shim and Respond.js for IE8 -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

    <style>
        .headernav {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: #fff;
            padding: 5px 0;
        }

        .col-lg-4.col-md-4 {
            position: sticky;
            top: 80px;
            height: calc(100vh - 100px);
            overflow-y: auto;
            transition: top 0.3s ease;
        }

        .content {
            padding-top: 5px;
        }

        .post {
            margin-bottom: 10px;
        }

        .sidebarblock {
            padding: 10px 15px;
        }

        footer {
            padding: 10px 0;
            margin-top: 10px;
        }

        .form-control,
        .form-control-range {
            padding: 5px 10px;
        }

        .btn {
            padding: 5px 10px;
        }

        /* Style for custom switch */
        .switch {
            position: relative;
            display: inline-block;
            width: 40px;
            height: 20px;
            vertical-align: middle;
            margin-right: 10px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: 0.4s;
            border-radius: 20px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 2px;
            bottom: 2px;
            background-color: white;
            transition: 0.4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: #2196F3;
        }

        input:checked+.slider:before {
            transform: translateX(20px);
        }

        .flag-img {
            width: 50px;
            height: 50px;
            vertical-align: middle;
            margin-right: 5px;
        }

        .flag-option label {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        /* Filter button and sidebar toggle */
        #toggleFilter {
            margin: 10px 15px;
        }

        #filterSidebar {
            transition: all 0.3s ease-in-out;
        }

        .button-container {
            margin-top: 20px !important;
            margin-left: 5px !important;
            margin-right: 5px !important;
            align-items: center;

        }

        .button_mobile_hide {
            display: none !important;
        }

        .button_mobile {
            display: block;
            width: 100%;
            padding: 10px 15px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 600;
            margin-top: 30px;
            margin-bottom: 10px;
            text-decoration: none !important;
            /* espace entre les deux */
        }

        .button_mobile.primary {
            background-color: #337ab7;
            /* Bootstrap primary */
            color: white;
            border: none;
        }

        .button_mobile.primary:hover {
            background-color: #286090;
        }

        .button_mobile.secondary {
            background-color: white;
            color: #337ab7;
            border: 1px solid #ccc;
        }

        /* fin des buttons mobile */

        .button {
            display: block;
            width: 100%;
            padding: 20px 25px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 600;
            margin-bottom: 10px;
            text-decoration: none !important;
            /* espace entre les deux */
        }

        .button.primary {
            background-color: #337ab7;
            /* Bootstrap primary */
            color: white;
            border: none;
        }

        .button.primary:hover {
            background-color: #286090;
        }

        .button.secondary {
            background-color: white;
            color: #337ab7;
            border: 1px solid #ccc;
        }

        .button.secondary:hover {
            background-color: #f7f7f7;
            border-color: #999;
            color: #23527c;
        }


        @media (max-width: 991px) {
            #filterSidebar {
                position: fixed;
                top: 0;
                right: 0;
                width: 300px;
                height: 100vh;
                background: #fff;
                z-index: 1001;
                /* Higher than headernav */
                transform: translateX(100%);
                opacity: 0;
                overflow-y: auto;
            }

            #filterSidebar.active {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @media (min-width: 992px) {
            #toggleFilter {
                display: none;
            }


        }

        @media (max-width: 768px) {
            .button_mobile_hide {
                display: block !important;
            }

            .postinfo {
                display: none !important;
            }
        }

        @media (max-width: 668px) {
            .button_mobile_hide {
                display: block !important;
            }

            .postinfo {
                display: none !important;
            }
        }

        @media (max-width: 568px) {
            .button_mobile_hide {
                display: block !important;
            }

            .postinfo {
                display: none !important;
            }
        }
    </style>
    @stack('tailwindscss')
    @livewireStyles
</head>

<body>
    <div class="container-fluid">
        @yield('container')
    </div>

    <!-- jQuery -->
    <script src="{{ asset('storage/app/js/jquery.js') }}"></script>
    <!-- Bootstrap JS -->
    <script src="{{ asset('storage/app/js/bootstrap.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Adjust sidebar height on desktop
            function adjustSidebar() {
                const headerHeight = $('.headernav').outerHeight();
                const windowHeight = $(window).height();
                $('.col-lg-4.col-md-4').css('height', `${windowHeight - headerHeight - 20}px`);
            }

            // Initial adjustment
            adjustSidebar();

            // Adjust on resize
            $(window).resize(adjustSidebar);

            // Toggle filter sidebar on mobile/tablet
            $('#toggleFilter').click(function() {
                $('#filterSidebar').toggleClass('active');
            });
        });
    </script>
    @livewireScripts
</body>

</html>
