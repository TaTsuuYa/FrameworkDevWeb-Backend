<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Mon site Laravel')</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #18324a;
        }

        header {
            background: #1e3a5f;
            color: white;
            padding: 18px 8%;
        }

        nav a {
            color: white;
            margin-right: 22px;
            text-decoration: none;
        }

        nav a:hover {
            text-decoration: underline;
        }

        main {
            max-width: 850px;
            margin: 36px auto;
            padding: 28px;
            background: white;
            border-radius: 12px;
        }

        .btn {
            display: inline-block;
            padding: 11px 16px;
            background: #1876a3;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        footer {
            text-align: center;
            color: #607080;
            padding: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
            background: white;
        }

        th,
        td {
            border: 1px solid #d7dfe8;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #1E3A5F;
            color: white;
        }

        tbody tr:nth-child(even) {
            background: #f2f6fa;
        }

        h1 {
            color: #1E3A5F;
        }

        .btn-danger {
            display: inline-block;
            padding: 8px 14px;
            background: #c0392b;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-danger:hover {
            background: #a22f23;
        }

        .btn-secondary {
            display: inline-block;
            padding: 8px 14px;
            background: #e8eef5;
            color: #1e3a5f;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-secondary:hover {
            background: #d7dfe8;
        }

        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(24, 50, 74, 0.55);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-overlay.active {
            display: flex;
        }

        /* Popup box */
        .modal {
            background: white;
            width: 100%;
            max-width: 420px;
            margin: 0 16px;
            padding: 28px;
            border-radius: 12px;
            border-top: 5px solid #c0392b;
            box-shadow: 0 10px 30px rgba(24, 50, 74, 0.25);
            animation: modal-in 0.2s ease-out;
        }

        .modal h2 {
            margin: 0 0 10px;
            color: #1e3a5f;
            font-size: 20px;
        }

        .modal p {
            margin: 0 0 24px;
            color: #607080;
            line-height: 1.5;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
        }

        .alert-success {
            background: #e6f4ea;
            color: #1e6b34;
            border: 1px solid #b7dfc3;
        }

        .alert-danger {
            background: #fdecea;
            color: #a22f23;
            border: 1px solid #f5c2bd;
        }

        @keyframes modal-in {
            from {
                opacity: 0;
                transform: translateY(-12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <header>
        <h2>Mon premier site Laravel</h2>
        <nav>
            <a href="{{ route('accueil') }}">Accueil</a>
            <a href="{{ route('services') }}">Services</a>
            <a href="{{ route('contact') }}">Contact</a>

            <a href="{{ route('fournisseurs') }}">Fournisseurs</a>
            <a href="{{ route('articles') }}">Articles</a>
            <a href="{{ route('clients') }}">Clients</a>
            <a href="{{ route('commandes') }}">Commandes</a>
        </nav>
    </header>
    <main>@yield('content')</main>
    <footer>TP02 Laravel — Site pédagogique</footer>
</body>

</html>