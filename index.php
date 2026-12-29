<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal</title>
    <link rel="icon" href="img/logo.png" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
      crossorigin="anonymous"
    />
  </head>
  <body>
    <!-- nav begin -->
    <nav id="navbar" class="navbar navbar-expand-lg bg-body-tertiary sticky-top shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
          <img
            src="img/logo.png"
            alt="Logo"
            width="32"
            height="32"
            class="d-inline-block align-text-top me-2 rounded-circle"
          />
          My Daily Journal
        </a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#about-me">About Me</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php" target="_blank">Login</a>
            </li>
          </ul>
          <div class="d-flex gap-2 ms-lg-3">
            <button
              id="dark"
              type="button"
              class="btn btn-dark"
              title="Dark Theme"
              aria-label="Dark Theme"
            >
              <i class="bi bi-moon-stars-fill"></i>
            </button>
            <button
              id="light"
              type="button"
              class="btn btn-danger"
              title="Light Theme"
              aria-label="Light Theme"
            >
              <i class="bi bi-sun-fill"></i>
            </button>
          </div>
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <!-- hero begin -->
    <section id="hero" class="text-center p-5 bg-danger-subtle text-dark text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center justify-content-between">
          <div class="text-center mb-4 mb-sm-0">
            <img src="img/banner.jpg" class="img-fluid rounded-4 shadow-lg p-2 bg-body-tertiary" width="300" alt="Klein Moretti Banner" />
          </div>
          <div class="pe-sm-4">
            <h1 class="fw-bold display-4">
              Create Memories, Save Memories, Everyday
            </h1>
            <h4 class="lead display-6 opacity-75">
              Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali
            </h4>
            <h6 class="mt-3 fw-normal">
              <span id="tanggal"></span>
              <span id="jam"></span>
            </h6>
          </div>
        </div>
      </div>
    </section>
    <!-- hero end -->

    <!-- article begin -->
    <section id="article" class="text-center p-5 bg-white text-dark">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
          <?php
          $sql = "SELECT * FROM article ORDER BY tanggal DESC";
          $hasil = $conn->query($sql);

          while ($row = $hasil->fetch_assoc()) {
          ?>
          <!-- col begin -->
          <div class="col">
            <div class="card h-100 shadow-sm border-0">
              <img src="img/<?= htmlspecialchars($row["gambar"], ENT_QUOTES, "UTF-8") ?>" class="card-img-top" alt="<?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?>" />
              <div class="card-body">
                <h5 class="card-title fw-bold"><?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?></h5>
                <p class="card-text">
                  <?= htmlspecialchars($row["isi"], ENT_QUOTES, "UTF-8") ?>
                </p>
              </div>
              <div class="card-footer bg-transparent border-0 pb-3">
                <small class="text-body-secondary"><?= htmlspecialchars($row["tanggal"], ENT_QUOTES, "UTF-8") ?></small>
              </div>
            </div>
          </div>
          <!-- col end -->
          <?php } ?>
        </div>
      </div>
    </section>
    <!-- article end -->

    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-danger-subtle text-dark">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">gallery</h1>
        <div id="carouselExample" class="carousel slide shadow-lg rounded-3 overflow-hidden">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="img/gal1.jpg" class="d-block w-100" alt="Perpustakaan Kampus" />
            </div>
            <div class="carousel-item">
              <img src="img/gal2.jpg" class="d-block w-100" alt="Ruang Kelas" />
            </div>
            <div class="carousel-item">
              <img src="img/gal3.jpg" class="d-block w-100" alt="Kelompok Belajar" />
            </div>
            <div class="carousel-item">
              <img src="img/gal4.jpg" class="d-block w-100" alt="Ruang Belajar Bersama" />
            </div>
            <div class="carousel-item">
              <img src="img/gal5.jpg" class="d-block w-100" alt="Belajar Mandiri" />
            </div>
          </div>
          <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="prev"
          >
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="next"
          >
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>
    <!-- gallery end -->

    <!-- schedule begin -->
    <section id="schedule" class="text-center py-5 px-2 px-sm-4 bg-white text-dark">
      <div class="container">
        <h1 class="fw-bold display-4 pb-4">schedule</h1>
        <div class="row g-3 g-sm-4">
          <!-- Card 1: Senin -->
          <div class="col-6 col-sm-4">
            <div class="card h-100 shadow-sm border-0 p-2 p-md-3 text-center">
              <div class="card-body p-2 p-md-3">
                <h5 class="card-title text-danger fw-bold">Senin</h5>
                <p class="card-text small text-body-secondary m-0">
                  This is a longer card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.
                </p>
              </div>
            </div>
          </div>
          <!-- Card 2: Selasa -->
          <div class="col-6 col-sm-4">
            <div class="card h-100 shadow-sm border-0 p-2 p-md-3 text-center">
              <div class="card-body p-2 p-md-3">
                <h5 class="card-title text-danger fw-bold">Selasa</h5>
                <p class="card-text small text-body-secondary m-0">
                  This is a longer card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.
                </p>
              </div>
            </div>
          </div>
          <!-- Card 3: Rabu -->
          <div class="col-6 col-sm-4">
            <div class="card h-100 shadow-sm border-0 p-2 p-md-3 text-center">
              <div class="card-body p-2 p-md-3">
                <h5 class="card-title text-danger fw-bold">Rabu</h5>
                <p class="card-text small text-body-secondary m-0">
                  This is a longer card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.
                </p>
              </div>
            </div>
          </div>
          <!-- Card 4: Kamis-Jumat -->
          <div class="col-6 col-sm-8">
            <div class="card h-100 shadow-sm border-0 p-2 p-md-3 text-center">
              <div class="card-body p-2 p-md-3">
                <h5 class="card-title text-danger fw-bold">Kamis-Jumat</h5>
                <p class="card-text small text-body-secondary m-0">
                  This is a longer card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.
                </p>
              </div>
            </div>
          </div>
          <!-- Card 5: Sabtu -->
          <div class="col-6 col-sm-4">
            <div class="card h-100 shadow-sm border-0 p-2 p-md-3 text-center">
              <div class="card-body p-2 p-md-3">
                <h5 class="card-title text-danger fw-bold">Sabtu</h5>
                <p class="card-text small text-body-secondary m-0">
                  This is a longer card with supporting text below as a natural lead-in to additional content.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- schedule end -->

    <!-- about me begin -->
    <section id="about-me" class="py-5 px-3 bg-danger-subtle text-dark">
      <div class="container text-center text-sm-start">
        <h1 class="fw-bold display-4 pb-4 text-center">about me</h1>
        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-4">
          <!-- Foto Profil -->
          <div class="text-center mb-2 mb-sm-0 flex-shrink-0">
            <img
              src="img/profile.jpg"
              class="rounded-circle shadow-lg p-2 bg-body-tertiary img-fluid"
              style="width: 260px; height: 260px; object-fit: cover;"
              alt="Profile Picture"
            />
          </div>
          <!-- Informasi Diri -->
          <div class="text-center text-sm-start" style="max-width: 650px;">
            <p class="lead fs-6 opacity-75 m-0">
              Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolore numquam nam minima est illo officiis unde rerum doloribus dignissismos ipsam non eum suscipit et incidunt tempora minus quo aspernatur perspiciatis voluptatibus, ipsa nostrum veritatis adipisci excepturi soluta. Consequuntur placeat quos unde, maxime similique, dignissimos veritatis ut harum, ullam quaerat debitis quis officiis ipsa inventore. Quo ut ea id, nam libero dolores unde consectetur molestias cumque ratione voluptatum voluptas. Excepturi sit quasi architecto quae harum ullam ipsum, modi tempore magni in necessitatibus commodi odit incidunt accusamus tenetur animi vitae mollitia natus eaque provident! Natus quasi minus beatae iste, corrupti dolor blanditiis facere fuga illum eos sint quia voluptatibus, sit asperiores numquam nostrum reprehenderit. Dolore quibusdam accusamus placeat molestias dolorum ad aut?
            </p>
          </div>
        </div>
      </div>
    </section>
    <!-- about me end -->

    <!-- footer begin -->
    <footer id="footer" class="text-center p-5 bg-white text-dark border-top">
      <div>
        <a href="https://www.instagram.com/joe.lara24/#" target="_blank"
          ><i class="bi bi-instagram h2 p-2 text-dark"></i
        ></a>
        <a href="#" onclick="event.preventDefault()"
          ><i class="bi bi-twitter-x h2 p-2 text-dark"></i
        ></a>
        <a href="#" onclick="event.preventDefault()"
          ><i class="bi bi-whatsapp h2 p-2 text-dark"></i
        ></a>
      </div>
      <div id="copyright" class="mt-2 text-secondary">
        Angelo Joe Lara &copy; 2026
      </div>
    </footer>
    <!-- footer end -->

    <!-- back to top begin -->
    <button
      id="backToTop"
      type="button"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none shadow"
      style="width: 45px; height: 45px; z-index: 1030;"
      title="Scroll to Top"
      aria-label="Scroll to Top"
    >
      <i class="bi bi-arrow-up"></i>
    </button>
    <!-- back to top end -->

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
      crossorigin="anonymous"
    ></script>

    <script type="text/javascript">
      // Tanggal dan Jam
      function tampilWaktu() {
        const waktu = new Date();
        const tanggal = String(waktu.getDate()).padStart(2, "0");
        const bulan = String(waktu.getMonth() + 1).padStart(2, "0");
        const tahun = waktu.getFullYear();

        const jam = String(waktu.getHours()).padStart(2, "0");
        const menit = String(waktu.getMinutes()).padStart(2, "0");
        const detik = String(waktu.getSeconds()).padStart(2, "0");

        document.getElementById("tanggal").innerHTML =
          tanggal + "/" + bulan + "/" + tahun;
        document.getElementById("jam").innerHTML =
          jam + ":" + menit + ":" + detik;
      }

      tampilWaktu();
      setInterval(tampilWaktu, 1000);

      // Scroll to Top
      const backToTop = document.getElementById("backToTop");

      window.addEventListener("scroll", function () {
        if (window.scrollY > 300) {
          backToTop.classList.remove("d-none");
        } else {
          backToTop.classList.add("d-none");
        }
      });

      backToTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });

      // Theme Switcher
      const darkBtn = document.getElementById("dark");
      const lightBtn = document.getElementById("light");

      const themeTargets = [
        {
          elements: [
            document.getElementById("hero"),
            document.getElementById("gallery"),
            document.getElementById("about-me"),
          ],
          light: ["bg-danger-subtle", "text-dark"],
          dark: ["bg-secondary", "text-white"],
        },
        {
          elements: [
            document.getElementById("article"),
            document.getElementById("schedule"),
            document.getElementById("footer"),
          ],
          light: ["bg-white", "text-dark"],
          dark: ["bg-dark", "text-white"],
        },
        {
          elements: document.getElementsByClassName("card"),
          light: [],
          dark: ["bg-secondary", "text-white"],
        },
        {
          elements: document.querySelectorAll(".card-footer small, #schedule .card-text"),
          light: ["text-body-secondary"],
          dark: ["text-light"],
        },
        {
          elements: document.querySelectorAll("#schedule .card-title"),
          light: ["text-danger"],
          dark: ["text-warning"],
        },
        {
          elements: document.querySelectorAll("footer i"),
          light: ["text-dark"],
          dark: ["text-white"],
        },
        {
          elements: [document.getElementById("copyright")],
          light: ["text-secondary"],
          dark: ["text-white"],
        },
      ];

      function applyTheme(isDark) {
        for (let i = 0; i < themeTargets.length; i++) {
          const target = themeTargets[i];
          const fromClasses = isDark ? target.light : target.dark;
          const toClasses = isDark ? target.dark : target.light;

          for (let j = 0; j < target.elements.length; j++) {
            if (fromClasses.length > 0) {
              target.elements[j].classList.remove(...fromClasses);
            }
            if (toClasses.length > 0) {
              target.elements[j].classList.add(...toClasses);
            }
          }
        }
      }

      darkBtn.addEventListener("click", function () {
        applyTheme(true);
      });
      lightBtn.addEventListener("click", function () {
        applyTheme(false);
      });
    </script>
  </body>
</html>

