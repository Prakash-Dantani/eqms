<!DOCTYPE html>

<html>

<head>

    <meta charset="utf-8">

    <title>{{ $document->title }}</title>

    <style>
    body {

        font-family: DejaVu Sans, sans-serif;

        font-size: 14px;

        line-height: 1.7;

        color: #222;

    }

    table {

        width: 100%;

        border-collapse: collapse;

    }

    table td,
    table th {

        border: 1px solid #ccc;

        padding: 6px;

    }

    img {

        max-width: 100%;

        height: auto;

    }

    h1,
    h2,
    h3,
    h4,
    h5 {

        margin-bottom: 10px;

    }
    </style>

</head>

<body>

    <h2>{{ $document->title }}</h2>

    <hr>

    {!! $document->currentVersion->html_content !!}

</body>

</html>