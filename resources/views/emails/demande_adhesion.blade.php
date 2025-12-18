<!DOCTYPE html>
<html>
    <head>
        <title>Demende d'adhesion</title>
    </head>
    <body>
        <h1>Demende d'adhesion</h1>
        <p>Une demande d'adhesion a ete recue.</p>
        <p>Voici les informations de la demande :</p>
        <ul>
            <li>Nom : {{ $user->name }}</li>
            <li>Prenom : {{ $user->prenom }}</li>
            <li>Structure : {{ $user->structure }}</li>
            <li>Date de naissance : {{ $user->date_naissance }}</li>
            <li>Email : {{ $user->email }}</li>
            <li>Indicatif : {{ $user->indicatif }}</li>
            <li>Telephone : {{ $user->telephone }}</li>
            <li>Ville : {{ $user->ville }}</li>
            <li>Quartier : {{ $user->quartier }}</li>
        </ul>
    </body>
</html>
