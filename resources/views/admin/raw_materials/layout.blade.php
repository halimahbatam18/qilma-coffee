<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | QILMA COFFEE</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f7f6f2;
            color: #26342d;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .header {
            background: #183d2b;
            color: white;
            padding: 22px 25px;
            border-radius: 12px;
            margin-bottom: 22px;
        }

        .header h2 {
            margin: 0 0 7px;
        }

        .header p {
            margin: 0;
            color: #dce7df;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0000000d;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        a, button {
            text-decoration: none;
            border: 0;
            cursor: pointer;
            font-size: 14px;
            border-radius: 7px;
            padding: 10px 15px;
        }

        .btn {
            background: #183d2b;
            color: white;
        }

        .btn-secondary {
            background: #e9eee9;
            color: #183d2b;
        }

        .btn-edit {
            background: #e8f0e9;
            color: #183d2b;
        }

        .btn-delete {
            background: #fbe9e7;
            color: #b3261e;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #eeeeea;
        }

        th {
            background: #f2f3ef;
            color: #526158;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .aman {
            background: #e2f4e8;
            color: #237443;
        }

        .menipis {
            background: #fff1d6;
            color: #986400;
        }

        .habis {
            background: #fde5e3;
            color: #b3261e;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d8ded8;
            border-radius: 7px;
            font-size: 14px;
        }

        .error {
            color: #b3261e;
            font-size: 13px;
            margin-top: 6px;
        }

        .success {
            background: #e2f4e8;
            color: #237443;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .actions {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }

        @media(max-width: 650px) {
            .panel {
                overflow-x: auto;
            }

            table {
                min-width: 600px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <h2>☕ QILMA COFFEE</h2>
            <p>Management System · Stok Bahan Baku</p>
        </div>

        @yield('content')

    </div>

</body>
</html>