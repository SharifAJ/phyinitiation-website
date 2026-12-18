<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $note->title }}</title>
    <style>
        body { color: #202044; font: 11pt/1.6 DejaVu Sans, sans-serif; }
        h1, h2, h3 { color: #202044; line-height: 1.25; }
        h1 { font-size: 24pt; }
        h2 { margin-top: 24pt; font-size: 16pt; }
        p, li { color: #393953; }
        .meta { color: #675aa5; font-size: 9pt; font-weight: bold; text-transform: uppercase; }
        code { color: #202044; }
    </style>
</head>
<body>
    <p class="meta">{{ $note->grade === 'entrance' ? 'JEE · NEET' : 'Class '.$note->grade }} · {{ config('academy.name') }}</p>
    <h1>{{ $note->title }}</h1>
    <p>{{ $note->summary }}</p>
    <hr>
    {!! $bodyHtml !!}
</body>
</html>
