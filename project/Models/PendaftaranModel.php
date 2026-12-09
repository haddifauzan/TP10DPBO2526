<?php

// Model untuk mengelola operasi CRUD pada tabel pendaftaran tim ke turnamen
class PendaftaranModel
{
    // Menyimpan objek koneksi PDO yang diinjeksi melalui constructor
    public function __construct(private PDO $db) {}

    // Mengambil seluruh data pendaftaran beserta nama turnamen dan nama tim via JOIN
    public function getAll(): array
    {
        // Menggabungkan tabel pendaftaran dengan tabel turnamen dan tabel tim
        $sql = 'SELECT pd.id, pd.id_turnamen, tr.nama_turnamen, pd.id_tim, tm.nama_tim, pd.tanggal_daftar, pd.status_verifikasi
                FROM pendaftaran pd
                JOIN turnamen tr ON pd.id_turnamen = tr.id
                JOIN tim tm ON pd.id_tim = tm.id
                ORDER BY pd.id ASC';

        // Menjalankan query dan mengembalikan daftar pendaftaran
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu baris data pendaftaran berdasarkan ID
    public function getById(int $id): ?array
    {
        // Menyiapkan query SELECT berdasarkan ID menggunakan prepared statement
        $sql = 'SELECT id, id_turnamen, id_tim, tanggal_daftar, status_verifikasi
                FROM pendaftaran
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        // Mengembalikan hasil query atau null jika tidak ditemukan
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row !== false ? $row : null;
    }

    // Menambahkan data pendaftaran baru ke tabel pendaftaran
    public function create(int $idTurnamen, int $idTim, string $tanggalDaftar, string $statusVerifikasi): bool
    {
        // Menyiapkan query INSERT dengan parameter binding
        $sql = 'INSERT INTO pendaftaran (id_turnamen, id_tim, tanggal_daftar, status_verifikasi)
                VALUES (:id_turnamen, :id_tim, :tanggal_daftar, :status_verifikasi)';
        $stmt = $this->db->prepare($sql);

        // Mengeksekusi INSERT dengan data turnamen, tim, tanggal, dan status verifikasi
        return $stmt->execute([
            ':id_turnamen' => $idTurnamen,
            ':id_tim' => $idTim,
            ':tanggal_daftar' => $tanggalDaftar,
            ':status_verifikasi' => $statusVerifikasi,
        ]);
    }

    // Memperbarui data pendaftaran berdasarkan ID
    public function update(int $id, int $idTurnamen, int $idTim, string $tanggalDaftar, string $statusVerifikasi): bool
    {
        // Menyiapkan query UPDATE untuk mengubah seluruh kolom pendaftaran
        $sql = 'UPDATE pendaftaran
                SET id_turnamen = :id_turnamen,
                    id_tim = :id_tim,
                    tanggal_daftar = :tanggal_daftar,
                    status_verifikasi = :status_verifikasi
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        // Mengeksekusi UPDATE dengan parameter terikat
        return $stmt->execute([
            ':id' => $id,
            ':id_turnamen' => $idTurnamen,
            ':id_tim' => $idTim,
            ':tanggal_daftar' => $tanggalDaftar,
            ':status_verifikasi' => $statusVerifikasi,
        ]);
    }

    // Menghapus data pendaftaran berdasarkan ID
    public function delete(int $id): bool
    {
        // Menyiapkan dan mengeksekusi query DELETE berdasarkan ID
        $stmt = $this->db->prepare('DELETE FROM pendaftaran WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
