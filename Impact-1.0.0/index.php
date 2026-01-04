<?php
session_start();
require("../function.php");

// WAJIB: cek login penghuni
if (!isset($_SESSION['login_penghuni'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: login.php");
    exit;
}

$kamar = query("SELECT * FROM kamar WHERE status = 'tersedia'");
$fasilitas = query("SELECT * FROM fasilitas");
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>KamZone Area</title>
    <meta name="description" content="" />
    <meta name="keywords" content="" />
<!-- 
    <link rel="stylesheet" href="style.css"> -->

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
                   <p>Hi!
                  <span class="fw-bold">
                      <?= htmlspecialchars($_SESSION['email']); ?>
                  </span>
                  </p>
              </a>
        </div>
      </div>
      <!-- End Top Bar -->

      <div class="branding d-flex align-items-cente">
        <div
          class="container position-relative d-flex align-items-center justify-content-between"
        >
          <a href="index.html" class="logo d-flex align-items-center">
            <h1 class="sitename">KamZone</h1>
            <span>.</span>
          </a>

          <nav id="navmenu" class="navmenu">
            <ul>
              <li>
                <a href="#hero" class="active">Home<br /></a>
              </li>
              <li class="dropdown"><a href="#"><span>Account</span> <i class="bi bi-chevron-down toggle-dropdown"></i> </a>
                <ul>
                    <li><a href="login.php" class="nav-link">Log in</a></li>
              <li>
                <a class="nav-link"
                  href="logout.php"
                  onclick="return confirm('Anda yakin ingin logout?')">
                  Logout
                </a>
              </li>
                </ul>
              </li>
              <li class="dropdown bi bi bi-filter-square"><a href="#"><span></span> </a>
                <ul>
                    <li><a href="#about">About</a></li>
                    <li><a href="#testimonials">Testimonials</a></li>
                    <li><a href="#portofolio">KamZone Area</a></li>
                    <li><a href="#pricing">Price List</a></li>
                    <li><a href="#footer">Contact</a></li> 
                </ul>
              </li>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
          </nav>  
        </div>
      </div>
    </header>

    <main class="main">
      <!-- Hero Section -->
      <section id="hero" class="hero section accent-background">
        <div
          class="container position-relative"
          data-aos="fade-up"
          data-aos-delay="100"
        >
          <div class="row gy-5 justify-content-between">
            <div
              class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center"
            >
              <h2>
                <span>Welcome to </span><span class="accent">KamZone</span>
              </h2>
              <p>Bingung mau cari kostan dimana? Yuk, ke KamZone aja!</p>
              <div class="d-flex">
                <a href="#about" class="btn-get-started">Get Started</a>
              </div>
            </div>
            <div class="col-lg-5 order-1 order-lg-2">
              <img src="assets/img/hero-img.svg" class="img-fluid" alt="" />
            </div>
          </div>
        </div>

      </section>
      <!-- /Hero Section -->

      <!-- About Section -->
      <section id="about" class="about section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>About Us<br /></h2>
          <p>
            Mau tau lebih lanjut tentang KamZone? Yuk, simak penjelasan di bawah
            ini!
          </p>
        </div>
        <!-- End Section Title -->

        <div class="container">
          <div class="row gy-4">
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
              <h3>Kamar yang bersih, aman, dan nyaman</h3>
              <img
                src="assets/img/tidur.jpeg"
                class="img-fluid rounded-4 mb-4 "
                alt=""
                width="550px"
                height="400px"
              />
              <p>
                Kamar terdiri dari 2 tipe, yaitu reguler dan premium dengan
                masing-masing memiliki fasilitas yang berbeda. Kamar reguler
                terdapat fasilitas tempat tidur, meja belajar, dan kamar mandi
                dalam, cocok buat kamu yang gak mau repot bawa kasur tambahan
                dan takut mau make kamar mandi barengan. Sedangkan kamar
                premium, terdiri dari AC, tempat tidur, lemari, meja belajaran,
                dan kamar mandi dalam.
              </p>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="250">
              <div class="content ps-0 ps-lg-5 color-black">
                <h3>Fasilitas yang lengkap!</h3>
                <p>
                  Fasilitas yang kami sediakan juga lengkap banget, mulai dari
                  area jemur, dapur bersama, air pam, area parkir yang luas, dan
                  berbagai macam fasilitas lainnya yang bikin kamu betah
                  seharian di kamar!
                </p>

                <p>
                  Tenang aja, semua fasilitas di sini kami bersihkan setiap
                  harinya. Jadi, kamu ga perlu khawatir soal kebersihan di area
                  ini. Kosan kami juga letaknya strategis lohh, cuma 200 meter
                  dari univeristas. Jadi, kalo kamu ga bawa kendaraan juga
                  capek jalannya.
                </p>

                <div class="position-relative mt-4">
                  <img
                    src="assets/img/senyum.jpeg"
                    class="img-fluid rounded-4"
                    alt=""
                  />
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- /About Section -->

      <!-- Testimonials Section -->
      <section id="testimonials" class="testimonials section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>Testimonials</h2>
          <p>
            Masih ragu buat pilih KamZone? Yuk, simak apa kata mereka!
          </p>
        </div>
        <!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">
          <div class="swiper init-swiper">
            <script type="application/json" class="swiper-config">
              {
                "loop": true,
                "speed": 600,
                "autoplay": {
                  "delay": 5000
                },
                "slidesPerView": "auto",
                "pagination": {
                  "el": ".swiper-pagination",
                  "type": "bullets",
                  "clickable": true
                },
                "breakpoints": {
                  "320": {
                    "slidesPerView": 1,
                    "spaceBetween": 40
                  },
                  "1200": {
                    "slidesPerView": 3,
                    "spaceBetween": 10
                  }
                }
              }
            </script>
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <div class="testimonial-item">
                  <img
                    src="assets/img/testimonials/testimonials-2.jpg"
                    class="testimonial-img"
                    alt=""
                  />
                  <h3>Hana Ningrum</h3>
                  <h4>Semester 3</h4>
                  <div class="stars">
                    <i class="bi bi-star-fill"></i
                    ><i class="bi bi-star-fill"></i
                    ><i class="bi bi-star-fill"></i
                    ><i class="bi bi-star-fill"></i
                    ><i class="bi bi-star-fill"></i>
                  </div>
                  <p>
                    <i class="bi bi-quote quote-icon-left"></i>
                    <span
                      >Kosannya nyaman banget, bersih dan fasilitasnya lengkap.
                      Pokoknya betah banget deh tinggal di sini</span
                    >
                    <i class="bi bi-quote quote-icon-right"></i>
                  </p>
                </div>
              </div>
              <!-- End testimonial item -->

              <div class="swiper-slide">
                <div class="testimonial-item">
                  <img
                    src="assets/img/testimonials/testimonials-5.jpg"
                    class="testimonial-img"
                    alt=""
                  />
                  <h3>Dullah Malik</h3>
                  <h4>Semester 5</h4>
                  <div class="stars">
                    <i class="bi bi-star-fill"></i
                    ><i class="bi bi-star-fill"></i
                    ><i class="bi bi-star-fill"></i
                    ><i class="bi bi-star-fill"></i
                    ><i class="bi bi-star-fill"></i>
                  </div>
                  <p>
                    <i class="bi bi-quote quote-icon-left"></i>
                    <span
                      >Meskipun ini kosan cewek tapi kerabat atau saudara
                      laki-laki yang berkunjung juga open banget</span
                    >
                    <i class="bi bi-quote quote-icon-right"></i>
                  </p>
                </div>
              </div>
              <!-- End testimonial item -->

              <div class="swiper-slide">
                <div class="testimonial-item">
                  <img
                    src="assets/img/testimonials/testimonials-3.jpg"
                    class="testimonial-img"
                    alt=""
                  />
                  <h3>Setiyati Aulia</h3>
                  <h4>Semester 7</h4>
                  <div class="stars">
                    <i class="bi bi-star-fill"></i
                    ><i class="bi bi-star-fill"></i
                    ><i class="bi bi-star-fill"></i
                    ><i class="bi bi-star-fill"></i
                    ><i class="bi bi-star-fill"></i>
                  </div>
                  <p>
                    <i class="bi bi-quote quote-icon-left"></i>
                    <span
                      >Kalo nyari kosan di sini aja ges, murah, bersih,
                      fasilitas lengkap, mana deket kampus lagi. Pokoknya
                      recommended deh!</span
                    >
                    <i class="bi bi-quote quote-icon-right"></i>
                  </p>
                </div>
              </div>
              <!-- End testimonial item -->

              
            </div>
            <div class="swiper-pagination"></div>
          </div>
        </div>
      </section>
      <!-- /Testimonials Section -->

      <!-- Portfolio Section -->
      <section id="portofolio" class="portfolio section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>KamZone Area</h2>
          <p>
            Kamu mau tahu kamar dan fasilitas yang tersedia di KamZone? Yuk, cek
            di bawah!
          </p>
        </div>
        <!-- End Section Title -->

        <div class="container">
          <div
            class="isotope-layout"
            data-default-filter="*"
            data-layout="masonry"
            data-sort="original-order"
          >
            <ul
              class="portfolio-filters isotope-filters"
              data-aos="fade-up"
              data-aos-delay="100"
            >
              <li data-filter="*" class="filter-active">All</li>
              <li data-filter=".filter-kamar">Kamar</li>
              <li data-filter=".filter-fasilitas">Fasilitas</li>
            </ul>
            <!-- End Portfolio Filters -->

            <div
                class="row gy-4 isotope-container"
                data-aos="fade-up"
                data-aos-delay="200"
              >
                <?php foreach ($kamar as $k) : ?>
                  <div
                    class="col-lg-4 col-md-6 portfolio-item isotope-item filter-kamar"
                  >
                    <div class="portfolio-content h-80">
                      <a href="../dist/assets/img/<?= $k['gambar']; ?>"data-gallery="portfolio-gallery-app" class="glightbox">
                        <img src="../dist/assets/img/<?= $k['gambar']; ?>" class="img-fluid" alt="<?= $k['nama']; ?> - <?= $k['tipe']; ?>"/>
                      </a>
                      <div class="portfolio-info">
                        <h4>
                            <?= $k['nama']; ?>
                          </a>
                        </h4>
                        <p>
                          <?= $k['tipe']; ?>
                        </p>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
          
                <?php foreach ($fasilitas as $f) : ?>
                  <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-fasilitas">
                    <div class="portfolio-content h-80">
                      <a href="../dist/assets/img/<?= $f['gambar']; ?>" data-gallery="portfolio-gallery-app" class="glightbox">
                        <img src="../dist/assets/img/<?= $f['gambar']; ?>" class="img-fluid" alt="<?= $f['nama_fasilitas']; ?>"/>
                      </a>
                    <div class="portfolio-info">
                        <h4>
                            <?= $f['nama_fasilitas']; ?>
                          </a>
                        </h4>
                       
                      </div>
                    </div>
                  </div>
                 <?php endforeach; ?>

            </div>
            <!-- End Portfolio Container -->
          </div>
        </div>
      </section>
      <!-- /Portfolio Section -->

      <!-- Pricing Section -->
      <section id="pricing" class="pricing section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>Price List</h2>
          <p>
            Pssttt harga dijamin murah, jadi jangan khawatir yaa!
          </p>
        </div>
        <!-- End Section Title -->

       <div class="container" data-aos="zoom-in" data-aos-delay="100">
        <div class="row g-4">

          <?php foreach ($kamar as $k) : ?>
            <div class="col-lg-6 ">
              <div class="pricing-item">

                <h3><?= $k['nama']; ?></h3>

                <div class="icon">
                  <i class="bi bi-box"></i>
                </div>

                <h4>
                  <sup>Rp</sup><?= number_format($k['harga'], 0, ',', '.'); ?>
                  <span> / month</span>
                </h4>
                
                <div class="text-center">
                  <?php if (isset($_SESSION['login'])) : ?>
                      <a href="booking.php?id=<?= $k['id']; ?>" class="btn btn-success">
                          Booking Sekarang
                      </a>
                  <?php else : ?>
                      <a href="register.php" class="btn btn-primary">
                          Login untuk Booking
                      </a>
                  <?php endif; ?>
                </div>

              </div>
            </div>
          <?php endforeach; ?>

        </div>
      </div>

          </div>
        </div>
      </section>
      <!-- /Pricing Section -->
    </main>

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
    <!-- <script src="script.js"></script> -->
  </body>
</html>
