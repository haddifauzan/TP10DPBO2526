<?php

// Model untuk mengelola operasi CRUD pada tabel turnamen beserta relasinya ke tabel game
class TurnamenModel
{
    // Menyimpan objek koneksi PDO yang diinjeksi melalui constructor
    public function __construct(private PDO $db) {}

    // Mengambil seluruh data turnamen sekaligus nama game terkait via JOIN
    public function getAll(): array
    {
        // Menggabungkan tabel turnamen dengan tabel game berdasarkan foreign key id_game
        $sql = 'SELECT t.id, t.id_game, g.nama_game, t.nama_turnamen, t.tanggal_mulai, t.hadiah_total, t.status
                FROM turnamen t
                JOIN game g ON t.id_game = g.id
                ORDER BY t.id ASC';

        // Menjalankan query dan mengembalikan daftar turnamen
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil detail satu data turnamen berdasarkan ID untuk kebutuhan form edit
    public function getById(int $id): ?array
    {
        // Menyiapkan query SELECT dengan filter ID menggunakan prepared statement
        $sql = 'SELECT id, id_game, nama_turnamen, tanggal_mulai, hadiah_total, status
                FROM turnamen
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        // Mengembalikan array baris jika ditemukan atau null jika kosong
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    // Menyimpan data turnamen baru ke dalam tabel turnamen
    public function create(int $idGame, string $namaTurnamen, string $tanggalMulai, int $hadiahTotal, string $status): bool
    {
        // Menyiapkan query INSERT dengan 5 parameter terikat
        $sql = 'INSERT INTO turnamen (id_game, nama_turnamen, tanggal_mulai, hadiah_total, status)
                VALUES (:id_game, :nama_turnamen, :tanggal_mulai, :hadiah_total, :status)';
        $stmt = $this->db->prepare($sql);

        // Mengeksekusi INSERT dengan data turnamen yang dikirim dari ViewModel
        return $stmt->execute([
            ':id_game' => $idGame,
            ':nama_turnamen' => $namaTurnamen,
            ':tanggal_mulai' => $tanggalMulai,
            ':hadiah_total' => $hadiahTotal,
            ':status' => $status,
        ]);
    }

    // Memperbarui data turnamen yang sudah ada berdasarkan ID
    public function update(int $id, int $idGame, string $namaTurnamen, string $tanggalMulai, int $hadiahTotal, string $status): bool
    {
        // Menyiapkan query UPDATE untuk mengubah seluruh kolom data turnamen
        $sql = 'UPDATE turnamen
                SET id_game = :id_game,
                    nama_turnamen = :nama_turnamen,
                    tanggal_mulai = :tanggal_mulai,
                    hadiah_total = :hadiah_total,
                    status = :status
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        // Mengeksekusi UPDATE dengan parameter binding lengkap
        return $stmt->execute([
            ':id' => $id,
            ':id_game' => $idGame,
            ':nama_turnamen' => $namaTurnamen,
            ':tanggal_mulai' => $tanggalMulai,
            ':hadiah_total' => $hadiahTotal,
            ':status' => $status,
        ]);
    }

    // Menghapus data turnamen berdasarkan ID
    public function delete(int $id): bool
    {
        // Menyiapkan dan mengeksekusi query DELETE dengan parameter :id
        $stmt = $this->db->prepare('DELETE FROM turnamen WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
