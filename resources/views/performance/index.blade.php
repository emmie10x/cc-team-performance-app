<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Performance | CC Team Performance</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #07111f;
            color: white;
        }

        .page {
            min-height: 100vh;
            padding: 45px;
        }

        .back {
            color: #62adff;
            text-decoration: none;
            font-size: 14px;
        }

        h1 {
            margin-top: 28px;
            font-size: 34px;
        }

        .subtitle {
            color: #8493a7;
        }

        .box {
            margin-top: 35px;
            padding: 40px;
            background: #0c1b2d;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 18px;
        }

        .box p {
            color: #8493a7;
        }
    </style>
</head>

<body>

<div class="page">

    <a class="back" href="{{ route('dashboard') }}">
        ← Back to Dashboard
    </a>

    <h1>Performance</h1>

    <p class="subtitle">
        Detailed CC team performance analysis.
    </p>

    <div class="box">
        <h2>Performance Analytics</h2>

        <p>
            Daily, weekly, monthly and academic-year
            performance analysis will appear here.
        </p>
    </div>

</div>



    @auth
        @include('notes.widget')
    @endauth

</body>
</html><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Performance | CC Team Performance</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #07111f;
            color: white;
        }

        .page {
            min-height: 100vh;
            padding: 45px;
        }

        .back {
            color: #62adff;
            text-decoration: none;
            font-size: 14px;
        }

        h1 {
            margin-top: 28px;
            font-size: 34px;
        }

        .subtitle {
            color: #8493a7;
        }

        .box {
            margin-top: 35px;
            padding: 40px;
            background: #0c1b2d;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 18px;
        }

        .box p {
            color: #8493a7;
        }
    </style>
</head>

<body>

<div class="page">

    <a class="back" href="{{ route('dashboard') }}">
        ← Back to Dashboard
    </a>

    <h1>Performance</h1>

    <p class="subtitle">
        Detailed CC team performance analysis.
    </p>

    <div class="box">
        <h2>Performance Analytics</h2>

        <p>
            Daily, weekly, monthly and academic-year
            performance analysis will appear here.
        </p>
    </div>

</div>



    @auth
        @include('notes.widget')
    @endauth

</body>
</html>