<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Praktikum 11 - Autentikasi Pengguna</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f4f4;
            color: #333;
        }

        header {
            background: #263746;
            color: white;
            padding: 18px 25px;
        }

        .layout {
            display: flex;
            min-height: 75vh;
        }

        nav {
            width: 190px;
            padding: 20px;
            background: #e3e8ed;
        }

        nav a {
            display: block;
            margin-bottom: 15px;
            color: #263746;
            text-decoration: none;
        }

        main {
            flex: 1;
            padding: 25px;
            background: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 9px;
        }

        th {
            background: #e3e8ed;
        }

        input, select, textarea {
            padding: 8px;
        }

        button, .tombol {
            display: inline-block;
            padding: 8px 12px;
            background: #263746;
            color: white;
            border: 0;
            text-decoration: none;
            cursor: pointer;
        }

        footer {
            padding: 15px;
            text-align: center;
            background: #263746;
            color: white;
        }
    </style>
</head>

<body>

<header>
    <h1>Aplikasi CRUD Barang dan Autentikasi - Praktikum 11</h1>
</header>

<div class="layout">
    <?php include __DIR__ . "/sidebar.php"; ?>

    <main>