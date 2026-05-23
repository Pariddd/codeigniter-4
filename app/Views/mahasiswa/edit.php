<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="max-w-lg">
  <div class="flex items-center gap-3 mb-6">
    <a href="/mahasiswa" class="text-slate-400 hover:text-slate-600 text-sm">← Kembali</a>
    <h1 class="text-xl font-semibold text-slate-800"><?= esc($title) ?></h1>
  </div>

  <?php if (session()->getFlashdata('errors')): ?>
    <div class="bg-rose-50 border border-rose-300 text-rose-700 px-4 py-3 rounded mb-4 text-sm">
      <ul class="list-disc list-inside space-y-1">
        <?php foreach (session()->getFlashdata('errors') as $err): ?>
          <li><?= esc($err) ?></li>
        <?php endforeach ?>
      </ul>
    </div>
  <?php endif ?>

  <div class="bg-white rounded shadow p-6">
    <form action="/mahasiswa/update/<?= $mahasiswa['id'] ?>" method="post" class="space-y-4">
      <?= csrf_field() ?>

      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">NIM</label>
        <input type="text" name="nim"
          value="<?= old('nim', $mahasiswa['nim']) ?>"
          class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
      </div>

      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nama</label>
        <input type="text" name="nama"
          value="<?= old('nama', $mahasiswa['nama']) ?>"
          class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
      </div>

      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Jurusan</label>
        <input type="text" name="jurusan"
          value="<?= old('jurusan', $mahasiswa['jurusan']) ?>"
          class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
      </div>

      <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Alamat <span class="text-slate-400 font-normal">(opsional)</span></label>
        <textarea name="alamat" rows="3"
          class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400"><?= old('alamat', $mahasiswa['alamat']) ?></textarea>
      </div>

      <div class="flex gap-3 pt-2">
        <button type="submit"
          class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-5 py-2 rounded">
          Update
        </button>
        <a href="/mahasiswa"
          class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-5 py-2 rounded">
          Batal
        </a>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>