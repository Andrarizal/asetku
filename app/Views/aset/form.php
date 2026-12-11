<?= $this->extend('layout/main') ?>

<?= $this->section('judul') ?>
<?= $mode === 'ubah' ? 'Ubah aset' : 'Tambah aset' ?>
<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<?php
    $galat = validation_errors();
    $nilai = static function (string $kolom, string $bawaan = ''): string {
        $lama = old($kolom, null, false);

        if ($lama === null) {
            return $bawaan;
        }

        return (string) $lama;
    };

    $kode        = $nilai('kode_aset', $aset['kode_aset'] ?? '');
    $nama        = $nilai('nama_aset', $aset['nama_aset'] ?? '');
    $lokasi      = $nilai('lokasi', $aset['lokasi'] ?? '');
    $kondisi     = $nilai('kondisi', $aset['kondisi'] ?? '');
    $keterangan  = $nilai('keterangan', $aset['keterangan'] ?? '');
    $aksi        = $mode === 'ubah'
        ? site_url('aset/ubah/' . $aset['id'])
        : site_url('aset');
    $opsiKondisi = ['baik' => 'Baik', 'rusak' => 'Rusak'];
    $kelas       = static function (string $kolom) use ($galat): string {
        return isset($galat[$kolom]) ? 'form-control is-invalid' : 'form-control';
    };
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex flex-column flex-sm-row flex-wrap justify-content-between align-items-stretch align-items-sm-start gap-3 mb-3">
            <div>
                <h1 class="h3 mb-1"><?= $mode === 'ubah' ? 'Ubah aset' : 'Tambah aset' ?></h1>
                <p class="text-secondary mb-0">Kode, nama, dan lokasi wajib diisi. Kondisi hanya baik atau rusak. Kode aset tidak boleh kembar.</p>
            </div>
            <?php if ($mode === 'ubah') : ?>
                <a class="btn btn-outline-secondary w-100 w-sm-auto" href="<?= site_url('/') ?>">Kembali</a>
            <?php endif ?>
        </div>

        <?php if ($galat !== []) : ?>
            <div class="alert alert-danger" role="alert">Ada isian yang belum sesuai. Periksa pesan di tiap kolom. Isian Anda tetap ada.</div>
        <?php endif ?>

        <div class="card shadow-sm">
            <div class="card-body">
                <form method="post" action="<?= esc($aksi) ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label" for="kode_aset">Kode aset<span class="bintang-wajib" aria-hidden="true">*</span></label>
                        <input
                            id="kode_aset"
                            name="kode_aset"
                            type="text"
                            maxlength="20"
                            value="<?= esc($kode) ?>"
                            required
                            placeholder="PC001"
                            class="<?= $kelas('kode_aset') ?>"
                            <?= isset($galat['kode_aset']) ? 'aria-invalid="true" aria-describedby="err-kode"' : '' ?>
                        >
                        <div class="form-text">Wajib, unik, maksimal 20 karakter. Contoh: PC001.</div>
                        <?php if (isset($galat['kode_aset'])) : ?>
                            <div class="invalid-feedback d-block" id="err-kode"><?= esc($galat['kode_aset']) ?></div>
                        <?php endif ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="nama_aset">Nama aset<span class="bintang-wajib" aria-hidden="true">*</span></label>
                        <input
                            id="nama_aset"
                            name="nama_aset"
                            type="text"
                            maxlength="150"
                            value="<?= esc($nama) ?>"
                            required
                            placeholder="Komputer admin rekam medis"
                            class="<?= $kelas('nama_aset') ?>"
                            <?= isset($galat['nama_aset']) ? 'aria-invalid="true" aria-describedby="err-nama"' : '' ?>
                        >
                        <?php if (isset($galat['nama_aset'])) : ?>
                            <div class="invalid-feedback d-block" id="err-nama"><?= esc($galat['nama_aset']) ?></div>
                        <?php endif ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="lokasi">Lokasi<span class="bintang-wajib" aria-hidden="true">*</span></label>
                            <input
                                id="lokasi"
                                name="lokasi"
                                type="text"
                                maxlength="100"
                                value="<?= esc($lokasi) ?>"
                                required
                                placeholder="Ruang Rekam Medis"
                                class="<?= $kelas('lokasi') ?>"
                                <?= isset($galat['lokasi']) ? 'aria-invalid="true" aria-describedby="err-lokasi"' : '' ?>
                            >
                            <?php if (isset($galat['lokasi'])) : ?>
                                <div class="invalid-feedback d-block" id="err-lokasi"><?= esc($galat['lokasi']) ?></div>
                            <?php endif ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="kondisi">Kondisi<span class="bintang-wajib" aria-hidden="true">*</span></label>
                            <select
                                id="kondisi"
                                name="kondisi"
                                required
                                class="<?= isset($galat['kondisi']) ? 'form-select is-invalid' : 'form-select' ?>"
                                <?= isset($galat['kondisi']) ? 'aria-invalid="true" aria-describedby="err-kondisi"' : '' ?>
                            >
                                <option value="">Pilih kondisi</option>
                                <?php foreach ($opsiKondisi as $nilaiOpsi => $labelOpsi) : ?>
                                    <option value="<?= esc($nilaiOpsi) ?>"<?= $kondisi === $nilaiOpsi ? ' selected' : '' ?>><?= esc($labelOpsi) ?></option>
                                <?php endforeach ?>
                                <?php if ($kondisi !== '' && ! isset($opsiKondisi[$kondisi])) : ?>
                                    <option value="<?= esc($kondisi) ?>" selected><?= esc($kondisi) ?> (tidak valid)</option>
                                <?php endif ?>
                            </select>
                            <?php if (isset($galat['kondisi'])) : ?>
                                <div class="invalid-feedback d-block" id="err-kondisi"><?= esc($galat['kondisi']) ?></div>
                            <?php endif ?>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="keterangan">Keterangan <span class="text-secondary fw-normal">boleh kosong</span></label>
                        <textarea
                            id="keterangan"
                            name="keterangan"
                            rows="4"
                            class="<?= isset($galat['keterangan']) ? 'form-control is-invalid' : 'form-control' ?>"
                            <?= isset($galat['keterangan']) ? 'aria-invalid="true" aria-describedby="err-ket"' : '' ?>
                        ><?= esc($keterangan) ?></textarea>
                        <?php if (isset($galat['keterangan'])) : ?>
                            <div class="invalid-feedback d-block" id="err-ket"><?= esc($galat['keterangan']) ?></div>
                        <?php endif ?>
                    </div>

                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <button class="btn btn-primary w-100 w-sm-auto" type="submit"><?= $mode === 'ubah' ? 'Simpan perubahan' : 'Simpan aset' ?></button>
                        <?php if ($mode === 'tambah') : ?>
                            <a class="btn btn-outline-secondary w-100 w-sm-auto" href="<?= site_url('/') ?>">Batal</a>
                        <?php endif ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
