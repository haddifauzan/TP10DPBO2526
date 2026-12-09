<?php

// Memuat konfigurasi dan instance koneksi PDO ke basis data MySQL
require_once __DIR__ . '/config/database.php';

// Memuat seluruh file class Model (lapisan akses database)
require_once __DIR__ . '/Models/GameModel.php';
require_once __DIR__ . '/Models/TurnamenModel.php';
require_once __DIR__ . '/Models/TimModel.php';
require_once __DIR__ . '/Models/PemainModel.php';
require_once __DIR__ . '/Models/PendaftaranModel.php';
require_once __DIR__ . '/Models/PertandinganModel.php';

// Memuat seluruh file class ViewModel (lapisan pengelola state & data binding)
require_once __DIR__ . '/ViewModels/GameViewModel.php';
require_once __DIR__ . '/ViewModels/TurnamenViewModel.php';
require_once __DIR__ . '/ViewModels/TimViewModel.php';
require_once __DIR__ . '/ViewModels/PemainViewModel.php';
require_once __DIR__ . '/ViewModels/PendaftaranViewModel.php';
require_once __DIR__ . '/ViewModels/PertandinganViewModel.php';

// Menangkap parameter entity dan action dari URL (default: turnamen -> list)
$entity = $_GET['entity'] ?? 'turnamen';
$action = $_GET['action'] ?? 'list';

// ============================================================================
// ROUTING ENTITAS: GAME
// ============================================================================
if ($entity === 'game') {
    // Menginisialisasi Model dan ViewModel untuk entitas Game
    $model = new GameModel($pdo);
    $vm = new GameViewModel($model);

    // Memetakan aksi CRUD sesuai parameter action
    switch ($action) {
        case 'list':
            // Menampilkan tabel daftar seluruh game
            echo $vm->renderList(__DIR__ . '/Views/game_list.html');
            break;
        case 'add':
            // Menampilkan formulir tambah game baru
            echo $vm->renderForm(__DIR__ . '/Views/game_form.html');
            break;
        case 'edit':
            // Mengambil ID dari URL dan menampilkan formulir edit game
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/game_form.html', $id);
            break;
        case 'save':
            // Membaca input POST lalu menyimpan game baru dan redirect ke list
            $namaGame = trim((string) ($_POST['nama_game'] ?? ''));
            $genre = trim((string) ($_POST['genre'] ?? ''));
            $vm->addGame($namaGame, $genre);
            header('Location: index.php?entity=game&action=list');
            exit;
        case 'update':
            // Membaca ID & input POST lalu memperbarui data game dan redirect ke list
            $id = (int) ($_GET['id'] ?? 0);
            $namaGame = trim((string) ($_POST['nama_game'] ?? ''));
            $genre = trim((string) ($_POST['genre'] ?? ''));
            $vm->updateGame($id, $namaGame, $genre);
            header('Location: index.php?entity=game&action=list');
            exit;
        case 'delete':
            // Menghapus data game berdasarkan ID lalu redirect ke list
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deleteGame($id);
            header('Location: index.php?entity=game&action=list');
            exit;
        default:
            // Respons fallback jika action tidak valid
            echo 'Invalid action.';
            break;
    }

// ============================================================================
// ROUTING ENTITAS: TURNAMEN
// ============================================================================
} elseif ($entity === 'turnamen') {
    // Menginisialisasi Model Turnamen & Game (untuk dropdown) beserta ViewModel-nya
    $turnamenModel = new TurnamenModel($pdo);
    $gameModel = new GameModel($pdo);
    $vm = new TurnamenViewModel($turnamenModel, $gameModel);

    // Memetakan aksi CRUD untuk entitas Turnamen
    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/turnamen_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/turnamen_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/turnamen_form.html', $id);
            break;
        case 'save':
            // Menangkap payload POST form turnamen dan menyimpannya ke database
            $idGame = (int) ($_POST['id_game'] ?? 0);
            $namaTurnamen = trim((string) ($_POST['nama_turnamen'] ?? ''));
            $tanggalMulai = trim((string) ($_POST['tanggal_mulai'] ?? ''));
            $hadiahTotal = (int) ($_POST['hadiah_total'] ?? 0);
            $status = trim((string) ($_POST['status'] ?? 'Pendaftaran'));
            $vm->addTurnamen($idGame, $namaTurnamen, $tanggalMulai, $hadiahTotal, $status);
            header('Location: index.php?entity=turnamen&action=list');
            exit;
        case 'update':
            // Memperbarui data turnamen berdasarkan ID lalu redirect ke list
            $id = (int) ($_GET['id'] ?? 0);
            $idGame = (int) ($_POST['id_game'] ?? 0);
            $namaTurnamen = trim((string) ($_POST['nama_turnamen'] ?? ''));
            $tanggalMulai = trim((string) ($_POST['tanggal_mulai'] ?? ''));
            $hadiahTotal = (int) ($_POST['hadiah_total'] ?? 0);
            $status = trim((string) ($_POST['status'] ?? 'Pendaftaran'));
            $vm->updateTurnamen($id, $idGame, $namaTurnamen, $tanggalMulai, $hadiahTotal, $status);
            header('Location: index.php?entity=turnamen&action=list');
            exit;
        case 'delete':
            // Menghapus turnamen berdasarkan ID lalu redirect ke list
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deleteTurnamen($id);
            header('Location: index.php?entity=turnamen&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }

// ============================================================================
// ROUTING ENTITAS: TIM
// ============================================================================
} elseif ($entity === 'tim') {
    // Menginisialisasi Model Tim & Game beserta TimViewModel
    $timModel = new TimModel($pdo);
    $gameModel = new GameModel($pdo);
    $vm = new TimViewModel($timModel, $gameModel);

    // Memetakan aksi CRUD untuk entitas Tim
    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/tim_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/tim_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/tim_form.html', $id);
            break;
        case 'save':
            // Menyimpan data tim baru dari form POST lalu redirect ke list
            $idGame = (int) ($_POST['id_game'] ?? 0);
            $namaTim = trim((string) ($_POST['nama_tim'] ?? ''));
            $asalKota = trim((string) ($_POST['asal_kota'] ?? ''));
            $vm->addTim($idGame, $namaTim, $asalKota);
            header('Location: index.php?entity=tim&action=list');
            exit;
        case 'update':
            // Memperbarui data tim berdasarkan ID lalu redirect ke list
            $id = (int) ($_GET['id'] ?? 0);
            $idGame = (int) ($_POST['id_game'] ?? 0);
            $namaTim = trim((string) ($_POST['nama_tim'] ?? ''));
            $asalKota = trim((string) ($_POST['asal_kota'] ?? ''));
            $vm->updateTim($id, $idGame, $namaTim, $asalKota);
            header('Location: index.php?entity=tim&action=list');
            exit;
        case 'delete':
            // Menghapus tim berdasarkan ID lalu redirect ke list
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deleteTim($id);
            header('Location: index.php?entity=tim&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }

// ============================================================================
// ROUTING ENTITAS: PEMAIN
// ============================================================================
} elseif ($entity === 'pemain') {
    // Menginisialisasi Model Pemain & Tim beserta PemainViewModel
    $pemainModel = new PemainModel($pdo);
    $timModel = new TimModel($pdo);
    $vm = new PemainViewModel($pemainModel, $timModel);

    // Memetakan aksi CRUD untuk entitas Pemain
    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/pemain_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/pemain_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/pemain_form.html', $id);
            break;
        case 'save':
            // Menyimpan data pemain baru dari form POST lalu redirect ke list
            $idTim = (int) ($_POST['id_tim'] ?? 0);
            $nickname = trim((string) ($_POST['nickname'] ?? ''));
            $namaAsli = trim((string) ($_POST['nama_asli'] ?? ''));
            $role = trim((string) ($_POST['role'] ?? ''));
            $vm->addPemain($idTim, $nickname, $namaAsli, $role);
            header('Location: index.php?entity=pemain&action=list');
            exit;
        case 'update':
            // Memperbarui data pemain berdasarkan ID lalu redirect ke list
            $id = (int) ($_GET['id'] ?? 0);
            $idTim = (int) ($_POST['id_tim'] ?? 0);
            $nickname = trim((string) ($_POST['nickname'] ?? ''));
            $namaAsli = trim((string) ($_POST['nama_asli'] ?? ''));
            $role = trim((string) ($_POST['role'] ?? ''));
            $vm->updatePemain($id, $idTim, $nickname, $namaAsli, $role);
            header('Location: index.php?entity=pemain&action=list');
            exit;
        case 'delete':
            // Menghapus pemain berdasarkan ID lalu redirect ke list
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deletePemain($id);
            header('Location: index.php?entity=pemain&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }

// ============================================================================
// ROUTING ENTITAS: PENDAFTARAN
// ============================================================================
} elseif ($entity === 'pendaftaran') {
    // Menginisialisasi Model Pendaftaran, Turnamen, dan Tim beserta ViewModel-nya
    $pendaftaranModel = new PendaftaranModel($pdo);
    $turnamenModel = new TurnamenModel($pdo);
    $timModel = new TimModel($pdo);
    $vm = new PendaftaranViewModel($pendaftaranModel, $turnamenModel, $timModel);

    // Memetakan aksi CRUD untuk entitas Pendaftaran
    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/pendaftaran_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/pendaftaran_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/pendaftaran_form.html', $id);
            break;
        case 'save':
            // Menyimpan data pendaftaran baru dari form POST lalu redirect ke list
            $idTurnamen = (int) ($_POST['id_turnamen'] ?? 0);
            $idTim = (int) ($_POST['id_tim'] ?? 0);
            $tanggalDaftar = trim((string) ($_POST['tanggal_daftar'] ?? ''));
            $statusVerifikasi = trim((string) ($_POST['status_verifikasi'] ?? 'Menunggu'));
            $vm->addPendaftaran($idTurnamen, $idTim, $tanggalDaftar, $statusVerifikasi);
            header('Location: index.php?entity=pendaftaran&action=list');
            exit;
        case 'update':
            // Memperbarui data pendaftaran berdasarkan ID lalu redirect ke list
            $id = (int) ($_GET['id'] ?? 0);
            $idTurnamen = (int) ($_POST['id_turnamen'] ?? 0);
            $idTim = (int) ($_POST['id_tim'] ?? 0);
            $tanggalDaftar = trim((string) ($_POST['tanggal_daftar'] ?? ''));
            $statusVerifikasi = trim((string) ($_POST['status_verifikasi'] ?? 'Menunggu'));
            $vm->updatePendaftaran($id, $idTurnamen, $idTim, $tanggalDaftar, $statusVerifikasi);
            header('Location: index.php?entity=pendaftaran&action=list');
            exit;
        case 'delete':
            // Menghapus pendaftaran berdasarkan ID lalu redirect ke list
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deletePendaftaran($id);
            header('Location: index.php?entity=pendaftaran&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }

// ============================================================================
// ROUTING ENTITAS: PERTANDINGAN
// ============================================================================
} elseif ($entity === 'pertandingan') {
    // Menginisialisasi Model Pertandingan, Turnamen, dan Tim beserta ViewModel-nya
    $pertandinganModel = new PertandinganModel($pdo);
    $turnamenModel = new TurnamenModel($pdo);
    $timModel = new TimModel($pdo);
    $vm = new PertandinganViewModel($pertandinganModel, $turnamenModel, $timModel);

    // Memetakan aksi CRUD untuk entitas Pertandingan
    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/pertandingan_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/pertandingan_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/pertandingan_form.html', $id);
            break;
        case 'save':
            // Menyimpan jadwal dan skor pertandingan baru dari form POST lalu redirect
            $idTurnamen = (int) ($_POST['id_turnamen'] ?? 0);
            $idTimA = (int) ($_POST['id_tim_a'] ?? 0);
            $idTimB = (int) ($_POST['id_tim_b'] ?? 0);
            $jadwal = trim((string) ($_POST['jadwal'] ?? ''));
            $skorA = (int) ($_POST['skor_a'] ?? 0);
            $skorB = (int) ($_POST['skor_b'] ?? 0);
            $status = trim((string) ($_POST['status'] ?? 'Terjadwal'));
            $vm->addPertandingan($idTurnamen, $idTimA, $idTimB, $jadwal, $skorA, $skorB, $status);
            header('Location: index.php?entity=pertandingan&action=list');
            exit;
        case 'update':
            // Memperbarui data pertandingan berdasarkan ID lalu redirect ke list
            $id = (int) ($_GET['id'] ?? 0);
            $idTurnamen = (int) ($_POST['id_turnamen'] ?? 0);
            $idTimA = (int) ($_POST['id_tim_a'] ?? 0);
            $idTimB = (int) ($_POST['id_tim_b'] ?? 0);
            $jadwal = trim((string) ($_POST['jadwal'] ?? ''));
            $skorA = (int) ($_POST['skor_a'] ?? 0);
            $skorB = (int) ($_POST['skor_b'] ?? 0);
            $status = trim((string) ($_POST['status'] ?? 'Terjadwal'));
            $vm->updatePertandingan($id, $idTurnamen, $idTimA, $idTimB, $jadwal, $skorA, $skorB, $status);
            header('Location: index.php?entity=pertandingan&action=list');
            exit;
        case 'delete':
            // Menghapus pertandingan berdasarkan ID lalu redirect ke list
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deletePertandingan($id);
            header('Location: index.php?entity=pertandingan&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }

// Respons fallback jika parameter entity tidak dikenali
} else {
    echo 'Invalid entity.';
}
