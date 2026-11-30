<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Student Management System')</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
        }

        nav {
            background: #263445;
            padding: 18px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        nav a {
            color: white;
            text-decoration: none;
        }

        nav a:hover {
            text-decoration: underline;
        }

        nav form {
            margin: 0;
        }

        nav button {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 14px;
            cursor: pointer;
            border-radius: 4px;
        }

        main {
            padding: 30px;
            min-height: 70vh;
        }

        footer {
            background: #263445;
            color: white;
            text-align: center;
            padding: 15px;
        }

        h1 {
            color: #263445;
        }
    </style>
</head>

<body>

    {{-- Navbar --}}
    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

</body>
</html>
