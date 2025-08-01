<?= $this->extend('layouts/layout'); ?>

<?= $this->section('content'); ?>

<!-- Label (bisa digunakan untuk penanda atau watermark) -->
<div class="file-label" style="top: 0; left: 0;">-</div>

<!-- About Me Section -->
<div class="container">
    <div class="main mt-5">

        <!-- About -->
        <div class="about">
            <h1>About Me</h1>
            <p>
                Nama saya Haydar Fahri Alaudin, mahasiswa Fakultas Teknologi Industri, Jurusan Teknik Informatika.
                Saya sangat tertarik dengan desain teknologi dan pengembangan perangkat lunak. Saat ini, saya sedang fokus pada pembelajaran web development dan pemrograman.
            </p>
        </div>

        <!-- Experience -->
        <div class="experience mt-5">
            <h2>Experience</h2>
            <table border="1" cellpadding="10" cellspacing="0" style="width: 100%;">
                <tr>
                    <th>Anggota Robotik</th>
                    <th>Frontend Developer</th>
                </tr>
                <tr>
                    <td>
                        <strong>2023</strong><br>
                        Universitas<br>
                        Berpartisipasi dalam pengembangan robot hexapod untuk Kontes Robot Indonesia (KRI).
                    </td>
                    <td>
                        <strong>2024</strong><br>
                        <br>
                        Mengembangkan antarmuka website responsif menggunakan HTML, CSS, dan JavaScript.
                    </td>
                </tr>
                <tr>
                    <th>UI/UX Designer</th>
                    <th>Machine Learning Enthusiast</th>
                </tr>
                <tr>
                    <td>
                        <strong>2024</strong><br>
                        <br>
                        Mendesain tampilan aplikasi dengan Figma untuk meningkatkan pengalaman pengguna.
                    </td>
                    <td>
                        <strong>2025</strong><br>
                        Project Pribadi<br>
                        Membangun model AI sederhana menggunakan Python dan TensorFlow.
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>

<!-- Navbar & Dropdown Toggle Script -->
<script>
    const toggler = document.getElementById('navbarToggler');
    const navbarMenu = document.getElementById('navbarMenu');
    const sosmedToggle = document.getElementById('toggleSosmed');
    const sosmedDropdown = document.getElementById('sosmedDropdown');

    if (toggler) {
        toggler.addEventListener('click', () => {
            navbarMenu.classList.toggle('active');
        });
    }

    if (sosmedToggle && sosmedDropdown) {
        sosmedToggle.addEventListener('click', function (e) {
            e.preventDefault();
            sosmedDropdown.classList.toggle('show');
        });
    }
</script>

<?= $this->endSection(); ?>
