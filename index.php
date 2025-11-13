<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="en">
<head>

     <title>Rey's Resume</title>

     <meta charset="UTF-8">
     <meta http-equiv="X-UA-Compatible" content="IE=Edge">
     <meta name="description" content="">
     <meta name="keywords" content="">
     <meta name="author" content="Tooplate">
     <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

     <link rel="stylesheet" href="css/bootstrap.min.css">
     <link rel="stylesheet" href="css/all.min.css">
     <link rel="stylesheet" href="css/owl.carousel.min.css">
     <link rel="stylesheet" href="css/owl.theme.default.min.css">

     <!-- MAIN CSS -->
     <link rel="stylesheet" href="css/tooplate-ben-resume-style.css">

</head>

<body data-spy="scroll" data-target="#navbarNav" data-offset="50">

    <!-- MENU BAR -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <a class="navbar-brand" href="#">
                Raihan Taufik Suryana
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a href="#intro" class="nav-link smoothScroll">Introduction</a>
                    </li>

                    <li class="nav-item">
                        <a href="#about" class="nav-link smoothScroll">About Me</a>
                    </li>

                    <li class="nav-item">
                        <a href="#testimonials" class="nav-link smoothScroll">Reviews</a>
                    </li>

                    <li class="nav-item">
                        <a href="#contact" class="nav-link smoothScroll">Contact</a>
                    </li>
                </ul>

                <div class="mt-lg-0 mt-3 mb-4 mb-lg-0">
                    <a href="#" class="custom-btn btn" download>Download CV</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero d-flex flex-column justify-content-center align-items-center" id="intro">

         <div class="container">
            <div class="row">

                  <div class="mx-auto col-lg-5 col-md-5 col-10">
                      <img src="images/rey.png" class="img-fluid" alt="Ben Resume HTML Template">
                  </div>

                   <div class="d-flex flex-column justify-content-center align-items-center col-lg-7 col-md-7 col-12">
                        <div class="hero-text">

                            <h1 class="hero-title">👋 Halo, saya Raihan</h1>

                            <a href="mailto:raihantaufiksuryana@gmail.com" class="email-link">
                                raihantaufiksuryana@gmail.com
                            </a>
                          
                        </div>
                    </div>

            </div>
        </div>
    </section>

    <section class="about section-padding" id="about">
        <div class="container">
            <div class="row">

                <div class="col-lg-6 col-md-6 col-12">
                    <h3 class="mb-4">Ini adalah ringkasan tentang saya</h3>

                    <p>Saya adalah seorang mahasiswa yang saat ini menempuh pendidikan di Politeknik Manufaktur Negeri Bandung, di jurusan Automation Engineering, dengan program studi Teknologi Rekayasa Informatika Industri. Pilihan jurusan ini saya ambil karena ketertarikan saya terhadap teknologi otomasi dan sistem informasi industri, yang semakin berkembang pesat di era digital saat ini.</p>

                    <p>Dalam proses perkuliahan, saya terlibat dalam berbagai proyek dan penugasan yang terkait dengan pengembangan perangkat lunak, termasuk pembuatan website. Salah satu tugas yang mendorong pembuatan website ini adalah mata kuliah Pemrograman WEB. Mata kuliah ini tidak hanya memberikan pengetahuan dasar dan lanjutan tentang pemrograman, tetapi juga melatih kemampuan saya dalam mengembangkan solusi berbasis web yang efektif dan efisien untuk kebutuhan industri maupun umum.</p>

                    <ul class="mt-4 mb-5 mb-lg-0 profile-list list-unstyled">
                        <li><strong>Nama Lengkap :</strong> Raihan Taufik Suryana </li>

                        <li><strong>Tanggal Lahir :</strong> 05 Nopember 2005</li>

                        <li><strong>Email :</strong> raihantaufiksuryana@gmail.com</li>
                    </ul>
                </div>

                <div class="col-lg-5 mx-auto col-md-6 col-12">
                    <img src="images/poto2.jpg" class="about-image img-fluid" alt="Ben's Resume HTML Template">
                </div>

            </div>
            <div class="row about-third">
                <div class="col-lg-4 col-md-4 col-12">
                <h3>Histori Keluarga</h3>
                <p>Saya adalah anak sulung dari 2 bersaudara, adik saya masih bersekolah di Sekolah Menengah Pertama. Ibu saya seorang Guru Sekolah Dasar dan Ayah saya adalah seorang Pegawai IT, oleh karena itu saya berkeinginan untuk melampaui beliau </p>
                </div>
                <div class="col-lg-4 col-md-4 col-12">
                <h3>Riwayat Pendidikan</h3>
                <p>Asal Sekolah saya SMKN 1 Cimahi jurusan Rekayasa Perangkat Lunak, alasan mengapa saya masuk ke program studi Teknologi Informatika Industri salah satunya adalah untuk melanjutkan jenajnag pendidikan saya sebelumnya</p>
                </div>
                <div class="col-lg-4 col-md-4 col-12">
                <h3>Pengalaman</h3>
                <p>Saya memiliki pengalaman PKL di PT Gudang Solusi Group, di mana saya berkolaborasi dalam pengembangan aplikasi pengelola proyek yang dirancang untuk mendukung para Project Manager. Selain itu, saya juga mengerjakan beberapa mini proyek, termasuk aplikasi laundry berbasis Flutter, aplikasi manajemen file untuk Android, serta aplikasi perpustakaan berbasis PHP.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIAL -->
    <section class="testimonials section-padding" id="testimonials">
      <div class="container">
          <div class="row">
              <div class="col-12">
                  <h3 class="mb-5 text-center">What People Say</h3>
                  <div class="owl-carousel owl-theme" id="testimonials-carousel">
                    <?php include './model/fetch_message.php'; ?>                    
                  </div>
              </div>
          </div>
      </div>
  </section>

     <section class="contact section-padding pt-0" id="contact">
      <div class="container">
        <div class="row">

          <div class="col-lg-6 col-md-6 col-12">
            <form action="./model/contact.php" method="post" class="contact-form webform" role="form">
              <div class="form-group d-flex flex-column-reverse">
                  <input type="text" class="form-control" name="cf-name" id="cf-name" placeholder="Your Name" required>
                  <label for="cf-name" class="webform-label">Full Name</label>
              </div>
          
              <div class="form-group d-flex flex-column-reverse">
                  <input type="email" class="form-control" name="cf-email" id="cf-email" placeholder="Your Email" required>
                  <label for="cf-email" class="webform-label">Your Email</label>
              </div>
          
              <div class="form-group d-flex flex-column-reverse">
                  <textarea class="form-control" rows="5" name="cf-message" id="cf-message" placeholder="Your Message" required></textarea>
                  <label for="cf-message" class="webform-label">Message</label>
              </div>
          
              <button type="submit" class="form-control" id="submit-button" name="submit">Send</button>
          </form>
          
          </div>

            <div class="mx-auto col-lg-4 col-md-6 col-12">
                <h3 class="my-4 pt-4 pt-lg-0">Raihan Taufik</h3>

                <p class="mb-1">0812222573333</p>

                <p>
                    <a href="#">
                        raihantaufiksuryana@gmail.com
                    <i class="fas fa-arrow-right custom-icon"></i>
                    </a>
                </p>

                <ul class="social-links mt-2">
                    <li><a href="https://fb.com/reytaufik" rel="noopener" class="fab fa-facebook"></a></li>
                    <li><a href="#" rel="https://instagram.com/reytaufik" class="fab fa-instagram"></a></li>
                </ul>
                
              <p class="copyright-text mt-5 pt-3">Copyright &copy; 2024 Raihan Resume Page</p>
                
                <p>Design: <a href="https://www.tooplate.com" title="free HTML templates" target="_blank">Tooplate</a></p>
            </div>

        </div>
      </div>
    </section>
     <!-- SCRIPTS -->
     <script src="js/jquery.min.js"></script>
     <script src="js/bootstrap.min.js"></script>
     <script src="js/smoothscroll.js"></script>
     <script src="js/owl.carousel.min.js"></script>
     <script src="js/custom.js"></script>

</body>
</html>
