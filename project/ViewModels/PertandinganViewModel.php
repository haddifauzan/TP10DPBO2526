<?php

// ViewModel untuk mengelola tampilan dan aksi CRUD entitas Pertandingan
class PertandinganViewModel
{
    // Menginjeksi PertandinganModel, TurnamenModel, dan TimModel untuk relasi dropdown
    public function __construct(
        private PertandinganModel $pertandinganModel,
        private TurnamenModel $turnamenModel,
        private TimModel $timModel
    ) {}

    // Mengambil data pertandingan dan mengikatnya ke template pertandingan_list.html
    public function renderList(string $viewPath): string
    {
        // Mengambil seluruh data pertandingan beserta nama turnamen dan kedua tim
        $pertandingans = $this->pertandinganModel->getAll();
        $rowsHtml = '';
        $no = 1;

        // Melakukan iterasi untuk membentuk baris HTML <tr> tiap pertandingan
        foreach ($pertandingans as $item) {
            $id = (int) $item['id'];
            $namaTurnamen = $this->escape((string) $item['nama_turnamen']);
            $timA = $this->escape((string) $item['nama_tim_a']);
            $timB = $this->escape((string) $item['nama_tim_b']);
            $jadwal = $this->escape((string) $item['jadwal']);

            // Menggabungkan skor Tim A dan Tim B menjadi format "skor_a - skor_b"
            $skor = (int) $item['skor_a'] . ' - ' . (int) $item['skor_b'];
            $status = $this->escape((string) $item['status']);
            $badgeClass = $this->getStatusBadgeClass((string) $item['status']);

            // Menyusun baris tabel dengan tampilan Tim A vs Tim B, skor, dan tombol aksi
            $rowsHtml .= "<tr>
                <td>{$no}</td>
                <td>{$namaTurnamen}</td>
                <td><strong>{$timA}</strong> vs <strong>{$timB}</strong></td>
                <td>{$jadwal}</td>
                <td><span class=\"badge\">{$skor}</span></td>
                <td><span class=\"badge {$badgeClass}\">{$status}</span></td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=pertandingan&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=pertandingan&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus pertandingan ini?');\">Hapus</a>
                </td>
            </tr>";
            $no++;
        }

        $pageTitle = 'Jadwal & Hasil Pertandingan';

        // Mengikat judul dan baris tabel ke template pertandingan_list.html
        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{pertandingan_rows}}' => $rowsHtml ?: '<tr><td colspan="7">Data pertandingan kosong</td></tr>',
        ]);
    }

    // Merender form tambah atau edit pertandingan beserta dropdown turnamen, Tim A, dan Tim B
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        // Mengambil data pertandingan lama jika sedang dalam mode edit
        $pertandingan = $id !== null ? $this->pertandinganModel->getById($id) : null;
        $isEdit = $pertandingan !== null;

        // Menentukan judul form dan target URL submit
        $formTitle = $isEdit ? 'Edit Pertandingan' : 'Tambah Pertandingan';
        $formAction = $isEdit
            ? 'index.php?entity=pertandingan&action=update&id=' . (int) $pertandingan['id']
            : 'index.php?entity=pertandingan&action=save';

        // Menyiapkan nilai awal field form (mengonversi DATETIME MySQL ke format datetime-local)
        $selectedTurnamen = $isEdit ? (int) $pertandingan['id_turnamen'] : 0;
        $selectedTimA = $isEdit ? (int) $pertandingan['id_tim_a'] : 0;
        $selectedTimB = $isEdit ? (int) $pertandingan['id_tim_b'] : 0;
        $jadwal = $isEdit ? date('Y-m-d\TH:i', strtotime((string) $pertandingan['jadwal'])) : date('Y-m-d\TH:i');
        $skorA = $isEdit ? (string) (int) $pertandingan['skor_a'] : '0';
        $skorB = $isEdit ? (string) (int) $pertandingan['skor_b'] : '0';
        $selectedStatus = $isEdit ? (string) $pertandingan['status'] : 'Terjadwal';

        // Merakit opsi dropdown turnamen dari TurnamenModel
        $turnamenOptions = '<option value="">-- Pilih Turnamen --</option>';
        foreach ($this->turnamenModel->getAll() as $tr) {
            $trId = (int) $tr['id'];
            $selected = $trId === $selectedTurnamen ? 'selected' : '';
            $label = $this->escape((string) $tr['nama_turnamen']);
            $turnamenOptions .= "<option value=\"{$trId}\" {$selected}>{$label}</option>";
        }

        // Mengambil daftar tim satu kali lalu membangun opsi untuk Tim A dan Tim B
        $tims = $this->timModel->getAll();
        $timAOptions = $this->buildTimOptions($tims, $selectedTimA, '-- Pilih Tim A --');
        $timBOptions = $this->buildTimOptions($tims, $selectedTimB, '-- Pilih Tim B --');

        // Merakit opsi dropdown status pertandingan
        $statuses = ['Terjadwal', 'Berlangsung', 'Selesai'];
        $statusOptions = '';
        foreach ($statuses as $st) {
            $selected = $st === $selectedStatus ? 'selected' : '';
            $label = $this->escape($st);
            $statusOptions .= "<option value=\"{$label}\" {$selected}>{$label}</option>";
        }

        // Mengikat seluruh placeholder pada template pertandingan_form.html
        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{turnamen_options}}' => $turnamenOptions,
            '{{tim_a_options}}' => $timAOptions,
            '{{tim_b_options}}' => $timBOptions,
            '{{jadwal}}' => $this->escape($jadwal),
            '{{skor_a}}' => $this->escape($skorA),
            '{{skor_b}}' => $this->escape($skorB),
            '{{status_options}}' => $statusOptions,
        ]);
    }

    // Meneruskan aksi tambah pertandingan dengan normalisasi format DATETIME
    public function addPertandingan(int $idTurnamen, int $idTimA, int $idTimB, string $jadwal, int $skorA, int $skorB, string $status): bool
    {
        return $this->pertandinganModel->create($idTurnamen, $idTimA, $idTimB, $this->normalizeDatetime($jadwal), $skorA, $skorB, $status);
    }

    // Meneruskan aksi pembaruan pertandingan dengan normalisasi format DATETIME
    public function updatePertandingan(int $id, int $idTurnamen, int $idTimA, int $idTimB, string $jadwal, int $skorA, int $skorB, string $status): bool
    {
        return $this->pertandinganModel->update($id, $idTurnamen, $idTimA, $idTimB, $this->normalizeDatetime($jadwal), $skorA, $skorB, $status);
    }

    // Meneruskan aksi penghapusan pertandingan ke PertandinganModel
    public function deletePertandingan(int $id): bool
    {
        return $this->pertandinganModel->delete($id);
    }

    // Helper untuk merakit tag <option> tim beserta status selected yang sesuai
    private function buildTimOptions(array $tims, int $selectedId, string $placeholder): string
    {
        $options = "<option value=\"\">{$this->escape($placeholder)}</option>";
        foreach ($tims as $tm) {
            $tmId = (int) $tm['id'];
            $selected = $tmId === $selectedId ? 'selected' : '';
            $label = $this->escape((string) $tm['nama_tim']);
            $options .= "<option value=\"{$tmId}\" {$selected}>{$label}</option>";
        }
        return $options;
    }

    // Mengubah format input HTML datetime-local (YYYY-MM-DDTHH:MM) menjadi format MySQL DATETIME
    private function normalizeDatetime(string $jadwal): string
    {
        return str_replace('T', ' ', $jadwal) . (strlen($jadwal) === 16 ? ':00' : '');
    }

    // Memetakan status pertandingan ke kelas CSS badge yang sesuai
    private function getStatusBadgeClass(string $status): string
    {
        return match ($status) {
            'Berlangsung' => 'badge-warning',
            'Selesai' => 'badge-success',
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
            [$this->escape($pageTitle), $content, '', '', '', '', '', 'active'],
            (string) file_get_contents($layoutPath)
        );
    }

    // Melakukan sanitasi karakter khusus HTML untuk mencegah serangan XSS
    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
