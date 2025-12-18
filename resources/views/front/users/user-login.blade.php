<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion</title>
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

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
        }

        .login-form {
            width: 100%;
            max-width: 500px;
            padding: 2rem;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row g-0">
            <!-- Colonne image -->
            <div class="col-md-6 d-none d-md-block bg-image">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2f/Logo_de_la_R%C3%A9publique_du_Cameroun.svg/1200px-Logo_de_la_R%C3%A9publique_du_Cameroun.svg.png"
                    alt="Logo" class="logo-top-right">
            </div>

            <!-- Colonne formulaire -->
            <div class="col-md-6 login-container">
                @livewire('front.user.user-login')

            </div>
        </div>
    </div>

    <script>
        const toggleBtn = document.getElementById('togglePwd');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        toggleBtn.addEventListener('click', () => {
            // bascule le type
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            // change l’icône
            eyeIcon.classList.toggle('bi-eye');
            eyeIcon.classList.toggle('bi-eye-slash');
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
