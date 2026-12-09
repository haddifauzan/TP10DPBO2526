<?php

// Model untuk mengelola operasi CRUD pada tabel tim esports dan relasinya ke tabel game
class TimModel
{
    // Menyimpan objek koneksi PDO yang diinjeksi melalui constructor
    public function __construct(private PDO $db) {}

    // Mengambil seluruh data tim beserta nama divisi game-nya via JOIN
    public function getAll(): array
    {
        // Menggabungkan tabel tim dengan tabel game berdasarkan id_game
        $sql = 'SELECT tm.id, tm.id_game, g.nama_game, tm.nama_tim, tm.asal_kota
                FROM tim tm
                JOIN game g ON tm.id_game = g.id
                ORDER BY tm.id ASC';

        // Menjalankan query dan mengembalikan seluruh baris tim
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu baris data tim berdasarkan ID
    public function getById(int $id): ?array
    {
        // Menyiapkan query SELECT berdasarkan ID menggunakan prepared statement
        $stmt = $this->db->prepare('SELECT id, id_game, nama_tim, asal_kota FROM tim WHERE id = :id');
        $stmt->execute([':id' => $id]);

        // Mengembalikan hasil atau null jika ID tidak ditemukan
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    // Menambahkan data tim baru ke tabel tim
    public function create(int $idGame, string $namaTim, string $asalKota): bool
    {
        // Menyiapkan query INSERT dengan parameter binding
        $stmt = $this->db->prepare('INSERT INTO tim (id_game, nama_tim, asal_kota) VALUES (:id_game, :nama_tim, :asal_kota)');

        // Mengeksekusi query INSERT dengan nilai divisi game, nama tim, dan asal kota
        return $stmt->execute([
            ':id_game' => $idGame,
            ':nama_tim' => $namaTim,
            ':asal_kota' => $asalKota,
        ]);
    }

    // Memperbarui data tim berdasarkan ID
    public function update(int $id, int $idGame, string $namaTim, string $asalKota): bool
    {
        // Menyiapkan query UPDATE untuk mengubah data tim
        $sql = 'UPDATE tim SET id_game = :id_game, nama_tim = :nama_tim, asal_kota = :asal_kota WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        // Mengeksekusi UPDATE dengan parameter terikat
        return $stmt->execute([
            ':id' => $id,
            ':id_game' => $idGame,
            ':nama_tim' => $namaTim,
            ':asal_kota' => $asalKota,
        ]);
    }

    // Menghapus data tim berdasarkan ID
    public function delete(int $id): bool
    {
        // Menyiapkan dan mengeksekusi query DELETE berdasarkan ID
        $stmt = $this->db->prepare('DELETE FROM tim WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
