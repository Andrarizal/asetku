<?= $this->extend('layout/main') ?>

<?= $this->section('judul') ?>Daftar aset<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<?php
    $tautanUrut = static function (string $kolom) use ($filter): string {
        $arah = ($filter['sort'] === $kolom && $filter['dir'] === 'ASC') ? 'desc' : 'asc';
        $params = array_filter([
            'q'       => $filter['q'],
            'kondisi' => $filter['kondisi'],
            'lokasi'  => $filter['lokasi'],
            'sort'    => $kolom,
            'dir'     => $arah,
        ], static fn ($nilai): bool => $nilai !== '');

        return site_url('/') . '?' . http_build_query($params);
    };

    $tandaUrut = static function (string $kolom) use ($filter): string {
        if ($filter['sort'] !== $kolom) {
            return '';
        }

        return $filter['dir'] === 'ASC' ? ' ↑' : ' ↓';
    };

    $totalSaring = $pager->getTotal();
    $halaman     = $pager->getCurrentPage();
    $dari        = $totalSaring === 0 ? 0 : (($halaman - 1) * $perPage) + 1;
    $sampai      = $totalSaring === 0 ? 0 : $dari + count($baris) - 1;
    $adaSaring   = $filter['q'] !== '' || $filter['kondisi'] !== '' || $filter['lokasi'] !== '';
    $semuaAktif  = $filter['kondisi'] === '' && $filter['lokasi'] === '' && $filter['q'] === '';
?>

<div class="d-flex flex-column flex-sm-row flex-wrap justify-content-between align-items-stretch align-items-sm-start gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Daftar aset IT</h1>
        <p class="text-secondary mb-0">Komputer, printer, switch, keyboard, dan perangkat lain yang dicatat unit IT.</p>
    </div>
    <a class="btn btn-primary w-100 w-sm-auto" href="<?= site_url('aset/tambah') ?>">Tambah aset</a>
</div>

<div class="row g-3 mb-3" aria-label="Ringkasan aset">
    <div class="col-6 col-lg-3">
        <a class="card h-100 text-decoration-none shadow-sm<?= $semuaAktif ? ' border-primary' : '' ?>" href="<?= site_url('/') ?>">
            <div class="card-body">
                <div class="text-secondary small">Semua aset</div>
                <div class="fs-3 fw-semibold"><?= esc((string) $statistik['total']) ?></div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a class="card h-100 text-decoration-none shadow-sm<?= $filter['kondisi'] === 'baik' ? ' border-success' : '' ?>" href="<?= site_url('/') ?>?kondisi=baik">
            <div class="card-body">
                <div class="text-secondary small">Kondisi baik</div>
                <div class="fs-3 fw-semibold text-success"><?= esc((string) $statistik['baik']) ?></div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a class="card h-100 text-decoration-none shadow-sm<?= $filter['kondisi'] === 'rusak' ? ' border-danger' : '' ?>" href="<?= site_url('/') ?>?kondisi=rusak">
            <div class="card-body">
                <div class="text-secondary small">Kondisi rusak</div>
                <div class="fs-3 fw-semibold text-danger"><?= esc((string) $statistik['rusak']) ?></div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="text-secondary small">Lokasi tercatat</div>
                <div class="fs-3 fw-semibold"><?= esc((string) $statistik['lokasi']) ?></div>
            </div>
        </div>
    </div>
</div>

<form class="card shadow-sm mb-3" method="get" action="<?= site_url('/') ?>">
    <div class="card-body">
        <div class="row g-3 align-items-end saring-baris">
            <div class="col-12 col-lg">
                <label class="form-label" for="q">Cari</label>
                <input class="form-control" id="q" type="search" name="q" value="<?= esc($filter['q']) ?>" placeholder="Kode, nama, lokasi, atau keterangan">
            </div>
            <div class="col-12 col-sm-6 col-lg-auto saring-pilih">
                <label class="form-label" for="kondisi-saring">Kondisi</label>
                <select class="form-select" id="kondisi-saring" name="kondisi">
                    <option value="">Semua</option>
                    <option value="baik"<?= $filter['kondisi'] === 'baik' ? ' selected' : '' ?>>Baik</option>
                    <option value="rusak"<?= $filter['kondisi'] === 'rusak' ? ' selected' : '' ?>>Rusak</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-lg-auto saring-pilih">
                <label class="form-label" for="lokasi-saring">Lokasi</label>
                <select class="form-select" id="lokasi-saring" name="lokasi">
                    <option value="">Semua lokasi</option>
                    <?php foreach ($opsiLokasi as $namaLokasi) : ?>
                        <option value="<?= esc($namaLokasi) ?>"<?= $filter['lokasi'] === $namaLokasi ? ' selected' : '' ?>><?= esc($namaLokasi) ?></option>
                    <?php endforeach ?>
                    <?php if ($filter['lokasi'] !== '' && ! in_array($filter['lokasi'], $opsiLokasi, true)) : ?>
                        <option value="<?= esc($filter['lokasi']) ?>" selected><?= esc($filter['lokasi']) ?></option>
                    <?php endif ?>
                </select>
            </div>
            <div class="col-12 col-sm-auto saring-tombol d-flex gap-2">
                <button class="btn btn-primary flex-fill" type="submit">Terapkan</button>
                <a class="btn btn-outline-secondary flex-fill" href="<?= site_url('/') ?>">Reset</a>
            </div>
        </div>
        <input type="hidden" name="sort" value="<?= esc($filter['sort']) ?>">
        <input type="hidden" name="dir" value="<?= esc(strtolower($filter['dir'])) ?>">
    </div>
</form>

<div class="row g-3">
    <div class="col-xl-9">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive tabel-aset-wrap">
                    <table class="table table-hover align-middle mb-0 tabel-aset">
                        <thead class="table-light">
                            <tr>
                                <th class="text-nowrap"><a class="link-dark link-underline-opacity-0" href="<?= esc($tautanUrut('id')) ?>">ID<?= esc($tandaUrut('id')) ?></a></th>
                                <th class="text-nowrap"><a class="link-dark link-underline-opacity-0" href="<?= esc($tautanUrut('kode_aset')) ?>">Kode<?= esc($tandaUrut('kode_aset')) ?></a></th>
                                <th class="text-nowrap"><a class="link-dark link-underline-opacity-0" href="<?= esc($tautanUrut('nama_aset')) ?>">Nama aset<?= esc($tandaUrut('nama_aset')) ?></a></th>
                                <th class="text-nowrap"><a class="link-dark link-underline-opacity-0" href="<?= esc($tautanUrut('lokasi')) ?>">Lokasi<?= esc($tandaUrut('lokasi')) ?></a></th>
                                <th class="text-nowrap"><a class="link-dark link-underline-opacity-0" href="<?= esc($tautanUrut('kondisi')) ?>">Kondisi<?= esc($tandaUrut('kondisi')) ?></a></th>
                                <th class="text-nowrap">Keterangan</th>
                                <th class="text-nowrap"><a class="link-dark link-underline-opacity-0" href="<?= esc($tautanUrut('created_at')) ?>">Dibuat<?= esc($tandaUrut('created_at')) ?></a></th>
                                <th class="text-nowrap"><a class="link-dark link-underline-opacity-0" href="<?= esc($tautanUrut('update_at')) ?>">Diubah<?= esc($tandaUrut('update_at')) ?></a></th>
                                <th class="text-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($baris === []) : ?>
                                <tr>
                                    <td class="text-center text-secondary py-4 td-kosong" colspan="9">
                                        <?php if ($statistik['total'] === 0) : ?>
                                            Belum ada aset. Mulai dengan menambah perangkat pertama.
                                        <?php else : ?>
                                            Tidak ada aset yang cocok dengan pencarian atau saringan ini.
                                        <?php endif ?>
                                    </td>
                                </tr>
                            <?php endif ?>

                            <?php foreach ($baris as $row) : ?>
                                <tr>
                                    <td class="text-secondary" data-label="ID"><span class="nilai-sel"><?= esc((string) $row['id']) ?></span></td>
                                    <td class="fw-semibold" data-label="Kode"><span class="nilai-sel"><?= esc($row['kode_aset']) ?></span></td>
                                    <td data-label="Nama aset"><span class="nilai-sel"><?= esc($row['nama_aset']) ?></span></td>
                                    <td data-label="Lokasi"><span class="nilai-sel"><?= esc($row['lokasi']) ?></span></td>
                                    <td data-label="Kondisi">
                                        <?php if ($row['kondisi'] === 'baik') : ?>
                                            <span class="badge text-bg-success">Baik</span>
                                        <?php else : ?>
                                            <span class="badge text-bg-danger">Rusak</span>
                                        <?php endif ?>
                                    </td>
                                    <td class="text-secondary small" data-label="Keterangan">
                                        <span class="nilai-sel">
                                            <?php if ($row['keterangan'] === null || $row['keterangan'] === '') : ?>
                                                —
                                            <?php else : ?>
                                                <?= nl2br(esc($row['keterangan'])) ?>
                                            <?php endif ?>
                                        </span>
                                    </td>
                                    <td class="text-nowrap small" data-label="Dibuat"><span class="nilai-sel"><?= esc(date('d/m/Y H:i', strtotime($row['created_at']))) ?></span></td>
                                    <td class="text-nowrap small" data-label="Diubah"><span class="nilai-sel"><?= esc(date('d/m/Y H:i', strtotime($row['update_at']))) ?></span></td>
                                    <td class="text-nowrap td-aksi" data-label="Aksi">
                                        <span class="nilai-sel aksi-sel">
                                        <a
                                            class="btn btn-sm btn-outline-primary"
                                            href="<?= site_url('aset/ubah/' . $row['id']) ?>"
                                            data-bs-toggle="tooltip"
                                            data-bs-title="Ubah"
                                            aria-label="Ubah"
                                        ><i class="bi bi-pencil"></i></a>
                                        <form
                                            class="form-hapus d-inline"
                                            method="post"
                                            action="<?= site_url('aset/hapus/' . $row['id']) ?>"
                                            data-kode="<?= esc($row['kode_aset'], 'attr') ?>"
                                            data-nama="<?= esc($row['nama_aset'], 'attr') ?>"
                                        >
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="kembali" value="<?= esc($queryString, 'attr') ?>">
                                            <button
                                                class="btn btn-sm btn-outline-danger"
                                                type="submit"
                                                data-bs-toggle="tooltip"
                                                data-bs-title="Hapus"
                                                aria-label="Hapus"
                                            ><i class="bi bi-trash"></i></button>
                                        </form>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2 mt-3">
                    <p class="text-secondary small mb-0">
                        <?php if ($totalSaring === 0) : ?>
                            Tidak ada baris untuk ditampilkan.
                        <?php else : ?>
                            Menampilkan <?= esc((string) $dari) ?>–<?= esc((string) $sampai) ?> dari <?= esc((string) $totalSaring) ?> aset<?= $adaSaring ? ' hasil saringan' : '' ?>.
                        <?php endif ?>
                    </p>
                    <?php if ($pager->getPageCount() > 1) : ?>
                        <?= $pager->links('default', 'aset') ?>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h6">Per lokasi</h2>
                <?php if ($daftarLokasi === []) : ?>
                    <p class="text-secondary small mb-0">Lokasi muncul setelah ada aset.</p>
                <?php else : ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($daftarLokasi as $item) : ?>
                            <li class="list-group-item px-0">
                                <a class="d-flex justify-content-between gap-3 text-decoration-none" href="<?= site_url('/') . '?' . http_build_query(['lokasi' => $item['lokasi']]) ?>">
                                    <span class="text-break"><?= esc($item['lokasi']) ?></span>
                                    <span class="fw-semibold flex-shrink-0"><?= esc((string) $item['jumlah']) ?></span>
                                </a>
                                <?php if ((int) $item['rusak'] > 0) : ?>
                                    <div class="small text-danger"><?= esc((string) (int) $item['rusak']) ?> rusak</div>
                                <?php endif ?>
                            </li>
                        <?php endforeach ?>
                    </ul>
                <?php endif ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="dialog-hapus" tabindex="-1" aria-labelledby="judul-hapus" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="judul-hapus">Yakin mau menghapus aset ini?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                Aset bernama <strong data-isi-nama></strong> dengan kode <strong data-isi-kode></strong> akan hilang dari daftar. Setelah dihapus, data ini tidak bisa dikembalikan.
            </div>
            <div class="modal-footer flex-column flex-sm-row">
                <button class="btn btn-outline-secondary w-100 w-sm-auto" type="button" data-batal data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-danger w-100 w-sm-auto" type="button" data-ya>Ya, hapus</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
