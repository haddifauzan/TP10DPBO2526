<?php

// ViewModel untuk mengelola tampilan dan aksi CRUD entitas Turnamen
class TurnamenViewModel
{
    // Menginjeksi TurnamenModel dan GameModel (untuk dropdown relasi game)
    public function __construct(
        private TurnamenModel $turnamenModel,
        private GameModel $gameModel
    ) {}

    // Mengambil data turnamen, memformat tampilan, dan mengikatnya ke template daftar
    public function renderList(string $viewPath): string
    {
        // Mengambil seluruh data turnamen beserta nama game dari hasil JOIN
        $turnamens = $this->turnamenModel->getAll();
        $rowsHtml = '';
        $no = 1;

        // Melakukan iterasi untuk menyusun baris HTML tabel turnamen
        foreach ($turnamens as $item) {
            $id = (int) $item['id'];
            $namaTurnamen = $this->escape((string) $item['nama_turnamen']);
            $namaGame = $this->escape((string) $item['nama_game']);
            $tanggal = $this->escape((string) $item['tanggal_mulai']);

            // Memformat nominal hadiah menjadi format Rupiah
            $hadiah = 'Rp ' . number_format((int) $item['hadiah_total'], 0, ',', '.');
            $status = $this->escape((string) $item['status']);
            $badgeClass = $this->getStatusBadgeClass((string) $item['status']);

            // Merakit satu baris <tr> lengkap dengan badge status dan tombol aksi
            $rowsHtml .= "<tr>
                <td>{$no}</td>
                <td>{$namaTurnamen}</td>
                <td>{$namaGame}</td>
                <td>{$tanggal}</td>
                <td>{$hadiah}</td>
                <td><span class=\"badge {$badgeClass}\">{$status}</span></td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=turnamen&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=turnamen&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus turnamen ini?');\">Hapus</a>
                </td>
            </tr>";
            $no++;
        }

        $pageTitle = 'Daftar Turnamen Esports';

        // Mengikat judul dan baris tabel ke template turnamen_list.html
        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{turnamen_rows}}' => $rowsHtml ?: '<tr><td colspan="7">Data turnamen kosong</td></tr>',
        ]);
    }

    // Merender form tambah atau edit turnamen beserta opsi dropdown game dan status
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        // Mengambil data turnamen lama jika sedang dalam mode edit
        $turnamen = $id !== null ? $this->turnamenModel->getById($id) : null;
        $isEdit = $turnamen !== null;

        // Menentukan judul form dan target URL submit
        $formTitle = $isEdit ? 'Edit Turnamen' : 'Tambah Turnamen';
        $formAction = $isEdit
            ? 'index.php?entity=turnamen&action=update&id=' . (int) $turnamen['id']
            : 'index.php?entity=turnamen&action=save';

        // Menyiapkan nilai awal field form
        $selectedGame = $isEdit ? (int) $turnamen['id_game'] : 0;
        $namaTurnamen = $isEdit ? $this->escape((string) $turnamen['nama_turnamen']) : '';
        $tanggalMulai = $isEdit ? $this->escape((string) $turnamen['tanggal_mulai']) : '';
        $hadiahTotal = $isEdit ? $this->escape((string) $turnamen['hadiah_total']) : '';
        $selectedStatus = $isEdit ? (string) $turnamen['status'] : 'Pendaftaran';

        // Merakit opsi <option> untuk dropdown game dari GameModel
        $gameOptions = '<option value="">-- Pilih Game --</option>';
        foreach ($this->gameModel->getAll() as $game) {
            $gId = (int) $game['id'];
            $selected = $gId === $selectedGame ? 'selected' : '';
            $label = $this->escape((string) $game['nama_game']);
            $gameOptions .= "<option value=\"{$gId}\" {$selected}>{$label}</option>";
        }

        // Merakit opsi <option> untuk dropdown status turnamen
        $statuses = ['Pendaftaran', 'Berlangsung', 'Selesai'];
        $statusOptions = '';
        foreach ($statuses as $st) {
            $selected = $st === $selectedStatus ? 'selected' : '';
            $label = $this->escape($st);
            $statusOptions .= "<option value=\"{$label}\" {$selected}>{$label}</option>";
        }

        // Mengikat seluruh placeholder pada template turnamen_form.html
        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{game_options}}' => $gameOptions,
            '{{nama_turnamen}}' => $namaTurnamen,
            '{{tanggal_mulai}}' => $tanggalMulai,
            '{{hadiah_total}}' => $hadiahTotal,
            '{{status_options}}' => $statusOptions,
        ]);
    }

    // Meneruskan aksi tambah turnamen ke TurnamenModel
    public function addTurnamen(int $idGame, string $namaTurnamen, string $tanggalMulai, int $hadiahTotal, string $status): bool
    {
        return $this->turnamenModel->create($idGame, $namaTurnamen, $tanggalMulai, $hadiahTotal, $status);
    }

    // Meneruskan aksi pembaruan turnamen ke TurnamenModel
    public function updateTurnamen(int $id, int $idGame, string $namaTurnamen, string $tanggalMulai, int $hadiahTotal, string $status): bool
    {
        return $this->turnamenModel->update($id, $idGame, $namaTurnamen, $tanggalMulai, $hadiahTotal, $status);
    }

    // Meneruskan aksi penghapusan turnamen ke TurnamenModel
    public function deleteTurnamen(int $id): bool
    {
        return $this->turnamenModel->delete($id);
    }

    // Memetakan nilai status turnamen ke kelas CSS badge yang sesuai
    private function getStatusBadgeClass(string $status): string
    {
        return match ($status) {
            'Berlangsung' => 'badge-success',
            'Pendaftaran' => 'badge-warning',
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
            [$this->escape($pageTitle), $content, '', 'active', '', '', '', ''],
            (string) file_get_contents($layoutPath)
        );
    }

    // Melakukan sanitasi karakter khusus HTML untuk mencegah serangan XSS
    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
