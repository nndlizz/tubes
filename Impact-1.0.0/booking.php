<?php
session_start();

// var_dump($_SESSION);
// die;

require "../function.php";

// cek login
if (!isset($_SESSION['login_penghuni']) || !isset($_SESSION['id_penghuni'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: login.php");
    exit;
}

// ambil id kamar (GET dari link / POST dari form)
$id_kamar = $_GET['id'] ?? $_POST['id_kamar'] ?? null;

if (!$id_kamar) {
    echo "<script>
        alert('Kamar tidak valid!');
        window.location.href = 'index.php';
    </script>";
    exit;
}

// query ambil kamar
$kamar = query("SELECT * FROM kamar WHERE id = $id_kamar");

if (!$kamar) {
    echo "<script>
        alert('Kamar tidak ditemukan!');
        window.location.href = 'index.php';
    </script>";
    exit;
}

$kamar = $kamar[0];

// PROSES BOOKING
if (isset($_POST['tombol_booking'])) {

    if (booking($_POST) > 0) {
        echo "<script>
            alert('Booking berhasil!');
            window.location.href = 'index.php';
        </script>";
    } else {
        echo "<script>
            alert('Booking gagal!');
            window.location.href = 'index.php';
        </script>";
    }
}


?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>KamZone Area</title>
    <meta name="description" content="" />
    <meta name="keywords" content="" />

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon" />
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon" />

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet"
    />

    <!-- Vendor CSS Files -->
    <link
      href="assets/vendor/bootstrap/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      href="assets/vendor/bootstrap-icons/bootstrap-icons.css"
      rel="stylesheet"
    />
    <link href="assets/vendor/aos/aos.css" rel="stylesheet" />
    <link
      href="assets/vendor/glightbox/css/glightbox.min.css"
      rel="stylesheet"
    />
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet" />

    <!-- Main CSS File -->
    <link href="assets/css/main.css" rel="stylesheet" />

    <!-- =======================================================
  * Template Name: Impact
  * Template URL: https://bootstrapmade.com/impact-bootstrap-business-website-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
  </head>

  <body class="index-page">
    <header id="header" class="header fixed-top">
      <div class="topbar d-flex align-items-center">
        <div
          class="container d-flex justify-content-center justify-content-md-between"
        >
          <div class="contact-info d-flex align-items-center">
            <i class="bi bi-envelope d-flex align-items-center"
              ><a href="mailto:contact@example.com">kamzone@gmail.com</a></i
            >
            <i class="bi bi-phone d-flex align-items-center ms-4"
              ><span>+62 89512345678</span></i
            >
          </div>
           <a class="nav-link d-flex align-items-center" data-bs-toggle="dropdown" href="#" role="button">
                  <!-- Icon profil default -->
                  <i class="bi bi-person-circle fs-4 me-2"></i>
                  <!-- Username tampil di kanan icon -->
                   <p>Hi!</p>
                  <!-- <span class="fw-bold">
                      <?= htmlspecialchars($_SESSION['username']); ?>
                  </span> -->
              </a>
        </div>
      </div>
      <!-- End Top Bar -->

      <div class="branding d-flex align-items-cente">
        <div
          class="container position-relative d-flex align-items-center justify-content-between"
        >
          <a href="index.html" class="logo d-flex align-items-center">
            <!-- Uncomment the line below if you also wish to use an image logo -->
            <!-- <img src="assets/img/logo.png" alt=""> -->
            <h1 class="sitename">KamZone</h1>
            <span>.</span>
          </a>

          <nav id="navmenu" class="navmenu">
            <ul>
              <li><a href="index.php">Home</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
          </nav>
        </div>
      </div>
    </header>

    <!-- ====================================================================================== -->
                                        <!--  MAIN SECTION -->
    <!-- ====================================================================================== -->

    <!--begin::App Main-->
    <main id="main">
        <section class="section">
            <div class="container" data-aos="fade-up">
            <div class="row justify-content-center">
                <div class="col-lg-6 m-5">

                <h3 class="mb-4 mt-5 text-center">Form Booking</h3>

                <form method="post" action="booking.php?id=<?= $kamar['id']; ?>">
                    <input type="hidden" name="id_kamar" value="<?= $kamar['id']; ?>">

                    <div class="mb-3">
                    <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
                    </div>

                    <div class="mb-3">
                    <input type="text" name="no_hp" class="form-control" placeholder="No HP" required>
                    </div>

                    <div class="mb-3">
                    <input type="date" name="tgl_masuk" class="form-control" required>
                    </div>

                    <button type="submit" name="tombol_booking" class="btn btn-primary w-100">
                    Booking Sekarang
                    </button>
                </form>

                </div>
            </div>
            </div>
        </section>
    </main>

      <!--end::App Main-->

    <!-- Footer Start -->
    <footer id="footer" class="footer accent-background">
      <div class="container footer-top">
        <div class="row gy-4">
          <div class="col-lg-5 col-md-12 footer-about">
            <a href="index.html" class="logo d-flex align-items-center">
              <span class="sitename">Contact Us</span>
            </a>
            <p>
              Buat info lebih lanjut, silakan hubungi kami di platform sosial
              yang tertera!
            </p>
            <div class="social-links d-flex mt-4">
              <a href="https://x.com/nndlizz?t=3te-9vyMA1TcazXVcKUAHg&s=09"
                ><i class="bi bi-twitter-x"></i
              ></a>
              <a href="https://www.instagram.com/nndlizz?igsh=bmVmMTB0c3NjOXlj"
                ><i class="bi bi-instagram"></i
              ></a>
              <a
                href="https://www.linkedin.com/in/ananda-aulia-fauziah-649500328?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app"
                ><i class="bi bi-linkedin"></i
              ></a>
            </div>
          </div>

          <div class="col-lg-2 col-6 footer-links">
            <h4>Useful Links</h4>
            <ul>
              <li><a href="#hero">Home</a></li>
              <li><a href="#about">About us</a></li>
              <li><a href="#testimonials">Testimonials</a></li>
              <li><a href="#portofolio">KamZone Area</a></li>
              <li><a href="#pricing">Price List</a></li>
            </ul>
          </div>

          <div class="col-lg-2 col-6 footer-links">
            <h4>Our Services</h4>
            <ul>
              <li><a href="#footer">Air Galon</a></li>
              <li><a href="#footer">Gas Tabung</a></li>
              <li><a href="#footer">ART</a></li>
              <li><a href="#footer">Helper</a></li>
              <li><a href="#footer">Jasa Anjem</a></li>
            </ul>
          </div>

          <div
            class="col-lg-3 col-md-12 footer-contact text-center text-md-start"
          >
            <h4>Contact Us</h4>
            <p>Ananda Aulia Fauziah</p>
            <p>Mustikajaya, Bekasi</p>
            <p>Jawa Barat</p>
            <p class="mt-4">
              <strong>Phone:</strong> <span>+62 8912345678</span>
            </p>
            <p><strong>Email:</strong> <span>kamzone@gmail.com</span></p>
          </div>
        </div>
      </div>

      <div class="container copyright text-center mt-4">
        <p>
          © <span>Copyright</span>
          <strong class="px-1 sitename">KamZone</strong>
          <span>by Ananda Aulia Fauziah</span>
        </p>
      </div>
    </footer>
    <!-- Footer End -->

    <!-- Scroll Top -->
    <a
      href="#"
      id="scroll-top"
      class="scroll-top d-flex align-items-center justify-content-center"
      ><i class="bi bi-arrow-up-short"></i
    ></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>
    
  </body>
</html>
