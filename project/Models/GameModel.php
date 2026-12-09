<?php

// Model untuk mengelola operasi CRUD pada tabel master game esports
class GameModel
{
    // Menyimpan objek koneksi PDO yang diinjeksi dari router
    public function __construct(private PDO $db) {}

    // Mengambil seluruh baris data game diurutkan menaik berdasarkan ID
    public function getAll(): array
    {
        // Menjalankan query SELECT sederhana tanpa parameter input pengguna
        $stmt = $this->db->query('SELECT id, nama_game, genre FROM game ORDER BY id ASC');

        // Mengembalikan seluruh hasil query dalam bentuk array asosiatif
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu baris data game berdasarkan ID menggunakan prepared statement
    public function getById(int $id): ?array
    {
        // Menyiapkan query dengan placeholder :id untuk mencegah SQL Injection
        $stmt = $this->db->prepare('SELECT id, nama_game, genre FROM game WHERE id = :id');

        // Mengeksekusi query dengan mengikat nilai parameter :id
        $stmt->execute([':id' => $id]);

        // Mengambil satu baris hasil; kembalikan null jika data tidak ditemukan
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    // Menyimpan data game baru ke dalam tabel game
    public function create(string $namaGame, string $genre): bool
    {
        // Menyiapkan query INSERT dengan parameter binding
        $stmt = $this->db->prepare('INSERT INTO game (nama_game, genre) VALUES (:nama_game, :genre)');

        // Menjalankan query INSERT dengan nilai nama game dan genre
        return $stmt->execute([
            ':nama_game' => $namaGame,
            ':genre' => $genre,
        ]);
    }

    // Memperbarui data game yang sudah ada berdasarkan ID
    public function update(int $id, string $namaGame, string $genre): bool
    {
        // Menyiapkan query UPDATE untuk mengubah nama_game dan genre
        $stmt = $this->db->prepare('UPDATE game SET nama_game = :nama_game, genre = :genre WHERE id = :id');

        // Mengeksekusi query UPDATE dengan parameter terikat
        return $stmt->execute([
            ':id' => $id,
            ':nama_game' => $namaGame,
            ':genre' => $genre,
        ]);
    }

    // Menghapus satu baris data game berdasarkan ID
    public function delete(int $id): bool
    {
        // Menyiapkan dan menjalankan query DELETE dengan parameter :id
        $stmt = $this->db->prepare('DELETE FROM game WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
