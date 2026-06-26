<?php

include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM profile LIMIT 1");

$row = mysqli_fetch_assoc($data);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Portofolio <?= $row['nama']; ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <nav>

        <div class="logo">
            Portofolio
        </div>

        <div class="menu">
            <a href="#tentang">Tentang</a>
            <a href="#pendidikan">Pendidikan</a>
            <a href="#skill">Skill</a>
            <a href="#proyek">Proyek</a>
            <a href="#kontak">Kontak</a>
        </div>

    </nav>

    <section class="hero">

        <div class="hero-image">

            <img src="foto.jpg" alt="Foto Profil">

        </div>

        <div class="hero-content">

            <span class="badge">
                Mahasiswa Informatika
            </span>

            <h1><?= $row['nama']; ?></h1>

            <h2><?= $row['jurusan']; ?></h2>

            <p>
                Selamat datang di website portofolio saya.
                Saya memiliki minat pada bidang Web Development,
                Artificial Intelligence, dan Teknologi Informasi.
            </p>

            <a href="#kontak" class="btn">
                Hubungi Saya
            </a>

        </div>

    </section>

    <main class="container">

        <section id="tentang" class="card">

            <h2>Tentang Saya</h2>

            <p>
                <?= $row['tentang']; ?>
            </p>

        </section>

        <div class="grid">

            <section id="pendidikan" class="card">

                <h2>Pendidikan</h2>

                <p>
                    <?= nl2br($row['pendidikan']); ?>
                </p>

            </section>

            <section id="skill" class="card">

                <h2>Skill</h2>

                <div class="skill">

                    <span>HTML</span>

                    <div class="bar">
                        <div class="fill html"></div>
                    </div>

                </div>

                <div class="skill">

                    <span>CSS</span>

                    <div class="bar">
                        <div class="fill css"></div>
                    </div>

                </div>

                <div class="skill">

                    <span>PHP</span>

                    <div class="bar">
                        <div class="fill php"></div>
                    </div>

                </div>

                <div class="skill">

                    <span>MySQL</span>

                    <div class="bar">
                        <div class="fill mysql"></div>
                    </div>

                </div>

                <div class="skill">

                    <span>Java</span>

                    <div class="bar">
                        <div class="fill java"></div>
                    </div>

                </div>

            </section>

        </div>

        <section id="proyek" class="card">

            <h2>Proyek</h2>

            <div class="project">

    <h3>AllMeat AI</h3>

    <p>
        <?= $row['proyek']; ?>
    </p>

    <br>

    <a href="<?= $row['link_proyek']; ?>" 
       target="_blank" 
       class="project-btn">

       Lihat Proyek →

    </a>

</div>

        </section>

        <section id="kontak" class="card">

            <h2>Kontak</h2>

            <p><strong>Email :</strong> <?= $row['email']; ?></p>

            <p><strong>Instagram :</strong> <?= $row['instagram']; ?></p>

        </section>

    </main>

    <footer>

        © 2026 <?= $row['nama']; ?>. All Rights Reserved.

    </footer>

</body>

</html>