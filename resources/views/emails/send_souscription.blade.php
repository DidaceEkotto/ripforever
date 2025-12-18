<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $titre }}</title>
</head>

<body>
    <center>Démo</center>
    <table>
        <tr>
            <th>Nom</th>
            <td>{!! $nom !!}</td>
        </tr>
        <tr>
            <th>Banque</th>
            <td>{!! $banque !!}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{!! $email !!}</td>
        </tr>
        <tr>
            <th>Téléphone</th>
            <td>{!! $telephone !!}</td>
        </tr>
        <tr>
            <th>Localisation</th>
            <td>{!! $localisation !!}</td>
        </tr>
        <tr>
            <th>Type de produit</th>
            <td>{!! $type_produit !!}</td>
        </tr>
    </table>
</body>

</html>
