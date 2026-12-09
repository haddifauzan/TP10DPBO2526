<?php

// Model untuk mengelola operasi CRUD pada tabel pemain beserta relasinya ke tabel tim
class PemainModel
{
    // Menyimpan objek koneksi PDO yang diinjeksi melalui constructor
    public function __construct(private PDO $db) {}

    // Mengambil seluruh data pemain beserta nama tim tempatnya bernaung via JOIN
    public function getAll(): array
    {
        // Menggabungkan tabel pemain dengan tabel tim berdasarkan foreign key id_tim
        $sql = 'SELECT p.id, p.id_tim, tm.nama_tim, p.nickname, p.nama_asli, p.role
                FROM pemain p
                JOIN tim tm ON p.id_tim = tm.id
                ORDER BY p.id ASC';

        // Menjalankan query dan mengembalikan daftar pemain
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu baris data pemain berdasarkan ID
    public function getById(int $id): ?array
    {
        // Menyiapkan query SELECT dengan filter ID menggunakan prepared statement
        $stmt = $this->db->prepare('SELECT id, id_tim, nickname, nama_asli, role FROM pemain WHERE id = :id');
        $stmt->execute([':id' => $id]);

        // Mengembalikan baris data atau null jika tidak ada
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    // Menambahkan data pemain baru ke tabel pemain
    public function create(int $idTim, string $nickname, string $namaAsli, string $role): bool
    {
        // Menyiapkan query INSERT dengan parameter binding
        $sql = 'INSERT INTO pemain (id_tim, nickname, nama_asli, role) VALUES (:id_tim, :nickname, :nama_asli, :role)';
        $stmt = $this->db->prepare($sql);

        // Mengeksekusi INSERT dengan data pemain
        return $stmt->execute([
            ':id_tim' => $idTim,
            ':nickname' => $nickname,
            ':nama_asli' => $namaAsli,
            ':role' => $role,
        ]);
    }

    // Memperbarui data pemain berdasarkan ID
    public function update(int $id, int $idTim, string $nickname, string $namaAsli, string $role): bool
    {
        // Menyiapkan query UPDATE untuk mengubah tim, nickname, nama asli, dan role
        $sql = 'UPDATE pemain SET id_tim = :id_tim, nickname = :nickname, nama_asli = :nama_asli, role = :role WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        // Mengeksekusi query UPDATE dengan parameter terikat
        return $stmt->execute([
            ':id' => $id,
            ':id_tim' => $idTim,
            ':nickname' => $nickname,
            ':nama_asli' => $namaAsli,
            ':role' => $role,
        ]);
    }

    // Menghapus data pemain berdasarkan ID
    public function delete(int $id): bool
    {
        // Menyiapkan dan mengeksekusi query DELETE berdasarkan ID
        $stmt = $this->db->prepare('DELETE FROM pemain WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
