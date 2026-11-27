<?php
require_once __DIR__ . '/KontrakView.php';

class ViewLowongan implements KontrakView {
    private string $skinPath;
    private string $formPath;

    public function __construct(string $skinPath = '', string $formPath = '') {
        $this->skinPath = $skinPath ?: __DIR__ . '/../template/skin_lowongan.html';
        $this->formPath = $formPath ?: __DIR__ . '/../template/form_lowongan.html';
    }

    public function renderDaftar(string $tableRowsHtml, int $totalData): string {
        $template = file_get_contents($this->skinPath);

        $tokens = [
            '{{TABLE_ROWS}}' => $tableRowsHtml,
            '{{TOTAL_DATA}}' => (string)$totalData,
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }

    public function renderForm(string $title, string $action, array $formData = []): string {
        $template = file_get_contents($this->formPath);

        $tokens = [
            '{{FORM_TITLE}}'     => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
            '{{ACTION}}'         => htmlspecialchars($action, ENT_QUOTES, 'UTF-8'),
            '{{ID}}'             => htmlspecialchars((string)($formData['id'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{JUDUL_POSISI}}'   => htmlspecialchars($formData['judulPosisi'] ?? '', ENT_QUOTES, 'UTF-8'),
            '{{DEPARTEMEN}}'     => htmlspecialchars($formData['departemen'] ?? '', ENT_QUOTES, 'UTF-8'),
            '{{LOKASI}}'         => htmlspecialchars($formData['lokasi'] ?? '', ENT_QUOTES, 'UTF-8'),
            '{{KUOTA}}'          => htmlspecialchars((string)($formData['kuota'] ?? 1), ENT_QUOTES, 'UTF-8'),
            '{{STATUS_OPTIONS}}' => $formData['statusOptions'] ?? '',
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }
}
?>
