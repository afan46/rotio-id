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
                <div class="icon-box icon-box-primary"><i class="bi bi-calendar-check"></i></div>
                <div>
                  <strong class="text-navy d-block">Since <?= FOUNDED_YEAR ?></strong>
                  <small class="text-slate"><?= date('Y') - FOUNDED_YEAR ?> years operating</small>
              </div>
              </div>
            </div>
            <div class="col-6">
              <div class="d-flex align-items-center gap-3">
                <div class="icon-box icon-box-success"><i class="bi bi-geo-alt"></i></div>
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



  <!-- TEAM -->
  <section class="section">
    <div class="container">
      <div class="row section-header justify-content-center text-center">
        <div class="col-lg-7 reveal">
          <span class="eyebrow">Leadership</span>
          <h2 class="section-title">Meet the people steering the ship</h2>
        </div>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-3 reveal">
          <div class="card-premium text-center">
            <img src="https://i.pravatar.cc/160?img=8" class="rounded-circle mb-3" style="width:96px;height:96px;object-fit:cover;" alt="Daniel Hwang, CEO">
            <h3 class="card-title">Daniel Hwang</h3>
            <p class="text-primary-custom fw-semibold mb-2">CEO &amp; Co-Founder</p>
            <p class="small">Formerly led product at two YC-backed startups before founding Nexora.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="card-premium text-center">
            <img src="https://i.pravatar.cc/160?img=47" class="rounded-circle mb-3" style="width:96px;height:96px;object-fit:cover;" alt="Priya Nair, Head of Design">
            <h3 class="card-title">Priya Nair</h3>
            <p class="text-primary-custom fw-semibold mb-2">Head of Design</p>
            <p class="small">Leads the design system practice and a team of 14 product designers.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="card-premium text-center">
            <img src="https://i.pravatar.cc/160?img=52" class="rounded-circle mb-3" style="width:96px;height:96px;object-fit:cover;" alt="Marcus Lee, Head of Engineering">
            <h3 class="card-title">Marcus Lee</h3>
            <p class="text-primary-custom fw-semibold mb-2">Head of Engineering</p>
            <p class="small">Oversees architecture and DevOps across all active client builds.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="card-premium text-center">
            <img src="https://i.pravatar.cc/160?img=25" class="rounded-circle mb-3" style="width:96px;height:96px;object-fit:cover;" alt="Anna Kowalski, Client Success Lead">
            <h3 class="card-title">Anna Kowalski</h3>
            <p class="text-primary-custom fw-semibold mb-2">Client Success Lead</p>
            <p class="small">Your main point of contact — keeps every engagement on track.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="section pt-0">
    <div class="container">
      <div class="cta-section reveal">
        <div class="row align-items-center">
          <div class="col-lg-8">
            <h2 class="mb-2">Want to work with us?</h2>
            <p class="mb-0 fs-5">We're currently accepting 3 new partners for Q3 2026.</p>
          </div>
          <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
            <a href="contact.html" class="btn btn-primary btn-lg-custom">Get in Touch <i class="bi bi-arrow-right ms-1"></i></a>
          </div>
        </div>
      </div>
    </div>
  </section>
  
<?= $this->endSection() ?>