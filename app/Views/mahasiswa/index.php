<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="flex items-center justify-between mb-6">
  <h1 class="text-xl font-semibold text-slate-800"><?= esc($title) ?></h1>
  <a href="/mahasiswa/create"
    class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded">
    + Tambah
  </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="bg-emerald-50 border border-emerald-300 text-emerald-700 px-4 py-3 rounded mb-4 text-sm">
    <?= esc(session()->getFlashdata('success')) ?>
  </div>
<?php endif ?>

<form method="get" action="/mahasiswa" class="mb-4 flex gap-2">
  <input type="text" name="search" value="<?= esc($keyword) ?>"
    placeholder="Cari nama atau NIM..."
    class="border border-slate-300 rounded px-3 py-2 text-sm w-64 focus:outline-none focus:ring-2 focus:ring-indigo-400">
  <button type="submit"
    class="bg-slate-700 hover:bg-slate-800 text-white text-sm px-4 py-2 rounded">
    Cari
  </button>
  <?php if ($keyword): ?>
    <a href="/mahasiswa" class="text-sm text-slate-500 hover:text-slate-700 self-center ml-1">Reset</a>
  <?php endif ?>
</form>

<div class="bg-white rounded shadow overflow-hidden">
  <table class="w-full text-sm">
    <thead class="bg-slate-100 text-slate-600 uppercase text-xs">
      <tr>
        <th class="px-4 py-3 text-left">#</th>
        <th class="px-4 py-3 text-left">NIM</th>
        <th class="px-4 py-3 text-left">Nama</th>
        <th class="px-4 py-3 text-left">Jurusan</th>
        <th class="px-4 py-3 text-left">Alamat</th>
        <th class="px-4 py-3 text-center">Aksi</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-slate-100">
      <?php if (empty($mahasiswa)): ?>
        <tr>
          <td colspan="6" class="px-4 py-6 text-center text-slate-400">
            Tidak ada data ditemukan.
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($mahasiswa as $i => $mhs): ?>
          <tr class="hover:bg-slate-50">
            <td class="px-4 py-3 text-slate-400"><?= $i + 1 ?></td>
            <td class="px-4 py-3 font-mono"><?= esc($mhs['nim']) ?></td>
            <td class="px-4 py-3 font-medium"><?= esc($mhs['nama']) ?></td>
            <td class="px-4 py-3"><?= esc($mhs['jurusan']) ?></td>
            <td class="px-4 py-3 text-slate-500"><?= esc($mhs['alamat'] ?? '-') ?></td>
            <td class="px-4 py-3 text-center space-x-2">
              <a href="/mahasiswa/edit/<?= $mhs['id'] ?>"
                class="inline-block bg-amber-400 hover:bg-amber-500 text-white text-xs font-medium px-3 py-1 rounded">
                Edit
              </a>
              <a href="/mahasiswa/delete/<?= $mhs['id'] ?>"
                onclick="return confirm('Hapus data <?= esc($mhs['nama']) ?>?')"
                class="inline-block bg-rose-500 hover:bg-rose-600 text-white text-xs font-medium px-3 py-1 rounded">
                Hapus
              </a>
            </td>
          </tr>
        <?php endforeach ?>
      <?php endif ?>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?>