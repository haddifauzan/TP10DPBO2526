<?php

// ViewModel untuk mengelola tampilan dan aksi CRUD entitas Pemain
class PemainViewModel
{
    // Menginjeksi PemainModel dan TimModel (untuk dropdown relasi tim)
    public function __construct(
        private PemainModel $pemainModel,
        private TimModel $timModel
    ) {}

    // Mengambil data pemain dan mengikatnya ke template daftar pemain_list.html
    public function renderList(string $viewPath): string
    {
        // Mengambil seluruh data pemain beserta nama tim dari hasil JOIN
        $pemains = $this->pemainModel->getAll();
        $rowsHtml = '';
        $no = 1;

        // Melakukan iterasi untuk membentuk baris HTML <tr> tiap pemain
        foreach ($pemains as $item) {
            $id = (int) $item['id'];
            $nickname = $this->escape((string) $item['nickname']);
            $namaAsli = $this->escape((string) $item['nama_asli']);
            $namaTim = $this->escape((string) $item['nama_tim']);
            $role = $this->escape((string) $item['role']);

            // Menyusun baris tabel dengan highlight nickname, badge role, dan tombol aksi
            $rowsHtml .= "<tr>
                <td>{$no}</td>
                <td><strong>{$nickname}</strong></td>
                <td>{$namaAsli}</td>
                <td>{$namaTim}</td>
                <td><span class=\"badge\">{$role}</span></td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=pemain&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=pemain&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus pemain ini?');\">Hapus</a>
                </td>
            </tr>";
            $no++;
        }

        $pageTitle = 'Daftar Pemain Esports';

        // Mengikat judul dan baris tabel ke template pemain_list.html
        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{pemain_rows}}' => $rowsHtml ?: '<tr><td colspan="6">Data pemain kosong</td></tr>',
        ]);
    }

    // Merender form tambah atau edit data pemain beserta dropdown tim
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        // Mengambil data pemain lama jika sedang dalam mode edit
        $pemain = $id !== null ? $this->pemainModel->getById($id) : null;
        $isEdit = $pemain !== null;

        // Menentukan judul form dan target URL submit
        $formTitle = $isEdit ? 'Edit Pemain' : 'Tambah Pemain';
        $formAction = $isEdit
            ? 'index.php?entity=pemain&action=update&id=' . (int) $pemain['id']
            : 'index.php?entity=pemain&action=save';

        // Menyiapkan nilai awal field form
        $selectedTim = $isEdit ? (int) $pemain['id_tim'] : 0;
        $nickname = $isEdit ? $this->escape((string) $pemain['nickname']) : '';
        $namaAsli = $isEdit ? $this->escape((string) $pemain['nama_asli']) : '';
        $role = $isEdit ? $this->escape((string) $pemain['role']) : '';

        // Merakit opsi dropdown tim dari TimModel
        $timOptions = '<option value="">-- Pilih Tim --</option>';
        foreach ($this->timModel->getAll() as $tim) {
            $tId = (int) $tim['id'];
            $selected = $tId === $selectedTim ? 'selected' : '';
            $label = $this->escape((string) $tim['nama_tim']);
            $timOptions .= "<option value=\"{$tId}\" {$selected}>{$label}</option>";
        }

        // Mengikat seluruh placeholder pada template pemain_form.html
        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{tim_options}}' => $timOptions,
            '{{nickname}}' => $nickname,
            '{{nama_asli}}' => $namaAsli,
            '{{role}}' => $role,
        ]);
    }

    // Meneruskan aksi tambah pemain ke PemainModel
    public function addPemain(int $idTim, string $nickname, string $namaAsli, string $role): bool
    {
        return $this->pemainModel->create($idTim, $nickname, $namaAsli, $role);
    }

    // Meneruskan aksi pembaruan data pemain ke PemainModel
    public function updatePemain(int $id, int $idTim, string $nickname, string $namaAsli, string $role): bool
    {
        return $this->pemainModel->update($id, $idTim, $nickname, $namaAsli, $role);
    }

    // Meneruskan aksi penghapusan pemain ke PemainModel
    public function deletePemain(int $id): bool
    {
        return $this->pemainModel->delete($id);
    }

    // Membaca template konten & layout.html lalu melakukan data binding via str_replace
    private function renderView(string $viewPath, string $pageTitle, array $bindings): string
    {
        $content = str_replace(array_keys($bindings), array_values($bindings), (string) file_get_contents($viewPath));
        $layoutPath = dirname($viewPath) . '/layout.html';

        // Menyisipkan hasil render konten, judul halaman, dan status aktif navbar ke layout.html
        return str_replace(
            ['{{page_title}}', '{{content}}', '{{nav_game}}', '{{nav_turnamen}}', '{{nav_tim}}', '{{nav_pemain}}', '{{nav_pendaftaran}}', '{{nav_pertandingan}}'],
            [$this->escape($pageTitle), $content, '', '', '', 'active', '', ''],
            (string) file_get_contents($layoutPath)
        );
    }

    // Melakukan sanitasi karakter khusus HTML untuk mencegah serangan XSS
    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
