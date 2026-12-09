<?php

// ViewModel untuk mengelola tampilan dan aksi CRUD entitas Pendaftaran Tim
class PendaftaranViewModel
{
    // Menginjeksi PendaftaranModel, TurnamenModel, dan TimModel untuk relasi dropdown
    public function __construct(
        private PendaftaranModel $pendaftaranModel,
        private TurnamenModel $turnamenModel,
        private TimModel $timModel
    ) {}

    // Mengambil data pendaftaran dan mengikatnya ke template pendaftaran_list.html
    public function renderList(string $viewPath): string
    {
        // Mengambil seluruh data pendaftaran beserta nama turnamen dan nama tim
        $pendaftarans = $this->pendaftaranModel->getAll();
        $rowsHtml = '';
        $no = 1;

        // Melakukan iterasi untuk membentuk baris HTML <tr> tiap pendaftaran
        foreach ($pendaftarans as $item) {
            $id = (int) $item['id'];
            $namaTurnamen = $this->escape((string) $item['nama_turnamen']);
            $namaTim = $this->escape((string) $item['nama_tim']);
            $tanggal = $this->escape((string) $item['tanggal_daftar']);
            $status = $this->escape((string) $item['status_verifikasi']);
            $badgeClass = $this->getStatusBadgeClass((string) $item['status_verifikasi']);

            // Menyusun baris tabel dengan badge status verifikasi dan tombol aksi
            $rowsHtml .= "<tr>
                <td>{$no}</td>
                <td>{$namaTurnamen}</td>
                <td>{$namaTim}</td>
                <td>{$tanggal}</td>
                <td><span class=\"badge {$badgeClass}\">{$status}</span></td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=pendaftaran&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=pendaftaran&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus pendaftaran ini?');\">Hapus</a>
                </td>
            </tr>";
            $no++;
        }

        $pageTitle = 'Daftar Pendaftaran Tim';

        // Mengikat judul dan baris tabel ke template pendaftaran_list.html
        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{pendaftaran_rows}}' => $rowsHtml ?: '<tr><td colspan="6">Data pendaftaran kosong</td></tr>',
        ]);
    }

    // Merender form tambah atau edit pendaftaran beserta dropdown turnamen, tim, dan status
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        // Mengambil data pendaftaran lama jika mode edit aktif
        $pendaftaran = $id !== null ? $this->pendaftaranModel->getById($id) : null;
        $isEdit = $pendaftaran !== null;

        // Menentukan judul form dan target URL submit
        $formTitle = $isEdit ? 'Edit Pendaftaran' : 'Tambah Pendaftaran';
        $formAction = $isEdit
            ? 'index.php?entity=pendaftaran&action=update&id=' . (int) $pendaftaran['id']
            : 'index.php?entity=pendaftaran&action=save';

        // Menyiapkan nilai awal field form (tanggal default hari ini saat tambah baru)
        $selectedTurnamen = $isEdit ? (int) $pendaftaran['id_turnamen'] : 0;
        $selectedTim = $isEdit ? (int) $pendaftaran['id_tim'] : 0;
        $tanggalDaftar = $isEdit ? $this->escape((string) $pendaftaran['tanggal_daftar']) : date('Y-m-d');
        $selectedStatus = $isEdit ? (string) $pendaftaran['status_verifikasi'] : 'Menunggu';

        // Merakit opsi dropdown turnamen dari TurnamenModel
        $turnamenOptions = '<option value="">-- Pilih Turnamen --</option>';
        foreach ($this->turnamenModel->getAll() as $tr) {
            $trId = (int) $tr['id'];
            $selected = $trId === $selectedTurnamen ? 'selected' : '';
            $label = $this->escape((string) $tr['nama_turnamen']);
            $turnamenOptions .= "<option value=\"{$trId}\" {$selected}>{$label}</option>";
        }

        // Merakit opsi dropdown tim dari TimModel
        $timOptions = '<option value="">-- Pilih Tim --</option>';
        foreach ($this->timModel->getAll() as $tm) {
            $tmId = (int) $tm['id'];
            $selected = $tmId === $selectedTim ? 'selected' : '';
            $label = $this->escape((string) $tm['nama_tim']);
            $timOptions .= "<option value=\"{$tmId}\" {$selected}>{$label}</option>";
        }

        // Merakit opsi dropdown status verifikasi
        $statuses = ['Menunggu', 'Terverifikasi', 'Ditolak'];
        $statusOptions = '';
        foreach ($statuses as $st) {
            $selected = $st === $selectedStatus ? 'selected' : '';
            $label = $this->escape($st);
            $statusOptions .= "<option value=\"{$label}\" {$selected}>{$label}</option>";
        }

        // Mengikat seluruh placeholder pada template pendaftaran_form.html
        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{turnamen_options}}' => $turnamenOptions,
            '{{tim_options}}' => $timOptions,
            '{{tanggal_daftar}}' => $tanggalDaftar,
            '{{status_options}}' => $statusOptions,
        ]);
    }

    // Meneruskan aksi tambah pendaftaran ke PendaftaranModel
    public function addPendaftaran(int $idTurnamen, int $idTim, string $tanggalDaftar, string $statusVerifikasi): bool
    {
        return $this->pendaftaranModel->create($idTurnamen, $idTim, $tanggalDaftar, $statusVerifikasi);
    }

    // Meneruskan aksi pembaruan pendaftaran ke PendaftaranModel
    public function updatePendaftaran(int $id, int $idTurnamen, int $idTim, string $tanggalDaftar, string $statusVerifikasi): bool
    {
        return $this->pendaftaranModel->update($id, $idTurnamen, $idTim, $tanggalDaftar, $statusVerifikasi);
    }

    // Meneruskan aksi penghapusan pendaftaran ke PendaftaranModel
    public function deletePendaftaran(int $id): bool
    {
        return $this->pendaftaranModel->delete($id);
    }

    // Memetakan status verifikasi ke kelas CSS badge berwarna
    private function getStatusBadgeClass(string $status): string
    {
        return match ($status) {
            'Terverifikasi' => 'badge-success',
            'Menunggu' => 'badge-warning',
            'Ditolak' => 'badge-danger',
            default => '',
        };
    }

    // Membaca template konten & layout.html lalu melakukan data binding via str_replace
    private function renderView(string $viewPath, string $pageTitle, array $bindings): string
    {
        $content = str_replace(array_keys($bindings), array_values($bindings), (string) file_get_contents($viewPath));
        $layoutPath = dirname($viewPath) . '/layout.html';

        // Menyisipkan hasil render konten, judul halaman, dan status aktif navbar ke layout.html
        return str_replace(
            ['{{page_title}}', '{{content}}', '{{nav_game}}', '{{nav_turnamen}}', '{{nav_tim}}', '{{nav_pemain}}', '{{nav_pendaftaran}}', '{{nav_pertandingan}}'],
            [$this->escape($pageTitle), $content, '', '', '', '', 'active', ''],
            (string) file_get_contents($layoutPath)
        );
    }

    // Melakukan sanitasi karakter khusus HTML untuk mencegah serangan XSS
    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
