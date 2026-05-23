<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'App') ?></title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-slate-100 text-slate-800 min-h-screen">

  <nav class="bg-indigo-600 text-white px-6 py-4 shadow">
    <div class="max-w-5xl mx-auto flex items-center justify-between">
      <span class="font-semibold text-lg tracking-tight">Sistem Mahasiswa</span>
      <a href="/mahasiswa" class="text-indigo-100 hover:text-white text-sm">Data Mahasiswa</a>
    </div>
  </nav>

  <main class="max-w-5xl mx-auto px-4 py-8">
    <?= $this->renderSection('content') ?>
  </main>

</body>

</html>