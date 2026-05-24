<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Sistem Akademik') ?></title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen antialiased flex flex-col">
  <nav class="bg-white border-b border-slate-200/80 sticky top-0 z-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
      <div class="flex items-center justify-center h-16">
        <div class="flex items-center gap-3">
          <div class="bg-indigo-600 text-white p-2 rounded-xl flex items-center justify-center shadow-sm shadow-indigo-100">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A5.905 5.905 0 018 3.993h8c2.08 0 3.84 1.34 4.417 3.197m-15.482 0a50.57 50.57 0 0115.482 0m-15.482 0l-.497-.162c-.44-.143-.804-.45-1.012-.863a3.393 3.393 0 010-3.11c.208-.413.573-.72 1.012-.862l.497-.162m15.482 0l.497-.162c.44-.143.804-.45 1.012-.863a3.393 3.393 0 000-3.11 3.393 3.393 0 00-1.012-.862l-.497-.162M12 18.75V16.5m0 0V12m0 4.5w3.5m-3.5 0H8.5" />
            </svg>
          </div>
          <span class="font-bold text-slate-900 tracking-tight text-base sm:text-lg">Sistem Mahasiswa</span>
        </div>
      </div>
    </div>
  </nav>

  <main class="flex-grow max-w-5xl w-full mx-auto px-4 sm:px-6 py-10 animate-fade-in">
    <?= $this->renderSection('content') ?>
  </main>

  <footer class="mt-auto border-t border-slate-200 bg-white py-4 text-center text-xs text-slate-400 font-medium">
    Farid Kurniawan / 230170069 / A4
  </footer>

</body>

</html>