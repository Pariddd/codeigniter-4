<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Visi & Misi</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    *,
    *::before,
    *::after {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --bg: #faf9f7;
      --bg-card: #ffffff;
      --accent: #1a3a5c;
      --accent-light: #2e6da4;
      --gold: #c9a84c;
      --gold-light: rgba(201, 168, 76, 0.12);
      --text-primary: #1a1a2e;
      --text-body: #3d4252;
      --text-muted: #8b8fa8;
      --border: rgba(26, 58, 92, 0.1);
      --radius: 16px;
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: var(--bg);
      color: var(--text-primary);
      min-height: 100vh;
    }

    /* ── hero banner ── */
    .hero {
      background: var(--accent);
      padding: 72px 24px 80px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background:
        radial-gradient(ellipse 60% 80% at 20% 50%, rgba(46, 109, 164, 0.5) 0%, transparent 70%),
        radial-gradient(ellipse 50% 60% at 80% 30%, rgba(201, 168, 76, 0.15) 0%, transparent 70%);
      pointer-events: none;
    }

    /* decorative circle */
    .hero::after {
      content: '';
      position: absolute;
      width: 380px;
      height: 380px;
      border-radius: 50%;
      border: 1px solid rgba(255, 255, 255, 0.06);
      top: -120px;
      right: -80px;
    }

    .hero-inner {
      position: relative;
      z-index: 1;
      max-width: 680px;
      margin: 0 auto;
    }

    .hero-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: .14em;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 18px;
    }

    .hero-eyebrow::before,
    .hero-eyebrow::after {
      content: '';
      display: block;
      width: 28px;
      height: 1px;
      background: var(--gold);
      opacity: .6;
    }

    .hero h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(32px, 5vw, 48px);
      font-weight: 700;
      color: #ffffff;
      line-height: 1.18;
      margin-bottom: 14px;
    }

    .hero p {
      font-size: 15px;
      color: rgba(255, 255, 255, 0.55);
      line-height: 1.7;
    }

    /* ── main content ── */
    .content {
      max-width: 860px;
      margin: 0 auto;
      padding: 60px 24px 80px;
      display: flex;
      flex-direction: column;
      gap: 32px;
    }

    /* ── card base ── */
    .card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      overflow: hidden;
      box-shadow: 0 2px 20px rgba(26, 58, 92, 0.06);
    }

    /* ── card header ── */
    .card-header {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 24px 28px;
      border-bottom: 1px solid var(--border);
    }

    .card-icon {
      width: 42px;
      height: 42px;
      border-radius: 10px;
      background: var(--gold-light);
      border: 1px solid rgba(201, 168, 76, 0.25);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      font-size: 20px;
    }

    .card-header-text .kicker {
      font-size: 10px;
      font-weight: 600;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 3px;
    }

    .card-header-text h2 {
      font-family: 'Playfair Display', serif;
      font-size: 20px;
      font-weight: 700;
      color: var(--accent);
    }

    /* ── visi body ── */
    .visi-body {
      padding: 32px 28px;
    }

    .visi-quote {
      font-family: 'Playfair Display', serif;
      font-style: italic;
      font-size: clamp(17px, 2.5vw, 20px);
      line-height: 1.7;
      color: var(--text-body);
      border-left: 3px solid var(--gold);
      padding-left: 20px;
    }

    /* ── misi body ── */
    .misi-body {
      padding: 28px 28px 32px;
    }

    .misi-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .misi-item {
      display: flex;
      align-items: flex-start;
      gap: 16px;
    }

    .misi-num {
      flex-shrink: 0;
      width: 30px;
      height: 30px;
      border-radius: 8px;
      background: var(--accent);
      color: #fff;
      font-size: 12px;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-top: 1px;
    }

    .misi-text {
      font-size: 14.5px;
      line-height: 1.75;
      color: var(--text-body);
      padding-top: 4px;
    }

    /* ── tujuan / nilai ── */
    .grid-two {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 32px;
    }

    @media (max-width: 620px) {
      .grid-two {
        grid-template-columns: 1fr;
      }
    }

    .nilai-grid {
      padding: 28px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    @media (max-width: 480px) {
      .nilai-grid {
        grid-template-columns: 1fr;
      }
    }

    .nilai-chip {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px 14px;
      background: var(--bg);
      border: 1px solid var(--border);
      border-radius: 10px;
      font-size: 13px;
      font-weight: 500;
      color: var(--text-primary);
    }

    .nilai-chip .dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--gold);
      flex-shrink: 0;
    }

    .tujuan-body {
      padding: 28px;
    }

    .tujuan-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .tujuan-list li {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      font-size: 14px;
      line-height: 1.7;
      color: var(--text-body);
    }

    .tujuan-list li::before {
      content: '→';
      color: var(--accent-light);
      font-weight: 700;
      flex-shrink: 0;
      margin-top: 1px;
    }

    /* ── footer note ── */
    .footer-note {
      text-align: center;
      font-size: 12px;
      color: var(--text-muted);
      padding-top: 8px;
    }
  </style>
</head>

<body>

  <!-- ── Hero ── -->
  <div class="hero">
    <div class="hero-inner">
      <div class="hero-eyebrow">Profil Institusi</div>
      <h1>Visi &amp; Misi</h1>
      <p>Landasan arah, tujuan, dan nilai-nilai yang mendasari seluruh kegiatan akademik dan kelembagaan.</p>
    </div>
  </div>

  <!-- ── Content ── -->
  <div class="content">

    <!-- Visi -->
    <div class="card">
      <div class="card-header">
        <div class="card-icon">🎯</div>
        <div class="card-header-text">
          <div class="kicker">Arah & Cita-cita</div>
          <h2>Visi</h2>
        </div>
      </div>
      <div class="visi-body">
        <p class="visi-quote">
          Menjadi program studi unggulan yang menghasilkan lulusan berkarakter, kompeten di bidang teknologi informasi, dan mampu bersaing di tingkat nasional maupun internasional pada tahun 2030.
        </p>
      </div>
    </div>

    <!-- Misi -->
    <div class="card">
      <div class="card-header">
        <div class="card-icon">🚀</div>
        <div class="card-header-text">
          <div class="kicker">Langkah & Komitmen</div>
          <h2>Misi</h2>
        </div>
      </div>
      <div class="misi-body">
        <ul class="misi-list">
          <?php
          $misi = [
            'Menyelenggarakan pendidikan berkualitas tinggi berbasis kurikulum yang adaptif terhadap perkembangan teknologi informasi.',
            'Melaksanakan penelitian inovatif yang relevan dengan kebutuhan masyarakat dan industri teknologi.',
            'Menjalin kemitraan strategis dengan dunia industri, pemerintah, dan institusi pendidikan tinggi lainnya.',
            'Membentuk lulusan yang berintegritas, mandiri, dan bertanggung jawab terhadap lingkungan serta masyarakat.',
            'Mengembangkan sumber daya manusia yang profesional dan berkompetensi tinggi di bidangnya.',
          ];
          foreach ($misi as $i => $item) :
          ?>
            <li class="misi-item">
              <span class="misi-num"><?= $i + 1 ?></span>
              <span class="misi-text"><?= esc($item) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <!-- Tujuan & Nilai -->
    <div class="grid-two">

      <!-- Tujuan -->
      <div class="card">
        <div class="card-header">
          <div class="card-icon">📌</div>
          <div class="card-header-text">
            <div class="kicker">Sasaran</div>
            <h2>Tujuan</h2>
          </div>
        </div>
        <div class="tujuan-body">
          <ul class="tujuan-list">
            <?php
            $tujuan = [
              'Menghasilkan lulusan yang siap kerja dan berdaya saing tinggi.',
              'Meningkatkan jumlah publikasi ilmiah bertaraf nasional dan internasional.',
              'Memperluas jaringan kerjasama dengan mitra industri dan akademik.',
              'Mendorong budaya riset dan inovasi di lingkungan kampus.',
            ];
            foreach ($tujuan as $item) :
            ?>
              <li><?= esc($item) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

      <!-- Nilai -->
      <div class="card">
        <div class="card-header">
          <div class="card-icon">⭐</div>
          <div class="card-header-text">
            <div class="kicker">Landasan</div>
            <h2>Nilai Utama</h2>
          </div>
        </div>
        <div class="nilai-grid">
          <?php
          $nilai = [
            'Integritas',
            'Inovasi',
            'Kolaborasi',
            'Profesionalisme',
            'Kemandirian',
            'Tanggung Jawab',
          ];
          foreach ($nilai as $n) :
          ?>
            <div class="nilai-chip">
              <span class="dot"></span>
              <?= esc($n) ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

    </div><!-- /grid-two -->

    <p class="footer-note">Ditetapkan oleh Senat Akademik &mdash; berlaku hingga ditinjau kembali.</p>

  </div><!-- /content -->

</body>

</html>