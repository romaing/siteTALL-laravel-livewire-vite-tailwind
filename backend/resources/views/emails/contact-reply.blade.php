<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $subject }}</title>
</head>
<body>
    <p>{{ $body }}</p>

    <hr>

    <p><strong>Message original :</strong></p>
    <p><strong>De :</strong> {{ $originalMessage->nom }} ({{ $originalMessage->email }})</p>
    <p><strong>Sujet :</strong> {{ $originalMessage->sujet }}</p>
    <p><strong>Message :</strong></p>
    <p>{{ $originalMessage->message }}</p>
</body>
</html>