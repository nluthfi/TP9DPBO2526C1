<?php
require_once __DIR__ . '/KontrakPresenterLowongan.php';
require_once __DIR__ . '/../models/KontrakModelLowongan.php';
require_once __DIR__ . '/../views/KontrakView.php';

class PresenterLowongan implements KontrakPresenterLowongan {
    private const ALLOWED_STATUS = ['Dibuka', 'Ditutup'];

    private KontrakModelLowongan $model;
    private KontrakView $view;

    public function __construct(KontrakModelLowongan $model, KontrakView $view) {
        $this->model = $model;
        $this->view = $view;
    }

    private function normalizeStatus(string $status): string {
        $status = trim($status);
        return in_array($status, self::ALLOWED_STATUS, true) ? $status : 'Dibuka';
    }

    private function buildStatusOptionsHtml(string $selectedStatus): string {
        $selectedStatus = $this->normalizeStatus($selectedStatus);
        $optionsHtml = '';
        foreach (self::ALLOWED_STATUS as $statusOption) {
            $selectedAttr = ($statusOption === $selectedStatus) ? ' selected' : '';
            $escaped = htmlspecialchars($statusOption, ENT_QUOTES, 'UTF-8');
            $optionsHtml .= "<option value=\"{$escaped}\"{$selectedAttr}>{$escaped}</option>";
        }
        return $optionsHtml;
    }

    private function buildRowHtml(int $no, Lowongan $lowongan): string {
        $id = (int)$lowongan->getId();
        $judulPosisi = htmlspecialchars($lowongan->getJudulPosisi(), ENT_QUOTES, 'UTF-8');
        $departemen = htmlspecialchars($lowongan->getDepartemen(), ENT_QUOTES, 'UTF-8');
        $lokasi = htmlspecialchars($lowongan->getLokasi(), ENT_QUOTES, 'UTF-8');
        $kuota = number_format($lowongan->getKuota()) . ' Orang';
        $status = $lowongan->getStatus();
        $statusLabel = htmlspecialchars($status, ENT_QUOTES, 'UTF-8');
        $badgeClass = ($status === 'Dibuka') ? 'badge badge-open' : 'badge badge-closed';

        return "<tr>
            <td class='col-id'>{$no}</td>
            <td><strong>{$judulPosisi}</strong></td>
            <td>{$departemen}</td>
            <td>{$lokasi}</td>
            <td>{$kuota}</td>
            <td><span class='{$badgeClass}'>{$statusLabel}</span></td>
            <td class='col-actions'>
                <a href='lowongan.php?screen=edit&id={$id}' class='btn btn-edit'>Edit</a>
                <form method='post' action='lowongan.php' style='display:inline;' onsubmit=\"return confirm('Hapus lowongan ini?')\">
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn btn-delete'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    public function tampilkanLowongan(): string {
        $listLowongan = $this->model->getAllLowongan();
        $totalLowongan = count($listLowongan);

        $rowsHtml = '';
        if (empty($listLowongan)) {
            $rowsHtml = '<tr><td colspan="7" style="text-align:center;color:#6b7280;padding:24px;">Belum ada data lowongan.</td></tr>';
        } else {
            $no = 1;
            foreach ($listLowongan as $lowongan) {
                $rowsHtml .= $this->buildRowHtml($no, $lowongan);
                $no++;
            }
        }

        return $this->view->renderDaftar($rowsHtml, $totalLowongan);
    }

    public function tampilkanFormLowongan(?int $id = null): string {
        if ($id !== null) {
            $lowongan = $this->model->getLowonganById($id);
            if ($lowongan === null) {
                header("Location: lowongan.php");
                exit();
            }

            $formData = [
                'id'            => $lowongan->getId(),
                'judulPosisi'   => $lowongan->getJudulPosisi(),
                'departemen'    => $lowongan->getDepartemen(),
                'lokasi'        => $lowongan->getLokasi(),
                'kuota'         => $lowongan->getKuota(),
                'statusOptions' => $this->buildStatusOptionsHtml($lowongan->getStatus()),
            ];
            return $this->view->renderForm("Ubah Data Lowongan", "ubah", $formData);
        }

        return $this->view->renderForm("Tambah Lowongan Baru", "tambah", [
            'kuota'         => 1,
            'statusOptions' => $this->buildStatusOptionsHtml('Dibuka'),
        ]);
    }

    public function tambahLowongan(string $judulPosisi, string $departemen, string $lokasi, int $kuota, string $status): void {
        $judulPosisi = trim($judulPosisi);
        $departemen = trim($departemen);
        $lokasi = trim($lokasi);
        $kuota = max(1, $kuota);
        $status = $this->normalizeStatus($status);

        if ($judulPosisi !== '' && $departemen !== '' && $lokasi !== '') {
            $this->model->addLowongan($judulPosisi, $departemen, $lokasi, $kuota, $status);
        }

        header("Location: lowongan.php");
        exit();
    }

    public function ubahLowongan(int $id, string $judulPosisi, string $departemen, string $lokasi, int $kuota, string $status): void {
        $judulPosisi = trim($judulPosisi);
        $departemen = trim($departemen);
        $lokasi = trim($lokasi);
        $kuota = max(1, $kuota);
        $status = $this->normalizeStatus($status);

        if ($id > 0 && $judulPosisi !== '' && $departemen !== '' && $lokasi !== '') {
            $this->model->updateLowongan($id, $judulPosisi, $departemen, $lokasi, $kuota, $status);
        }

        header("Location: lowongan.php");
        exit();
    }

    public function hapusLowongan(int $id): void {
        if ($id > 0) {
            $this->model->deleteLowongan($id);
        }

        header("Location: lowongan.php");
        exit();
    }
}
?>
