<?php

namespace App\Controllers;

use App\Models\AsetModel;

class AsetController extends BaseController
{
    private const PER_PAGE = 8;

    /** @var list<string> */
    private const KOLOM_URUT = [
        'id',
        'kode_aset',
        'nama_aset',
        'lokasi',
        'kondisi',
        'created_at',
        'update_at',
    ];

    public function index()
    {
        $filter = $this->filter();
        $model  = $this->modelTersaring($filter);
        $baris  = $model->paginate(self::PER_PAGE);
        $pager  = $model->pager;
        $pager->only(['q', 'kondisi', 'lokasi', 'sort', 'dir']);

        $db = db_connect();

        $statistik = [
            'total'  => $db->table('aset')->countAllResults(),
            'baik'   => $db->table('aset')->where('kondisi', 'baik')->countAllResults(),
            'rusak'  => $db->table('aset')->where('kondisi', 'rusak')->countAllResults(),
            'lokasi' => (int) ($db->query('SELECT COUNT(DISTINCT lokasi) AS jumlah FROM aset')->getRow()->jumlah ?? 0),
        ];

        $daftarLokasi = $db->table('aset')
            ->select('lokasi, COUNT(*) AS jumlah, SUM(CASE WHEN kondisi = "rusak" THEN 1 ELSE 0 END) AS rusak', false)
            ->groupBy('lokasi')
            ->orderBy('jumlah', 'DESC')
            ->orderBy('lokasi', 'ASC')
            ->get()
            ->getResultArray();

        $opsiLokasi = array_column(
            $db->table('aset')->select('lokasi')->distinct()->orderBy('lokasi', 'ASC')->get()->getResultArray(),
            'lokasi'
        );

        return view('aset/index', [
            'baris'         => $baris,
            'pager'         => $pager,
            'filter'        => $filter,
            'statistik'     => $statistik,
            'daftarLokasi'  => $daftarLokasi,
            'opsiLokasi'    => $opsiLokasi,
            'perPage'     => self::PER_PAGE,
            'queryString' => $this->queryString($filter, true),
        ]);
    }

    public function tambah()
    {
        return view('aset/form', [
            'aset' => null,
            'mode' => 'tambah',
        ]);
    }

    public function simpan()
    {
        return $this->simpanData(null);
    }

    public function ubah(int $id)
    {
        $aset = (new AsetModel())->find($id);

        if ($aset === null) {
            return redirect()->to(site_url('/'))->with('error', 'Aset tidak ditemukan.');
        }

        return view('aset/form', [
            'aset' => $aset,
            'mode' => 'ubah',
        ]);
    }

    public function perbarui(int $id)
    {
        $aset = (new AsetModel())->find($id);

        if ($aset === null) {
            return redirect()->to(site_url('/'))->with('error', 'Aset tidak ditemukan.');
        }

        return $this->simpanData($aset);
    }

    public function hapus(int $id)
    {
        $model = new AsetModel();
        $aset  = $model->find($id);

        if ($aset === null) {
            return redirect()->to($this->urlKembali())->with('error', 'Aset tidak ditemukan.');
        }

        $model->delete($id);

        return redirect()->to($this->urlKembali())
            ->with('success', 'Aset ' . $aset['kode_aset'] . ' berhasil dihapus.');
    }

    /**
     * @param array<string, mixed>|null $lama
     */
    private function simpanData(?array $lama)
    {
        $data = [
            'kode_aset'  => trim((string) $this->request->getPost('kode_aset')),
            'nama_aset'  => trim((string) $this->request->getPost('nama_aset')),
            'lokasi'     => trim((string) $this->request->getPost('lokasi')),
            'kondisi'    => trim((string) $this->request->getPost('kondisi')),
            'keterangan' => trim((string) $this->request->getPost('keterangan')),
        ];

        $id = $lama === null ? null : (int) $lama['id'];

        if (! $this->validateData($data, $this->aturan($id))) {
            return redirect()->back()->withInput();
        }

        if ($data['keterangan'] === '') {
            $data['keterangan'] = null;
        }

        $model = new AsetModel();

        if ($lama === null) {
            $model->insert($data);
            $pesan = 'Aset ' . $data['kode_aset'] . ' berhasil ditambahkan.';
        } else {
            $model->update($lama['id'], $data);
            $pesan = 'Aset ' . $data['kode_aset'] . ' berhasil diubah.';
        }

        return redirect()->to(site_url('/'))->with('success', $pesan);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function aturan(?int $id): array
    {
        $unik = 'is_unique[aset.kode_aset]';

        if ($id !== null) {
            $unik = 'is_unique[aset.kode_aset,id,' . $id . ']';
        }

        return [
            'kode_aset' => [
                'label'  => 'Kode aset',
                'rules'  => 'required|max_length[20]|' . $unik,
                'errors' => [
                    'required'   => 'Kode aset wajib diisi.',
                    'max_length' => 'Kode aset maksimal 20 karakter.',
                    'is_unique'  => 'Kode aset sudah digunakan. Gunakan kode lain.',
                ],
            ],
            'nama_aset' => [
                'label'  => 'Nama aset',
                'rules'  => 'required|max_length[150]',
                'errors' => [
                    'required'   => 'Nama aset wajib diisi.',
                    'max_length' => 'Nama aset maksimal 150 karakter.',
                ],
            ],
            'lokasi' => [
                'label'  => 'Lokasi',
                'rules'  => 'required|max_length[100]',
                'errors' => [
                    'required'   => 'Lokasi wajib diisi.',
                    'max_length' => 'Lokasi maksimal 100 karakter.',
                ],
            ],
            'kondisi' => [
                'label'  => 'Kondisi',
                'rules'  => 'required|in_list[baik,rusak]',
                'errors' => [
                    'required' => 'Kondisi wajib dipilih.',
                    'in_list'  => 'Kondisi hanya boleh baik atau rusak.',
                ],
            ],
            'keterangan' => [
                'label'  => 'Keterangan',
                'rules'  => 'permit_empty|max_length[5000]',
                'errors' => [
                    'max_length' => 'Keterangan terlalu panjang.',
                ],
            ],
        ];
    }

    /**
     * @return array{q: string, kondisi: string, lokasi: string, sort: string, dir: string}
     */
    private function filter(): array
    {
        $q       = trim((string) $this->request->getGet('q'));
        $kondisi = (string) $this->request->getGet('kondisi');
        $lokasi  = trim((string) $this->request->getGet('lokasi'));
        $sort    = (string) $this->request->getGet('sort');
        $dir     = strtolower((string) $this->request->getGet('dir'));

        if (! in_array($kondisi, ['baik', 'rusak'], true)) {
            $kondisi = '';
        }

        if (! in_array($sort, self::KOLOM_URUT, true)) {
            $sort = 'id';
        }

        if ($this->request->getGet('dir') === null) {
            $dir = 'DESC';
        } else {
            $dir = $dir === 'asc' ? 'ASC' : 'DESC';
        }

        return [
            'q'       => $q,
            'kondisi' => $kondisi,
            'lokasi'  => $lokasi,
            'sort'    => $sort,
            'dir'     => $dir,
        ];
    }

    /**
     * @param array{q: string, kondisi: string, lokasi: string, sort: string, dir: string} $filter
     */
    private function modelTersaring(array $filter): AsetModel
    {
        $model = new AsetModel();

        if ($filter['q'] !== '') {
            $model->groupStart()
                ->like('kode_aset', $filter['q'])
                ->orLike('nama_aset', $filter['q'])
                ->orLike('lokasi', $filter['q'])
                ->orLike('keterangan', $filter['q'])
                ->groupEnd();
        }

        if ($filter['kondisi'] !== '') {
            $model->where('kondisi', $filter['kondisi']);
        }

        if ($filter['lokasi'] !== '') {
            $model->where('lokasi', $filter['lokasi']);
        }

        $model->orderBy($filter['sort'], $filter['dir']);

        if ($filter['sort'] !== 'id') {
            $model->orderBy('id', 'DESC');
        }

        return $model;
    }

    /**
     * @param array{q: string, kondisi: string, lokasi: string, sort: string, dir: string} $filter
     */
    private function queryString(array $filter, bool $denganHalaman): string
    {
        $params = [
            'q'       => $filter['q'],
            'kondisi' => $filter['kondisi'],
            'lokasi'  => $filter['lokasi'],
            'sort'    => $filter['sort'],
            'dir'     => strtolower($filter['dir']),
        ];

        $params = array_filter($params, static fn ($nilai): bool => $nilai !== '');

        if ($denganHalaman) {
            $halaman = (string) $this->request->getGet('page');

            if ($halaman !== '' && ctype_digit($halaman) && (int) $halaman > 1) {
                $params['page'] = $halaman;
            }
        }

        $query = http_build_query($params);

        return $query === '' ? '' : '?' . $query;
    }

    private function urlKembali(): string
    {
        $mentah = (string) $this->request->getPost('kembali');
        $query  = [];
        parse_str(ltrim($mentah, '?'), $query);

        $aman = [];

        foreach (['q', 'kondisi', 'lokasi', 'sort', 'dir', 'page'] as $kunci) {
            if (! isset($query[$kunci]) || ! is_string($query[$kunci]) || $query[$kunci] === '') {
                continue;
            }

            $aman[$kunci] = $query[$kunci];
        }

        if (isset($aman['kondisi']) && ! in_array($aman['kondisi'], ['baik', 'rusak'], true)) {
            unset($aman['kondisi']);
        }

        if (isset($aman['sort']) && ! in_array($aman['sort'], self::KOLOM_URUT, true)) {
            unset($aman['sort']);
        }

        if (isset($aman['dir'])) {
            $arah = strtolower($aman['dir']);
            $aman['dir'] = $arah === 'asc' ? 'asc' : 'desc';
        }

        if (isset($aman['page']) && (! ctype_digit($aman['page']) || (int) $aman['page'] < 2)) {
            unset($aman['page']);
        }

        $built = http_build_query($aman);

        return site_url('/') . ($built === '' ? '' : '?' . $built);
    }
}
