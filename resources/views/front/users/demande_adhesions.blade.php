<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Adhésion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        * {
            padding: 0 !important;
        }

        html,
        body {
            height: 100%;
        }

        .bg-image {
            background: url("{{ asset('storage/front/build/images/deuil-cameroun.jpg') }}") center/cover no-repeat;
            min-height: 100vh;
            position: relative;
        }

        .logo-top-right {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 120px;
            z-index: 10;
        }

        .form-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
        }

        .form-box {
            width: 100%;
            max-width: 500px;
            padding: 2rem;
        }

        .form-control,
        .form-select {
            height: 50px;
            padding: 15px !important;
        }

        .btn {
            height: 50px;
            padding: 10px !important;
        }
    </style>
</head>

<body>

    @livewire('front.user.demande-adhesion')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
