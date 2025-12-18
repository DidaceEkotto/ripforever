<!DOCTYPE html>
<html>

<head>
    <title>Compte marchand valider avec succès</title>
</head>

<body>
    <h1>Compte marchand valider avec succès</h1>
    <p>Cher {{ $user->name }},</p>
    <p>Le compte marchand {{ $user->name }} a été validé avec succès.</p>
    <p>Vous identifiant de connexion sont : </p>
    <p>Identifiant : {{ $user->telephone }}</p>
    <p>Mot de passe : 000000 (six zero)</p>
    <p>N'oublier pas de mettre a jour votre mot de passe</p>
    <p>Cordialement</p>
</body>

</html>
