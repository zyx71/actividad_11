<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menus Project</title>
    <style>
        /* Estilos simples */
        nav ul {
            list-style-type: none;
            padding: 0;
        }
        nav ul li {
            display: inline-block;
            margin-right: 20px;
        }
        nav ul li a {
            text-decoration: none;
            color: black;
            font-weight: normal;
        }
        nav ul li a.active {
            font-weight: bold;
            color: blue;
        }
        footer {
            margin-top: 50px;
            border-top: 1px solid #ccc;
            padding: 10px;
            text-align: center;
            font-size: 14px;
            color: #666;
        }
        nav {
    background-color: #007BFF;
    padding: 15px;
    border-radius: 5px;
}

nav ul {
    list-style-type: none;
    padding: 0;
    margin: 0;
}

nav ul li {
    display: inline-block;
    margin-right: 20px;
}

nav ul li a {
    color: white;
    padding: 8px 15px;
    text-decoration: none;
    border-radius: 3px;
    transition: background-color 0.3s;
    font-weight: normal;
}

nav ul li a.active, nav ul li a:hover {
    background-color: #0056b3;
    font-weight: bold;
    color: #fff;
}

.content {
    max-width: 800px;
    margin: 30px auto;
    padding: 20px;
    background-color: #f9f9f9;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

footer {
    margin-top: 50px;
    padding: 15px;
    text-align: center;
    background-color: #007BFF;
    color: white;
    border-radius: 0 0 5px 5px;
    font-size: 14px;
    font-style: italic;
}

    </style>
</head>
<body>

    <nav>
        <ul>
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('photos') }}" class="{{ request()->routeIs('photos') ? 'active' : '' }}">Photos</a></li>
            <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
        </ul>
    </nav>

    <div class="content">
        @yield('content')
    </div>

    <footer>
        Realizado por: Josue Rodriguez Barrios - Matrícula AL03035827
    </footer>

</body>
</html>
