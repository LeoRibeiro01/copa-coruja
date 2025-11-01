<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Copa Coruja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Fonte profissional -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link
  rel="stylesheet"
  href="https://horizon-tailwind-react-corporate-7s21b54hb-horizon-ui.vercel.app/static/css/main.d7f96858.css"
/>
    <style>
        body {
            background-color: #000;
            color: #FFD700;
            font-family: 'Poppins', sans-serif;
        }

        /* Navbar */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: linear-gradient(to bottom, #000000 85%, #1a1a1a);
            color: #FFD700;
            z-index: 1000;
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.8);
            transition: background 0.3s ease;
        }

        .navbar .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: #FFD700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-list {
            list-style: none;
            display: flex;
            gap: 24px;
            margin-left: auto;
        }

        .nav-list li a {
            color: #FFD700;
            font-weight: 500;
            font-size: 1rem;
            transition: 0.3s ease;
        }

        .nav-list li a:hover {
            opacity: 0.75;
            transform: translateY(-2px);
        }

        /* Mobile menu */
        .mobile-menu {
            display: none;
            cursor: pointer;
            flex-direction: column;
            gap: 6px;
        }

        .mobile-menu div {
            width: 28px;
            height: 3px;
            background: #FFD700;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        @media (max-width: 768px) {
            .nav-list {
                position: fixed;
                top: 0;
                right: 0;
                height: 100vh;
                width: 250px;
                background: linear-gradient(to bottom, #000000 90%, #1a1a1a);
                flex-direction: column;
                justify-content: center;
                align-items: center;
                transform: translateX(100%);
                transition: transform 0.4s ease;
            }

            .nav-list.active {
                transform: translateX(0);
                box-shadow: -5px 0 15px rgba(0, 0, 0, 0.8);
            }

            .nav-list li {
                margin: 18px 0;
            }

            .mobile-menu {
                display: flex;
            }
        }

        /* Animação do botão sanduíche */
        .mobile-menu.active .line1 {
            transform: rotate(-45deg) translate(-6px, 6px);
        }

        .mobile-menu.active .line2 {
            opacity: 0;
        }

        .mobile-menu.active .line3 {
            transform: rotate(45deg) translate(-5px, -6px);
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="/" class="logo">🦉 Copa Coruja</a>

    <!-- Desktop -->
    <ul class="nav-list hidden md:flex">
        <li><a href="#">Login</a></li>
        <li><a href="#">Sobre</a></li>
        <li><a href="#">Contato</a></li>
    </ul>



    <!-- Mobile Menu Icon -->
    <div class="mobile-menu md:hidden">
        <div class="line1"></div>
        <div class="line2"></div>
        <div class="line3"></div>
    </div>
</nav>

<main class="pt-20">
    @yield('content')
</main>

<script>
    const mobileMenu = document.querySelector('.mobile-menu');
    const navList = document.querySelector('.nav-list');

    mobileMenu.addEventListener('click', () => {
        navList.classList.toggle('active');
        mobileMenu.classList.toggle('active');
    });
</script>

</body>
</html>
