<?php

// ViewModel untuk mengelola tampilan dan aksi CRUD entitas Tim Esports
class TimViewModel
{
    // Menginjeksi TimModel dan GameModel (untuk dropdown divisi game)
    public function __construct(
        private TimModel $timModel,
        private GameModel $gameModel
    ) {}

    // Mengambil data tim dan mengikatnya ke template daftar tim_list.html
    public function renderList(string $viewPath): string
    {
        // Mengambil seluruh data tim beserta nama divisi game dari Model
        $tims = $this->timModel->getAll();
        $rowsHtml = '';
        $no = 1;

        // Melakukan iterasi untuk membentuk baris HTML <tr> tiap tim
        foreach ($tims as $item) {
            $id = (int) $item['id'];
            $namaTim = $this->escape((string) $item['nama_tim']);
            $namaGame = $this->escape((string) $item['nama_game']);
            $asalKota = $this->escape((string) $item['asal_kota']);

            // Menyusun baris tabel dengan badge divisi game dan tombol Edit/Hapus
            $rowsHtml .= "<tr>
                <td>{$no}</td>
                <td>{$namaTim}</td>
                <td><span class=\"badge\">{$namaGame}</span></td>
                <td>{$asalKota}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=tim&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=tim&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus tim ini?');\">Hapus</a>
                </td>
            </tr>";
            $no++;
        }

        $pageTitle = 'Daftar Tim Esports';

        // Mengikat judul dan baris tabel ke template tim_list.html
        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{tim_rows}}' => $rowsHtml ?: '<tr><td colspan="5">Data tim kosong</td></tr>',
        ]);
    }

    // Merender form tambah atau edit data tim beserta dropdown divisi game
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        // Mengambil data tim lama jika mode edit aktif
        $tim = $id !== null ? $this->timModel->getById($id) : null;
        $isEdit = $tim !== null;

        // Menentukan judul dan endpoint aksi form
        $formTitle = $isEdit ? 'Edit Tim' : 'Tambah Tim';
        $formAction = $isEdit
            ? 'index.php?entity=tim&action=update&id=' . (int) $tim['id']
            : 'index.php?entity=tim&action=save';

        // Menyiapkan nilai awal field form
        $selectedGame = $isEdit ? (int) $tim['id_game'] : 0;
        $namaTim = $isEdit ? $this->escape((string) $tim['nama_tim']) : '';
        $asalKota = $isEdit ? $this->escape((string) $tim['asal_kota']) : '';

        // Merakit opsi dropdown divisi game dari GameModel
        $gameOptions = '<option value="">-- Pilih Divisi Game --</option>';
        foreach ($this->gameModel->getAll() as $game) {
            $gId = (int) $game['id'];
            $selected = $gId === $selectedGame ? 'selected' : '';
            $label = $this->escape((string) $game['nama_game']);
            $gameOptions .= "<option value=\"{$gId}\" {$selected}>{$label}</option>";
        }

        // Mengikat seluruh placeholder pada template tim_form.html
        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{game_options}}' => $gameOptions,
            '{{nama_tim}}' => $namaTim,
            '{{asal_kota}}' => $asalKota,
        ]);
    }

    // Meneruskan aksi tambah tim ke TimModel
    public function addTim(int $idGame, string $namaTim, string $asalKota): bool
    {
        return $this->timModel->create($idGame, $namaTim, $asalKota);
    }

    // Meneruskan aksi pembaruan data tim ke TimModel
    public function updateTim(int $id, int $idGame, string $namaTim, string $asalKota): bool
    {
        return $this->timModel->update($id, $idGame, $namaTim, $asalKota);
    }

    // Meneruskan aksi penghapusan data tim ke TimModel
    public function deleteTim(int $id): bool
    {
        return $this->timModel->delete($id);
    }

    // Membaca template konten & layout.html lalu melakukan data binding via str_replace
    private function renderView(string $viewPath, string $pageTitle, array $bindings): string
    {
        $content = str_replace(array_keys($bindings), array_values($bindings), (string) file_get_contents($viewPath));
        $layoutPath = dirname($viewPath) . '/layout.html';

        // Menyisipkan hasil render konten, judul halaman, dan status aktif navbar ke layout.html
        return str_replace(
            ['{{page_title}}', '{{content}}', '{{nav_game}}', '{{nav_turnamen}}', '{{nav_tim}}', '{{nav_pemain}}', '{{nav_pendaftaran}}', '{{nav_pertandingan}}'],
            [$this->escape($pageTitle), $content, '', '', 'active', '', '', ''],
            (string) file_get_contents($layoutPath)
        );
    }

    // Melakukan sanitasi karakter khusus HTML untuk mencegah serangan XSS
    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
