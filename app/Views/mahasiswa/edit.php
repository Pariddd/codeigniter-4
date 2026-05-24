<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="max-w-xl mx-auto">
  <div class="flex flex-col gap-1 mb-6">
    <a href="/mahasiswa" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-400 hover:text-indigo-600 transition w-fit">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
      </svg>
      Kembali
    </a>
    <div class="flex items-center gap-2 mt-1">
      <h1 class="text-xl font-bold text-slate-950 tracking-tight"><?= esc($title) ?></h1>
    </div>
  </div>

  <?php if (session()->getFlashdata('errors')): ?>
    <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-xl mb-6 text-sm shadow-sm flex gap-3">
      <div class="text-rose-500 shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
        </svg>
      </div>
      <div>
        <h5 class="font-semibold text-rose-900 mb-1">Gagal memperbarui data:</h5>
        <ul class="list-disc list-inside space-y-1 text-rose-700/90 text-xs">
          <?php foreach (session()->getFlashdata('errors') as $err): ?>
            <li><?= esc($err) ?></li>
          <?php endforeach ?>
        </ul>
      </div>
    </div>
  <?php endif ?>

  <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
    <form action="/mahasiswa/update/<?= $mahasiswa['id'] ?>" method="post" class="space-y-5">
      <?= csrf_field() ?>

      <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nomor Induk Mahasiswa (NIM)</label>
        <input type="text" name="nim" value="<?= old('nim', $mahasiswa['nim']) ?>" placeholder="Contoh: 210401001"
          class="w-full border border-slate-200 rounded-lg px-3.5 py-2.5 text-sm font-mono text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition">
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
        <input type="text" name="nama" value="<?= old('nama', $mahasiswa['nama']) ?>" placeholder="Masukkan nama lengkap"
          class="w-full border border-slate-200 rounded-lg px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition">
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Jurusan / Program Studi</label>
        <input type="text" name="jurusan" value="<?= old('jurusan', $mahasiswa['jurusan']) ?>" placeholder="Contoh: Teknik Informatika"
          class="w-full border border-slate-200 rounded-lg px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition">
      </div>

      <div>
        <div class="flex items-center justify-between mb-1.5">
          <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Alamat Rumah</label>
          <span class="text-xs text-slate-400 font-medium italic">Opsional</span>
        </div>
        <textarea name="alamat" rows="3" placeholder="Tuliskan alamat domisili lengkap..."
          class="w-full border border-slate-200 rounded-lg px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition"><?= old('alamat', $mahasiswa['alamat']) ?></textarea>
      </div>

      <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
        <a href="/mahasiswa"
          class="inline-flex items-center justify-center bg-slate-50 hover:bg-slate-100 active:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-lg border border-slate-200 transition">
          Batal
        </a>
        <button type="submit"
          class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white text-sm font-semibold px-6 py-2.5 rounded-lg shadow-sm shadow-indigo-100 transition">
          Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>