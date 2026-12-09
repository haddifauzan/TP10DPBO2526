<?php

// Model untuk mengelola operasi CRUD pada tabel pertandingan antar dua tim
class PertandinganModel
{
    // Menyimpan objek koneksi PDO yang diinjeksi melalui constructor
    public function __construct(private PDO $db) {}

    // Mengambil seluruh data pertandingan beserta nama turnamen, Tim A, dan Tim B via JOIN
    public function getAll(): array
    {
        // Melakukan JOIN ke tabel turnamen dan dua kali JOIN ke tabel tim (alias ta dan tb)
        $sql = 'SELECT pt.id, pt.id_turnamen, tr.nama_turnamen,
                       pt.id_tim_a, ta.nama_tim AS nama_tim_a,
                       pt.id_tim_b, tb.nama_tim AS nama_tim_b,
                       pt.jadwal, pt.skor_a, pt.skor_b, pt.status
                FROM pertandingan pt
                JOIN turnamen tr ON pt.id_turnamen = tr.id
                JOIN tim ta ON pt.id_tim_a = ta.id
                JOIN tim tb ON pt.id_tim_b = tb.id
                ORDER BY pt.id ASC';

        // Menjalankan query dan mengembalikan daftar pertandingan
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu baris data pertandingan berdasarkan ID
    public function getById(int $id): ?array
    {
        // Menyiapkan query SELECT dengan filter ID menggunakan prepared statement
        $sql = 'SELECT id, id_turnamen, id_tim_a, id_tim_b, jadwal, skor_a, skor_b, status
                FROM pertandingan
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        // Mengembalikan baris data atau null jika tidak ditemukan
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    // Menambahkan jadwal dan skor pertandingan baru ke tabel pertandingan
    public function create(int $idTurnamen, int $idTimA, int $idTimB, string $jadwal, int $skorA, int $skorB, string $status): bool
    {
        // Menyiapkan query INSERT dengan 7 parameter terikat
        $sql = 'INSERT INTO pertandingan (id_turnamen, id_tim_a, id_tim_b, jadwal, skor_a, skor_b, status)
                VALUES (:id_turnamen, :id_tim_a, :id_tim_b, :jadwal, :skor_a, :skor_b, :status)';
        $stmt = $this->db->prepare($sql);

        // Mengeksekusi query INSERT dengan data pertandingan
        return $stmt->execute([
            ':id_turnamen' => $idTurnamen,
            ':id_tim_a' => $idTimA,
            ':id_tim_b' => $idTimB,
            ':jadwal' => $jadwal,
            ':skor_a' => $skorA,
            ':skor_b' => $skorB,
            ':status' => $status,
        ]);
    }

    // Memperbarui data jadwal, tim, skor, dan status pertandingan berdasarkan ID
    public function update(int $id, int $idTurnamen, int $idTimA, int $idTimB, string $jadwal, int $skorA, int $skorB, string $status): bool
    {
        // Menyiapkan query UPDATE untuk mengubah seluruh kolom pertandingan
        $sql = 'UPDATE pertandingan
                SET id_turnamen = :id_turnamen,
                    id_tim_a = :id_tim_a,
                    id_tim_b = :id_tim_b,
                    jadwal = :jadwal,
                    skor_a = :skor_a,
                    skor_b = :skor_b,
                    status = :status
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        // Mengeksekusi query UPDATE dengan parameter terikat
        return $stmt->execute([
            ':id' => $id,
            ':id_turnamen' => $idTurnamen,
            ':id_tim_a' => $idTimA,
            ':id_tim_b' => $idTimB,
            ':jadwal' => $jadwal,
            ':skor_a' => $skorA,
            ':skor_b' => $skorB,
            ':status' => $status,
        ]);
    }

    // Menghapus data pertandingan berdasarkan ID
    public function delete(int $id): bool
    {
        // Menyiapkan dan mengeksekusi query DELETE berdasarkan ID
        $stmt = $this->db->prepare('DELETE FROM pertandingan WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
