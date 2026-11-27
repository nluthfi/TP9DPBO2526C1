<?php
require_once __DIR__ . '/models/TabelLowongan.php';
require_once __DIR__ . '/views/ViewLowongan.php';
require_once __DIR__ . '/presenters/PresenterLowongan.php';

$model = new TabelLowongan('localhost', 'mvp_kandidat_db', 'root', '');
$view = new ViewLowongan();
$presenter = new PresenterLowongan($model, $view);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'tambah') {
        $presenter->tambahLowongan(
            (string)($_POST['judulPosisi'] ?? ''),
            (string)($_POST['departemen'] ?? ''),
            (string)($_POST['lokasi'] ?? ''),
            (int)($_POST['kuota'] ?? 1),
            (string)($_POST['status'] ?? 'Dibuka')
        );
    } elseif ($action === 'ubah') {
        $presenter->ubahLowongan(
            (int)($_POST['id'] ?? 0),
            (string)($_POST['judulPosisi'] ?? ''),
            (string)($_POST['departemen'] ?? ''),
            (string)($_POST['lokasi'] ?? ''),
            (int)($_POST['kuota'] ?? 1),
            (string)($_POST['status'] ?? 'Dibuka')
        );
    } elseif ($action === 'hapus') {
        $presenter->hapusLowongan((int)($_POST['id'] ?? 0));
    }

    header("Location: lowongan.php");
    exit();
} else {
    $screen = $_GET['screen'] ?? 'list';
    if ($screen === 'add') {
        echo $presenter->tampilkanFormLowongan();
    } elseif ($screen === 'edit' && isset($_GET['id'])) {
        echo $presenter->tampilkanFormLowongan((int)$_GET['id']);
    } else {
        echo $presenter->tampilkanLowongan();
    }
}
?>
