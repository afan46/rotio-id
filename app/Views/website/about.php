<?= $this->extend('website/layout/main') ?>

<?= $this->section('title') ?>Hai Roti'O Lovers<?= $this->endSection() ?>

<?= $this->section('content') ?>


  <!-- PAGE HEADER -->
  <header class="page-header">
    <div class="container">
      <h1 class="mb-3">Tentang Roti'O</h1>
      <div class="breadcrumb-custom">
        <a href="<?= base_url('/') ?>">Home</a> <span>/</span> <span class="active">Tentang</span>
      </div>
    </div>
  </header>

  <!-- STORY -->
  <section class="section">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 reveal">
          <img src="<?=base_url('assets/img/outlet.jpeg')?>" class="rounded-img w-100" alt="Outlet Roti'O" style="aspect-ratio:5/4; object-fit:cover;">
        </div>
        <div class="col-lg-6 reveal">
          <span class="eyebrow">Our story</span>
          <h2 class="section-title">Lebih dari Sekadar Roti, Ini tentang Aroma yang Selalu Dirindukan</h2>
          <p class="section-subtitle mb-3">Sejak pertama kali membuka gerai pada tahun 2012 di bawah naungan PT Sebastian Citra Indonesia, Roti'O hadir membawa kehangatan lewat coffee bun ikonik yang selalu dipanggang segar (fresh from the oven). Dari sudut stasiun kereta,rumah sakit, bandara, hingga pusat perbelanjaan, aroma kopi dan mentega kami telah menjadi teman perjalanan jutaan pelanggan di seluruh Indonesia.</p>
          <div class="row g-3">
            <div class="col-6">
              <div class="d-flex align-items-center gap-3">
                <div class="icon-box"><i class="bi bi-calendar-check"></i></div>
                <div>
                  <strong class="text-navy d-block">Since <?= FOUNDED_YEAR ?></strong>
                  <small class="text-slate"><?= date('Y') - FOUNDED_YEAR ?> years operating</small>
              </div>
              </div>
            </div>
            <div class="col-6">
              <div class="d-flex align-items-center gap-3">
                <div class="icon-box"><i class="bi bi-geo-alt"></i></div>
                <div><strong class="text-navy d-block">900+ Outlets</strong><small class="text-slate">Across Indonesia</small></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- MISSION / VALUES -->
  <!-- <section class="section bg-soft">
    <div class="container">
      <div class="row section-header justify-content-center text-center">
        <div class="col-lg-7 reveal">
          <span class="eyebrow">What drives us</span>
          <h2 class="section-title">The principles behind every engagement</h2>
        </div>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-3 reveal">
          <div class="card-premium text-center">
            <div class="icon-box icon-box-primary mx-auto mb-3"><i class="bi bi-bullseye"></i></div>
            <h3 class="card-title">Outcomes over output</h3>
            <p>We measure success in business impact, not hours logged or pages shipped.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="card-premium text-center">
            <div class="icon-box icon-box-secondary mx-auto mb-3"><i class="bi bi-chat-square-text"></i></div>
            <h3 class="card-title">Radical transparency</h3>
            <p>Shared boards, honest timelines, and direct access to the people doing the work.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="card-premium text-center">
            <div class="icon-box icon-box-success mx-auto mb-3"><i class="bi bi-gem"></i></div>
            <h3 class="card-title">Craft as a default</h3>
            <p>Every detail — copy, spacing, micro-interaction — is treated as part of the product.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="card-premium text-center">
            <div class="icon-box icon-box-primary mx-auto mb-3"><i class="bi bi-arrow-repeat"></i></div>
            <h3 class="card-title">Built to evolve</h3>
            <p>We design systems and codebases that your internal team can extend long after launch.</p>
          </div>
        </div>
      </div>
    </div>
  </section> -->

  <!-- VISI DAN MISI -->
   <section class="section vision-section">
    <div class="container">
      <div class="row section-header justify-content-center text-center">
        <div class="col-lg-7 reveal">
          <span class="eyebrow">How we work</span>
          <h2 class="section-title">Visi dan Misi Kami</h2>
          <p class="section-subtitle mx-auto fw-semibold">Menghadirkan roti dengan cita rasa khas ke seluruh pelosok dunia dan berbagi kenangan manis di setiap gigitannya.</p>
        </div>
      </div>
      <div class="row g-4 text-center">
        <div class="col-md-6 col-lg reveal">
          <div class="process-step">
            <span class="process-number">01</span>
            <h3 class="card-title">Rasa Otentik</h3>
            <p>Rasa asli dan otentik dengan bahan-bahan berkualitas tinggi untuk kepuasan pelanggan yang maksimal.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg reveal">
          <div class="process-step">
            <span class="process-number">02</span>
            <h3 class="card-title">Optimal Melayani</h3>
            <p>Optimal dalam pelayanan yang hangat dan ramah kepada seluruh pelanggan Roti'O.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg reveal">
          <div class="process-step">
            <span class="process-number">03</span>
            <h3 class="card-title">Turut Jaga Alam</h3>
            <p>Turut menjunjung tinggi kelestarian lingkungan di bumi ini, dengan menjalankan bisnis secara etis dan bertanggung jawab. </p>
          </div>
        </div>
        <div class="col-md-6 col-lg reveal">
          <div class="process-step">
            <span class="process-number">04</span>
            <h3 class="card-title">Ikut Sejahterahkan</h3>
            <p>Ikut meningkatkan kesejahteraan karyawan dengan menciptakan lingkungan kerja yang baik, aman, dan senantiasa berkembang.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg reveal">
          <div class="process-step">
            <span class="process-number">05</span>
            <h3 class="card-title">Observasi Pasar</h3>
            <p>Observasi berkelanjutan dan beradaptasi sesuai kebutuhan pasar untuk memastikan daya saing produk.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- TIMELINE -->
  <!-- <section class="section">
    <div class="container">
      <div class="row section-header justify-content-center text-center">
        <div class="col-lg-7 reveal">
          <span class="eyebrow">Leadership</span>
          <h2 class="section-title">Meet the people steering the ship</h2>
        </div>
      </div> -->
<section class="rotio-tl">
    <header class="heading">
      <h1>Perjalanan Kami</h1>
      <p>Timeline Roti’O</p>
    </header>

    <ol class="timeline">
      <!-- 1 -->
      <li class="item down">
        <span class="node" data-n="1" aria-hidden="true"></span>
        <div class="content">
          <div class="numcol"><span class="num">1</span><span class="stem"></span></div>
          <div class="text">
            <h2>2012 — Awal Mula Aroma Khas</h2>
            <p>Gerai pertama Roti’O resmi dibuka dan langsung mencuri perhatian lewat kelezatan coffee bun hangat yang ikonik.</p>
          </div>
        </div>
      </li>

      <!-- 2 -->
      <li class="item up">
        <span class="node" data-n="2" aria-hidden="true"></span>
        <div class="content">
          <div class="numcol"><span class="num">2</span><span class="stem"></span></div>
          <div class="text">
            <h2>2015–2018 — Ekspansi Titik Strategis</h2>
            <p>Memperluas jangkauan secara agresif ke berbagai pusat mobilitas utama—mulai dari stasiun KRL, bandara, hingga rest area di Pulau Jawa dan Sumatra.</p>
          </div>
        </div>
      </li>

      <!-- 3 -->
      <li class="item down">
        <span class="node" data-n="3" aria-hidden="true"></span>
        <div class="content">
          <div class="numcol"><span class="num">3</span><span class="stem"></span></div>
          <div class="text">
            <h2>2020–2023 — Transformasi Digital &amp; Inovasi Menu</h2>
            <p>Hadir lebih dekat lewat peluncuran aplikasi pemesanan online dan layanan pesan antar, dibarengi beragam varian minuman kopi serta pastry pendamping.</p>
          </div>
        </div>
      </li>

      <!-- 4 -->
      <li class="item up">
        <span class="node" data-n="4" aria-hidden="true"></span>
        <div class="content">
          <div class="numcol"><span class="num">4</span><span class="stem"></span></div>
          <div class="text">
            <h2>2024–Sekarang — Menjangkau Nusantara &amp; Pasar Global</h2>
            <p>Mengoperasikan lebih dari 700+ outlet di 110+ kota di Indonesia dan terus bersiap membawa cita rasa lokal ke panggung internasional.</p>
          </div>
        </div>
      </li>
    </ol>  
</section>
  
<?= $this->endSection() ?>