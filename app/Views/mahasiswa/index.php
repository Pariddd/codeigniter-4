<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
  <div>
    <h1 class="text-2xl font-bold text-slate-900 tracking-tight"><?= esc($title) ?></h1>
    <p class="text-sm text-slate-500 mt-1">Kelola data mahasiswa, jurusan, dan informasi akademik.</p>
  </div>
  <a href="/mahasiswa/create"
    class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm shadow-indigo-100 transition-all duration-200 gap-2">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
      <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
    </svg>
    Tambah Mahasiswa
  </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div id="flash-message" class="flex items-center justify-between bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl mb-6 text-sm shadow-sm transition-all duration-300">
    <div class="flex items-center gap-2.5">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-emerald-600">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <span><?= esc(session()->getFlashdata('success')) ?></span>
    </div>
    <button onclick="document.getElementById('flash-message').style.display='none'" class="text-emerald-500 hover:text-emerald-700 transition">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>
  </div>
<?php endif ?>

<div class="mb-6 bg-white p-4 rounded-xl border border-slate-100 shadow-sm flex flex-wrap items-center justify-between gap-4">
  <form method="get" action="/mahasiswa" class="flex items-center gap-2 w-full sm:w-auto">
    <div class="relative w-full sm:w-80">
      <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.603 10.602z" />
        </svg>
      </span>
      <input type="text" name="search" value="<?= esc($keyword) ?>"
        placeholder="Cari nama atau NIM..."
        class="border border-slate-200 rounded-lg pl-9 pr-4 py-2 text-sm w-full focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition">
    </div>
    <button type="submit"
      class="bg-slate-800 hover:bg-slate-900 active:bg-slate-950 text-white text-sm font-medium px-4 py-2 rounded-lg shadow-sm transition">
      Cari
    </button>
    <?php if ($keyword): ?>
      <a href="/mahasiswa" class="text-sm font-medium text-rose-500 hover:text-rose-600 transition ml-1">Reset</a>
    <?php endif ?>
  </form>

  <div class="text-xs text-slate-400 font-medium">
    Total Data: <span class="text-slate-700"><?= count($mahasiswa) ?></span>
  </div>
</div>

<div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold text-xs tracking-wider uppercase">
        <tr>
          <th class="px-6 py-3.5 text-center w-16">NO</th>
          <th class="px-6 py-3.5">NIM</th>
          <th class="px-6 py-3.5">Nama</th>
          <th class="px-6 py-3.5">Jurusan</th>
          <th class="px-6 py-3.5">Alamat</th>
          <th class="px-6 py-3.5 text-center w-40">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php if (empty($mahasiswa)): ?>
          <tr>
            <td colspan="6" class="px-6 py-12 text-center">
              <div class="flex flex-col items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-slate-300">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m16.5 0a1.5 1.5 0 00-1.5-1.5h-2.943c-.833 0-1.598-.477-1.968-1.22l-.421-.841c-.28-.56-.849-.913-1.477-.913h-3.24c-.628 0-1.197.353-1.477.913l-.421.841c-.37.743-1.135 1.22-1.968 1.22H5.25A1.5 1.5 0 003.75 7.5m16.5 0V5.25A2.25 2.25 0 0018 3H6a2.25 2.25 0 00-2.25 2.25V7.5m10.5-1.125h.008v.008h-.008V6.375zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
                <p class="text-slate-400 font-medium">Tidak ada data mahasiswa ditemukan.</p>
              </div>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($mahasiswa as $i => $mhs): ?>
            <tr class="hover:bg-slate-50/70 transition-colors duration-150">
              <td class="px-6 py-4 text-center text-slate-400 font-medium"><?= $i + 1 ?></td>
              <td class="px-6 py-4 font-mono text-xs text-slate-700 tracking-wide"><?= esc($mhs['nim']) ?></td>
              <td class="px-6 py-4">
                <div class="font-semibold text-slate-800"><?= esc($mhs['nama']) ?></div>
              </td>
              <td class="px-6 py-4">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800">
                  <?= esc($mhs['jurusan']) ?>
                </span>
              </td>
              <td class="px-6 py-4 text-slate-500 max-w-xs truncate"><?= esc($mhs['alamat'] ?? '-') ?></td>
              <td class="px-6 py-4 text-center">
                <div class="flex items-center justify-center gap-2">
                  <a href="/mahasiswa/edit/<?= $mhs['id'] ?>"
                    class="inline-flex items-center justify-center bg-amber-50 hover:bg-amber-100 active:bg-amber-200 text-amber-700 text-xs font-semibold px-2.5 py-1.5 rounded-lg border border-amber-200/60 transition duration-150">
                    Edit
                  </a>
                  <a href="/mahasiswa/delete/<?= $mhs['id'] ?>"
                    onclick="return confirm('Hapus data <?= esc($mhs['nama']) ?>?')"
                    class="inline-flex items-center justify-center bg-rose-50 hover:bg-rose-100 active:bg-rose-200 text-rose-600 text-xs font-semibold px-2.5 py-1.5 rounded-lg border border-rose-200/60 transition duration-150">
                    Hapus
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach ?>
        <?php endif ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>