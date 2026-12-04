<?= $this->extend('website/layout/main') ?>

<?= $this->section('title') ?>Hai Roti'O Lovers<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- HERO -->
<header class="hero">
  <div id="carouselExampleControls" class="carousel slide hero-carousel" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="<?= base_url('assets/img/rotio3.png') ?>" class="d-block w-100" alt="Roti'O Coffee" />
         <div class="hero-caption">
           <span class="hero-tag">Fresh from the oven</span>
           <h2>Tasty Until The Last Bite</h2>
           <p>Roti lembut dengan isian krim melimpah, dipanggang segar setiap hari.</p>
           <a href="<?= base_url('menu') ?>" class="btn btn-primary hero-btn">Lihat Menu</a>
         </div>
      </div>
      <div class="carousel-item">
        <img src="<?= base_url('assets/img/pastry1.jpg') ?>" class="d-block w-100" alt="Pastry" />
        <div class="hero-caption">
          <span class="hero-tag">Delicious Pastries</span>
          <h2>Pastry</h2>
          <p>Pastry lezat yang membuat Anda merasa puas hingga tetap.</p>
          <a href="<?= base_url('menu') ?>" class="btn btn-primary hero-btn">Lihat Menu</a>
        </div>
      </div>
      <div class="carousel-item">
        <img src="<?= base_url('assets/img/minuman2.jpg') ?>" class="d-block w-100" alt="Minuman" />
        <div class="hero-caption">
          <span class="hero-tag">Refreshing Beverages</span>
          <h2>Good to the Last Drop</h2>
          <p>Minuman lezat yang membuat Anda merasa puas hingga tetap.</p>
          <a href="<?= base_url('menu') ?>" class="btn btn-primary hero-btn">Lihat Menu</a>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
</header>

<!-- PROMO BERLANGSUNG -->
<section class="section">
  <div class="container">
    <div class="row align-items-center g-5">
      <!-- Kolom gambar -->
      <div class="col-md-7 reveal">
        <div id="promoCarousel" class="carousel slide promo-carousel" data-bs-ride="carousel">
          <div class="carousel-inner">
            <?php for ($i = 1; $i <= 6; $i++): ?>
              <div class="carousel-item <?= $i === 1 ? 'active' : '' ?>">
                <img src="<?= base_url("assets/img/promo{$i}.png") ?>" class="rounded-img w-100" alt="Promo Belanja <?= $i ?>" />
              </div>
            <?php endfor; ?>
          </div>
        </div>
      </div>

      <!-- Kolom deskripsi -->
      <div class="col-md-5 reveal">
        <h3 class="section-title">Promo yang Sedang Berlangsung</h3>
        <p class="section-subtitle mb-4">
          Berbagai penawaran spesial hadir untuk membuat pengalaman belanja Anda semakin menyenangkan
        </p>
        <ul class="list-check mb-4">
          <li>
            <i class="bi bi-check"></i>
            <div><strong class="text-navy">Halal</strong> — Bersertifikat Halal Indonesia.</div>
          </li>
          <li>
            <i class="bi bi-check"></i>
            <div><strong class="text-navy">Price</strong> — Harga mengikuti masing-masing outlet.</div>
          </li>
          <li>
            <i class="bi bi-check"></i>
            <div><strong class="text-navy">Applicable</strong> — Berlaku di semua outlet kecuali Bandara &amp; Rest Area.</div>
          </li>
        </ul>
      </div>
    </div>                   
  </div>
</section>

<!-- STATS STRIP -->
<!-- TODO: angka dan label masih bawaan template -->
  <section class="stats-strip">
    <div class="container">
      <div class="row text-center">
        <div class="col-6 col-md-3 stat-item">
          <div class="stat-number" data-target="900" data-suffix="+">0</div>
          <div class="stat-label">Outlet di Seluruh Indonesia</div>
        </div>
        <div class="col-6 col-md-3 stat-item">
          <div class="stat-number" data-target="14" data-suffix=" years">0</div>
          <div class="stat-label">Menemani Pelanggan</div>
        </div>
        <div class="col-6 col-md-3 stat-item">
          <div class="stat-number" data-target="100" data-suffix="%">0</div>
          <div class="stat-label">Halal & Freshly Baked</div>
        </div>
        <div class="col-6 col-md-3 stat-item">
          <div class="stat-number" data-target="100" data-suffix="+">0</div>
          <div class="stat-label">Kota & Kabupaten Terjangkau</div>
        </div>
      </div>
    </div>
</section>

<!-- MENU OVERVIEW -->
<section class="section bg-soft">
  <div class="container">
    <div class="row section-header align-items-end">
      <div class="col-lg-7 reveal">
        <h2 class="section-title">Temukan Favoritmu di Sini</h2>
        <p class="section-subtitle">
          Jelajahi kelezatan roti hangat dan kesegaran minuman favorit yang siap menyempurnakan setiap momen berhargamu
        </p>
      </div>
      <div class="col-lg-5 text-lg-end mt-3 mt-lg-0 reveal">
        <a href="<?= base_url('menu') ?>" class="card-link-arrow">Lihat semua menu <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4 reveal" data-category="design">
        <a href="<?= base_url('menu') ?>" class="portfolio-card d-block">
          <img src="<?= base_url('assets/img/rotio.jpg') ?>" alt="rotio" />
          <div class="portfolio-overlay">
            <h5>Roti'O</h5>
            <span>Roti’O menyediakan Roti dengan topping cream coffee dan butter di dalamnya</span>
          </div>
        </a>
      </div>
      <div class="col-md-6 col-lg-4 reveal" data-category="design">
        <a href="<?= base_url('menu') ?>" class="portfolio-card d-block">
          <img src="<?= base_url('assets/img/pastry.jpg') ?>" alt="pastry" />
          <div class="portfolio-overlay">
            <h5>Pastry</h5>
            <span>Nikmati varian menu Pastry-nya Roti'O yang manis dan gurih</span>
          </div>
        </a>
      </div>
      <div class="col-md-6 col-lg-4 reveal" data-category="design">
        <a href="<?= base_url('menu') ?>" class="portfolio-card d-block">
          <img src="<?= base_url('assets/img/minuman.jpg') ?>" alt="minuman" />
          <div class="portfolio-overlay">
            <h5>Coffee</h5>
            <span>Nikmati varian menu Minuman-nya Roti'O yang lezat dan menyegarkan</span>
          </div>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- KEGIATAN KAMI -->
<section class="section">
  <div class="container">
    <div class="row section-header justify-content-center text-center">
      <div class="col-lg-7 reveal">
        <h2 class="section-title">Wujud Nyata Kepedulian untuk Sesama</h2>
        <span>Kami percaya bahwa setiap langkah kecil penuh kepedulian mampu memberikan dampak besar.
          Kegiatan ini diselenggarakan sebagai wadah untuk menyebarkan kebaikan dan mempererat tali persaudaraan</span>
      </div>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4 reveal">
        <a href="<?= base_url('berita') ?>" class="portfolio-card portfolio-portrait d-block">
          <img src="<?= base_url('assets/img/sekolah.png') ?>" alt="Kegiatan Roti'O Berbagi dengan Anak Bangsa" />
          <div class="portfolio-overlay">
            <h6>Roti'O Berbagi dengan Anak Bangsa</h6>
            <span>Spesial dalam rangka Hari Anak,
              Roti’O hadir menyebar kebahagiaan dengan membagikan roti gratis untuk anak-anak sekolah!</span>
          </div>
        </a>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <a href="<?= base_url('berita') ?>" class="portfolio-card portfolio-portrait d-block">
          <img src="<?= base_url('assets/img/hospital.png') ?>" alt="Apresiasi Roti'O untuk Garda Terdepan Kesehatan" />
          <div class="portfolio-overlay">
            <h6>Apresiasi Roti'O untuk Garda Terdepan Kesehatan</h6>
            <span>Dalam rangka memperingati Hari Dokter Nasional,
              Roti’O menyelenggarakan aksi kepedulian sosial berupa pembagian roti gratis kepada para dokter dan tenaga kesehatan di RS PMI Bogor</span>
          </div>
        </a>
      </div>
      <div class="col-md-6 col-lg-4 reveal">
        <a href="<?= base_url('berita') ?>" class="portfolio-card portfolio-portrait d-block">
          <img src="<?= base_url('assets/img/dude.png') ?>" alt="Pengalaman Belanja Eksklusif Bersama Dude Harlino di Roti'O" />
          <div class="portfolio-overlay">
            <h6>Pengalaman Belanja Eksklusif Bersama Dude Harlino di Roti'O</h6>
            <span>Komitmen Roti'O dalam memberikan pelayanan terbaik diwujudkan melalui program eksklusif kehadiran figur publik Dude Harlino
              yang menyapa dan melayani pelanggan secara langsung di outlet pilihan</span>
          </div>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- INSTAGRAM -->
<section class="section bg-soft">
  <div class="container">
    <div class="row section-header justify-content-center text-center">
      <div class="col-lg-7 reveal">
        <a href="https://www.instagram.com/rotio.indonesia/" target="_blank">
          <span class="eyebrow">Instagram</span>
        </a>
        <h2 class="section-title">Dapatkan informasi terkini dan ikuti perjalanan kehangatan kami di <span style="color: #e67e22;">@rotio.indonesia</span></h2>
      </div>
    </div>

    <!-- Instagram Posts -->
 <div class="container-fluid">
  <div class="row row-cols-2 row-cols-md-4 g-3">
    <div class="col">
      <div class="instagram-post" data-ig-url="https://www.instagram.com/p/DfLZPxUkoa3"></div>
    </div>
    <div class="col">
      <div class="instagram-post" data-ig-url="https://www.instagram.com/p/Dcxsb_nSu4s"></div>
    </div>
    <div class="col">
      <div class="instagram-post" data-ig-url="https://www.instagram.com/p/DgHTlmQyGsE"></div>
    </div>
    <div class="col">
      <div class="instagram-post" data-ig-url="https://www.instagram.com/p/DfrH0LJyiwt"></div>
    </div>
    <div class="col">
      <div class="instagram-post" data-ig-url="https://www.instagram.com/p/DfrHU_2yN5g"></div>
    </div>
    <div class="col">
      <div class="instagram-post" data-ig-url="https://www.instagram.com/p/Dfyf0YZSURy"></div>
    </div>
    <div class="col">
      <div class="instagram-post" data-ig-url="https://www.instagram.com/p/Dfn4HzHy4Nf"></div>
    </div>
    <div class="col">
      <div class="instagram-post" data-ig-url="https://www.instagram.com/p/DetRsPtSvYN"></div>
    </div>
  </div>
</div>
</section>

<!-- CTA -->
<!-- Temukan outlet Kami-->
<section class="store-section py-5" id="store">
  <div class="container">

    <!-- Header section -->
    <div class="section-head text-center reveal">
      <span class="section-eyebrow">Find Our Store</span>
      <h2 class="section-title">Lokasi Outlet Roti’O</h2>
      <p class="section-sub">Temukan outlet Roti’O terdekat dan nikmati roti yang baru keluar dari oven.</p>
    </div>

    <!-- Filter -->
    <div class="store-filter reveal">
      <div class="store-search">
        <i class="bi bi-search"></i>
        <input type="text" id="storeSearch" class="form-control" placeholder="Cari nama outlet atau alamat...">
      </div>
      <div class="dropdown">
        <button type="button" id="storeCityBtn" class="form-select text-start" data-bs-toggle="dropdown">Semua Kota</button>
        <ul class="dropdown-menu w-100">
          <li><button type="button" class="dropdown-item active" data-value="">Semua Kota</button></li>
          <li><button type="button" class="dropdown-item" data-value="Jakarta">Jakarta</button></li>
          <li><button type="button" class="dropdown-item" data-value="Bandung">Bandung</button></li>
          <li><button type="button" class="dropdown-item" data-value="Surabaya">Surabaya</button></li>
          <li><button type="button" class="dropdown-item" data-value="Medan">Medan</button></li>
        </ul>
      <input type="hidden" id="storeCity" value="">
    </div>
    </div>
    <div class="row g-4 mt-1">
      <!-- Daftar outlet -->
      <div class="col-lg-5 reveal">
        <div class="store-list" id="storeList">
          <article class="store-card active" data-city="Jakarta"
                   data-query="Roti'O Grand Indonesia, Jakarta">
            <div class="store-pin"><i class="bi bi-geo-alt-fill"></i></div>
            <div class="store-info">
              <h3>Roti’O Grand Indonesia</h3>
              <p>Jl. M.H. Thamrin No.1, Jakarta Pusat</p>
              <span class="store-meta"><i class="bi bi-clock"></i> 10.00 – 22.00</span>
            </div>
            <span class="store-city">Jakarta</span>
          </article>

          <article class="store-card" data-city="Bandung"
                   data-query="Roti'O Paris Van Java, Bandung">
            <div class="store-pin"><i class="bi bi-geo-alt-fill"></i></div>
            <div class="store-info">
              <h3>Roti’O Paris Van Java</h3>
              <p>Jl. Sukajadi No.137-139, Bandung</p>
              <span class="store-meta"><i class="bi bi-clock"></i> 10.00 – 21.00</span>
            </div>
            <span class="store-city">Bandung</span>
          </article>

          <article class="store-card" data-city="Surabaya"
                   data-query="Roti'O Tunjungan Plaza, Surabaya">
            <div class="store-pin"><i class="bi bi-geo-alt-fill"></i></div>
            <div class="store-info">
              <h3>Roti’O Tunjungan Plaza</h3>
              <p>Jl. Basuki Rahmat No.8-12, Surabaya</p>
              <span class="store-meta"><i class="bi bi-clock"></i> 10.00 – 22.00</span>
            </div>
            <span class="store-city">Surabaya</span>
          </article>

          <p class="store-empty d-none" id="storeEmpty">Outlet tidak ditemukan.</p>
        </div>

        <a href="<?= base_url('toko') ?>" class="btn-store-all">
          Lihat semua outlet <i class="bi bi-arrow-right"></i>
        </a>
      </div>

      <!-- Peta -->
      <div class="col-lg-7 reveal">
        <div class="store-map">
          <iframe id="storeMap"
                  src="https://www.google.com/maps?q=Roti'O%20Grand%20Indonesia%20Jakarta&output=embed"
                  loading="lazy" allowfullscreen
                  referrerpolicy="no-referrer-when-downgrade"
                  title="Peta lokasi outlet Roti’O"></iframe>
        </div>
      </div>
    </div>

  </div>
</section>

<?= $this->endSection() ?>