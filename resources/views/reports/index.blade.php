<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reports | CC Team Performance</title>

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

        button {
            margin-right: 10px;
            padding: 12px 20px;
            border: 0;
            border-radius: 8px;
            background: #1688ed;
            color: white;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="page">

    <a class="back" href="{{ route('dashboard') }}">
        ← Back to Dashboard
    </a>

    <h1>Reports</h1>

    <p class="subtitle">
        Generate performance reports for higher authority.
    </p>

    <div class="box">

        <h2>Report Generator</h2>

        <p>
            Reports will use the selected academic year,
            month, CC team and counsellor filters.
        </p>

        <button type="button">
            Download PDF
        </button>

        <button type="button">
            Download Excel
        </button>

    </div>

</div>

</body>
</html>