<?php

// ViewModel untuk menjembatani GameModel dengan template Pure HTML View game
class GameViewModel
{
    // Menginjeksi GameModel sebagai sumber data game
    public function __construct(private GameModel $model) {}

    // Mengambil data game, merakit baris tabel, lalu mengikatnya ke template daftar
    public function renderList(string $viewPath): string
    {
        // Mengambil seluruh data game dari Model
        $games = $this->model->getAll();
        $rowsHtml = '';
        $no = 1;

        // Melakukan iterasi data game untuk membentuk baris HTML <tr> yang aman dari XSS
        foreach ($games as $item) {
            $id = (int) $item['id'];
            $nama = $this->escape((string) $item['nama_game']);
            $genre = $this->escape((string) $item['genre']);

            // Menyusun kolom nomor, nama game, badge genre, dan tautan Edit/Hapus
            $rowsHtml .= "<tr>
                <td>{$no}</td>
                <td>{$nama}</td>
                <td><span class=\"badge\">{$genre}</span></td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=game&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=game&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus game ini?');\">Hapus</a>
                </td>
            </tr>";
            $no++;
        }

        // Menentukan judul halaman daftar game
        $pageTitle = 'Daftar Game Esports';

        // Mengikat judul dan baris tabel ke template game_list.html (fallback jika kosong)
        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{game_rows}}' => $rowsHtml ?: '<tr><td colspan="4">Data game kosong</td></tr>',
        ]);
    }

    // Merender form tambah atau edit game (dengan pre-fill nilai lama saat edit)
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        // Mengambil data game jika ID diberikan (mode edit)
        $game = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $game !== null;

        // Menentukan judul form dan URL action POST sesuai mode tambah atau edit
        $formTitle = $isEdit ? 'Edit Game' : 'Tambah Game';
        $formAction = $isEdit
            ? 'index.php?entity=game&action=update&id=' . (int) $game['id']
            : 'index.php?entity=game&action=save';

        // Mengisi nilai awal input form secara aman saat mode edit
        $namaGame = $isEdit ? $this->escape((string) $game['nama_game']) : '';
        $genre = $isEdit ? $this->escape((string) $game['genre']) : '';

        // Mengikat seluruh placeholder pada template game_form.html
        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama_game}}' => $namaGame,
            '{{genre}}' => $genre,
        ]);
    }

    // Meneruskan aksi penambahan game baru ke GameModel
    public function addGame(string $namaGame, string $genre): bool
    {
        return $this->model->create($namaGame, $genre);
    }

    // Meneruskan aksi pembaruan data game ke GameModel
    public function updateGame(int $id, string $namaGame, string $genre): bool
    {
        return $this->model->update($id, $namaGame, $genre);
    }

    // Meneruskan aksi penghapusan game berdasarkan ID ke GameModel
    public function deleteGame(int $id): bool
    {
        return $this->model->delete($id);
    }

    // Membaca template konten & layout.html lalu melakukan data binding via str_replace
    private function renderView(string $viewPath, string $pageTitle, array $bindings): string
    {
        // Mengganti seluruh placeholder {{...}} pada template konten spesifik
        $content = str_replace(array_keys($bindings), array_values($bindings), (string) file_get_contents($viewPath));

        // Menentukan path layout bersama di folder Views
        $layoutPath = dirname($viewPath) . '/layout.html';

        // Menyisipkan hasil render konten, judul halaman, dan status aktif navbar ke layout.html
        return str_replace(
            ['{{page_title}}', '{{content}}', '{{nav_game}}', '{{nav_turnamen}}', '{{nav_tim}}', '{{nav_pemain}}', '{{nav_pendaftaran}}', '{{nav_pertandingan}}'],
            [$this->escape($pageTitle), $content, 'active', '', '', '', '', ''],
            (string) file_get_contents($layoutPath)
        );
    }

    // Melakukan sanitasi karakter khusus HTML untuk mencegah serangan XSS
    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
