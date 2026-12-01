<!doctype html>
<html lang="en">
<body style="font-family:Arial,sans-serif;color:#182b40;line-height:1.5">
    <h2>ODF document deadline notice</h2>
    <p>Hello {{ $recipientName }},</p>
    <p>{{ $messageText }}</p>
    <p><strong>Document:</strong> {{ $documentCode }}</p>
    <p><strong>Deadline:</strong> {{ $deadline }}</p>
    <p><a href="{{ $documentUrl }}">Open document</a></p>
</body>
</html>
