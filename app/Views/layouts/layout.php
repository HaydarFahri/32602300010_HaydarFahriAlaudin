<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Haydar Portfolio</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-brand">
            <span>Welcome</span>
        </div>

        <div class="navbar-page" id="navbarMenu">
            <ul>
                <li><a href="/">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#portfolio">Portfolio</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>

        <div class="navbar-sosmed">
            <ul>
                <li><a href="https://linkedin.com/in/haydar" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                <li><a href="https://instagram.com/haydar" target="_blank"><i class="fab fa-instagram"></i></a></li>
                <li><a href="https://facebook.com/haydar" target="_blank"><i class="fab fa-facebook"></i></a></li>
                <li><a href="https://wa.me/628123456789" target="_blank"><i class="fab fa-whatsapp"></i></a></li>
            </ul>
        </div>

        <!-- Burger button for mobile -->
        <button id="navbarToggler" class="burger-btn">
            <i class="fas fa-bars"></i>
        </button>
    </nav>

    <!-- Banner -->
    <section class="banner">
        <div class="banner-text">
            <h1>Haydar Fahri Alaudin</h1>
            <p>Mahasiswa Fakultas Teknologi Industri, Jurusan Teknik Informatika</p>
            <p>NIM: 32602300010</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container">
        <?= $this->renderSection('content'); ?>
    </div>

    <!-- JavaScript for Navbar Toggler -->
    <script>
        const toggler = document.getElementById('navbarToggler');
        const menu = document.getElementById('navbarMenu');

        if (toggler && menu) {
            toggler.addEventListener('click', () => {
                menu.classList.toggle('active');
            });
        }
    </script>

</body>
</html>
