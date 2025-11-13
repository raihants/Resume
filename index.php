<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rey's Resume</title>

  <!-- CSS Manual -->
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <!-- MENU BAR -->
  <nav class="navbar">
    <div class="container">
      <a class="navbar-brand" href="#">
        Raihan Taufik Suryana
      </a>

      <button class="navbar-toggler" type="button">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a href="#intro" class="nav-link">Introduction</a></li>
          <li class="nav-item"><a href="#about" class="nav-link">About Me</a></li>
          <li class="nav-item"><a href="#testimonials" class="nav-link">Reviews</a></li>
          <li class="nav-item"><a href="#contact" class="nav-link">Contact</a></li>
        </ul>

        <div class="nav-btn">
          <a href="#" class="custom-btn" download>Download CV</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- HERO -->
  <section class="hero" id="intro">
    <div class="container">
      <div class="row">
        <div class="hero-image">
          <img src="images/rey.png" alt="Foto Profil Raihan">
        </div>

        <div class="hero-text">
          <h1 class="hero-title">👋 Halo, saya Raihan</h1>
          <a href="mailto:raihantaufiksuryana@gmail.com" class="email-link">
            raihantaufiksuryana@gmail.com
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ABOUT -->
  <section class="about section-padding" id="about">
    <div class="container">
      <h3>Ini adalah ringkasan tentang saya</h3>

      <p>
        Saya adalah seorang mahasiswa yang saat ini menempuh pendidikan di Politeknik Manufaktur Negeri Bandung,
        di jurusan Automation Engineering, dengan program studi Teknologi Rekayasa Informatika Industri.
        Pilihan jurusan ini saya ambil karena ketertarikan saya terhadap teknologi otomasi dan sistem informasi industri,
        yang semakin berkembang pesat di era digital saat ini.
      </p>

      <p>
        Dalam proses perkuliahan, saya terlibat dalam berbagai proyek dan penugasan yang terkait dengan pengembangan perangkat lunak,
        termasuk pembuatan website. Salah satu tugas yang mendorong pembuatan website ini adalah mata kuliah Pemrograman WEB.
        Mata kuliah ini tidak hanya memberikan pengetahuan dasar dan lanjutan tentang pemrograman, tetapi juga melatih kemampuan saya
        dalam mengembangkan solusi berbasis web yang efektif dan efisien untuk kebutuhan industri maupun umum.
      </p>

      <ul class="profile-list">
        <li><strong>Nama Lengkap :</strong> Raihan Taufik Suryana</li>
        <li><strong>Tanggal Lahir :</strong> 05 Nopember 2005</li>
        <li><strong>Email :</strong> raihantaufiksuryana@gmail.com</li>
      </ul>

      <div class="about-row">
        <div>
          <h3>Histori Keluarga</h3>
          <p>
            Saya adalah anak sulung dari 2 bersaudara, adik saya masih bersekolah di Sekolah Menengah Pertama.
            Ibu saya seorang Guru Sekolah Dasar dan Ayah saya adalah seorang Pegawai IT, oleh karena itu saya berkeinginan untuk melampaui beliau.
          </p>
        </div>

        <div>
          <h3>Riwayat Pendidikan</h3>
          <p>
            Asal Sekolah saya SMKN 1 Cimahi jurusan Rekayasa Perangkat Lunak,
            alasan mengapa saya masuk ke program studi Teknologi Informatika Industri salah satunya adalah
            untuk melanjutkan jenjang pendidikan saya sebelumnya.
          </p>
        </div>

        <div>
          <h3>Pengalaman</h3>
          <p>
            Saya memiliki pengalaman PKL di PT Gudang Solusi Group, di mana saya berkolaborasi dalam pengembangan aplikasi pengelola proyek
            yang dirancang untuk mendukung para Project Manager. Selain itu, saya juga mengerjakan beberapa mini proyek,
            termasuk aplikasi laundry berbasis Flutter, aplikasi manajemen file untuk Android, serta aplikasi perpustakaan berbasis PHP.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- TESTIMONIAL -->
  <section class="testimonials section-padding" id="testimonials">
    <div class="container">
      <h3 class="text-center">What People Say</h3>
      <div class="testimonials-carousel">
        <!-- Isi komentar/testimoni bisa ditambahkan manual di sini -->
        <div class="testimonial-item">
          <p>“Raihan adalah sosok yang teliti dan pekerja keras.”</p>
          <h4>- Rekan Kuliah</h4>
        </div>
        <div class="testimonial-item">
          <p>“Sangat komunikatif dan kreatif dalam menyelesaikan proyek.”</p>
          <h4>- Dosen Pembimbing</h4>
        </div>
      </div>
    </div>
  </section>

  <!-- CONTACT -->
  <section class="contact section-padding" id="contact">
    <div class="container">
      <div class="contact-wrapper">

        <form action="#" method="post" class="contact-form">
          <label for="cf-name">Full Name</label>
          <input type="text" id="cf-name" name="cf-name" placeholder="Your Name" required>

          <label for="cf-email">Your Email</label>
          <input type="email" id="cf-email" name="cf-email" placeholder="Your Email" required>

          <label for="cf-message">Message</label>
          <textarea id="cf-message" name="cf-message" rows="5" placeholder="Your Message" required></textarea>

          <button type="submit">Send</button>
        </form>

        <div class="contact-info">
          <h3>Raihan Taufik</h3>
          <p class="mb-1">0812222573333</p>
          <p><a href="mailto:raihantaufiksuryana@gmail.com">raihantaufiksuryana@gmail.com</a></p>

          <ul class="social-links">
            <li><a href="https://fb.com/reytaufik" target="_blank">Facebook</a></li>
            <li><a href="https://instagram.com/reytaufik" target="_blank">Instagram</a></li>
          </ul>

          <p class="copyright-text">Copyright © 2024 Raihan Resume Page</p>
          <p>Design: <a href="https://www.tooplate.com" target="_blank">Tooplate</a></p>
        </div>
      </div>
    </div>
  </section>

  <script src="js/custom.js"></script>
</body>
</html>
