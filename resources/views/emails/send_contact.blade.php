<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $titre }}</title>
</head>

<body>
    <center>{{ $titre }}</center>
    <table>
        <tr>
            <th>Nom</th>
            <td>{!! $nom !!}</td>
        </tr>
        <tr>
            <th>Prenom</th>
            <td>{!! $prenom !!}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{!! $email !!}</td>
        </tr>
        {{-- <tr>
            <th>Téléphone</th>
            <td>{!! $telephone !!}</td>
        </tr> --}}
        <tr>
            <th>Objet</th>
            <td>{!! $objet !!}</td>
        </tr>
        <tr>
            <th>Message</th>
            <td>{!! $message !!}</td>
        </tr>
    </table>
</body>

</html>
