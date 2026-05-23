<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *,
    *::before,
    *::after {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --bg: #0f1117;
      --bg-card: #181c27;
      --bg-row-alt: #1c2030;
      --accent: #4f8ef7;
      --accent-glow: rgba(79, 142, 247, 0.15);
      --text-primary: #e8eaf0;
      --text-muted: #6b7280;
      --border: rgba(255, 255, 255, 0.07);
      --radius: 14px;
      --danger: #f87171;
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: var(--bg);
      color: var(--text-primary);
      min-height: 100vh;
      padding: 48px 24px;
    }

    .container {
      max-width: 980px;
      margin: 0 auto;
    }

    /* ── header ── */
    .page-header {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 20px;
      margin-bottom: 28px;
    }

    .page-header-left .label {
      font-size: 11px;
      font-weight: 600;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: var(--accent);
      margin-bottom: 6px;
    }

    .page-header-left h1 {
      font-size: 26px;
      font-weight: 700;
    }

    /* ── search bar ── */
    .search-form {
      display: flex;
      gap: 8px;
    }

    .search-input {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 9px 14px;
      font-family: inherit;
      font-size: 13px;
      color: var(--text-primary);
      width: 230px;
      outline: none;
      transition: border-color .2s;
    }

    .search-input::placeholder {
      color: var(--text-muted);
    }

    .search-input:focus {
      border-color: var(--accent);
    }

    .btn {
      padding: 9px 18px;
      border-radius: 8px;
      font-family: inherit;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      border: none;
      transition: opacity .2s;
    }

    .btn:hover {
      opacity: .85;
    }

    .btn-primary {
      background: var(--accent);
      color: #fff;
    }

    .btn-ghost {
      background: transparent;
      border: 1px solid var(--border);
      color: var(--text-muted);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
    }

    /* ── search info banner ── */
    .search-banner {
      padding: 10px 16px;
      background: var(--accent-glow);
      border: 1px solid rgba(79, 142, 247, 0.2);
      border-radius: 8px;
      font-size: 13px;
      color: var(--accent);
      margin-bottom: 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    /* ── card ── */
    .card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      overflow: hidden;
    }

    /* ── table ── */
    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
    }

    thead tr {
      background: rgba(79, 142, 247, 0.08);
      border-bottom: 1px solid var(--border);
    }

    thead th {
      padding: 13px 18px;
      text-align: left;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: .08em;
      text-transform: uppercase;
      color: var(--accent);
    }

    tbody tr {
      border-bottom: 1px solid var(--border);
      transition: background .18s;
    }

    tbody tr:last-child {
      border-bottom: none;
    }

    tbody tr:nth-child(even) {
      background: var(--bg-row-alt);
    }

    tbody tr:hover {
      background: var(--accent-glow);
    }

    tbody td {
      padding: 13px 18px;
      vertical-align: middle;
    }

    /* ── kolom No ── */
    th:first-child,
    td:first-child {
      width: 52px;
      text-align: center;
    }

    .no-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 28px;
      height: 28px;
      background: var(--accent-glow);
      color: var(--accent);
      border-radius: 50%;
      font-size: 12px;
      font-weight: 600;
    }

    /* ── NIM ── */
    .nim {
      font-family: 'Courier New', monospace;
      font-size: 13px;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid var(--border);
      padding: 3px 10px;
      border-radius: 6px;
      letter-spacing: .04em;
      color: #a5b4fc;
    }

    /* ── Jurusan tag ── */
    .jurusan-tag {
      display: inline-block;
      padding: 3px 10px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 500;
      background: rgba(79, 142, 247, 0.12);
      color: var(--accent);
      border: 1px solid rgba(79, 142, 247, 0.2);
      white-space: nowrap;
    }

    /* ── Alamat ── */
    .alamat {
      font-size: 13px;
      color: var(--text-muted);
      max-width: 220px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    /* ── Nama ── */
    .nama {
      font-weight: 500;
    }

    /* ── empty state ── */
    .empty-state {
      padding: 56px 24px;
      text-align: center;
    }

    .empty-icon {
      font-size: 36px;
      margin-bottom: 12px;
    }

    .empty-state p {
      font-size: 14px;
      color: var(--text-muted);
    }

    /* ── footer ── */
    .card-footer {
      padding: 11px 18px;
      border-top: 1px solid var(--border);
      font-size: 12px;
      color: var(--text-muted);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
  </style>
</head>

<body>

  <div class="container">

    <!-- Header -->
    <div class="page-header">
      <div class="page-header-left">
        <div class="label">Sistem Informasi Akademik</div>
        <h1><?= esc($title) ?></h1>
      </div>

      <!-- Search -->
      <form class="search-form" method="get" action="">
        <input
          class="search-input"
          type="text"
          name="search"
          placeholder="Cari nama atau NIM…"
          value="<?= esc($keyword) ?>"
          autocomplete="off">
        <button class="btn btn-primary" type="submit">Cari</button>
        <?php if ($keyword !== '') : ?>
          <a class="btn btn-ghost" href="<?= base_url('mahasiswa') ?>">Reset</a>
        <?php endif ?>
      </form>
    </div>

    <!-- Search result info -->
    <?php if ($keyword !== '') : ?>
      <div class="search-banner">
        <span>Menampilkan hasil pencarian untuk: <strong><?= esc($keyword) ?></strong></span>
        <span><?= count($mahasiswa) ?> data ditemukan</span>
      </div>
    <?php endif ?>

    <!-- Table card -->
    <div class="card">
      <?php if (empty($mahasiswa)) : ?>

        <div class="empty-state">
          <div class="empty-icon">🔍</div>
          <p>Tidak ada data mahasiswa yang ditemukan.</p>
        </div>

      <?php else : ?>

        <table>
          <thead>
            <tr>
              <th>No</th>
              <th>NIM</th>
              <th>Nama</th>
              <th>Jurusan</th>
              <th>Alamat</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($mahasiswa as $i => $mhs) : ?>
              <tr>
                <td><span class="no-badge"><?= $i + 1 ?></span></td>
                <td><span class="nim"><?= esc($mhs['nim']) ?></span></td>
                <td><span class="nama"><?= esc($mhs['nama']) ?></span></td>
                <td><span class="jurusan-tag"><?= esc($mhs['jurusan']) ?></span></td>
                <td><span class="alamat" title="<?= esc($mhs['alamat']) ?>"><?= esc($mhs['alamat'] ?? '-') ?></span></td>
              </tr>
            <?php endforeach ?>
          </tbody>
        </table>

        <div class="card-footer">
          <span>Total: <strong><?= count($mahasiswa) ?></strong> mahasiswa</span>
          <?php if ($keyword !== '') : ?>
            <span>Filter aktif: "<?= esc($keyword) ?>"</span>
          <?php endif ?>
        </div>

      <?php endif ?>
    </div>

  </div>

</body>

</html>