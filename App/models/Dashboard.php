<?php
class Dashboard {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function availablePeriodes(): array {
        $rows = $this->db->query("
            SELECT DISTINCT periode 
            FROM program_kerja 
            WHERE periode IS NOT NULL AND periode <> '' 
            ORDER BY periode DESC
        ")->fetchAll(PDO::FETCH_COLUMN);

        $tahunSekarang = (int) date('Y');
        $periodeTerbaru = $tahunSekarang . '/' . ($tahunSekarang + 1); // '2026/2027'

        if (!in_array($periodeTerbaru, $rows, true)) {
            array_unshift($rows, $periodeTerbaru);
        }

        return $rows;
    }

    public function summary(string $periode): array {
        $stmtProkerBelum = $this->db->prepare("
            SELECT COUNT(*) FROM program_kerja 
            WHERE status_persiapan <> 'Selesai' AND periode = :periode
        ");
        $stmtProkerBelum->execute(['periode' => $periode]);

        $stmtDokumenDraft = $this->db->prepare("
            SELECT COUNT(*) FROM dokumen_kegiatan dok
            JOIN program_kerja p ON p.id_proker = dok.id_proker
            WHERE dok.status_dokumen = 'Draft' AND p.periode = :periode
        ");
        $stmtDokumenDraft->execute(['periode' => $periode]);

        $stmtRapatKosong = $this->db->prepare("
            SELECT COUNT(*) FROM rapat_koordinasi rk
            JOIN program_kerja p ON p.id_proker = rk.id_proker
            WHERE (rk.hasil_keputusan IS NULL OR rk.hasil_keputusan = '') AND p.periode = :periode
        ");
        $stmtRapatKosong->execute(['periode' => $periode]);

        $stmtTotalProker = $this->db->prepare("
            SELECT COUNT(*) FROM program_kerja 
            WHERE periode = :periode
        ");
        $stmtTotalProker->execute(['periode' => $periode]);

        return [
            'proker_belum'  => (int) $stmtProkerBelum->fetchColumn(),
            'dokumen_draft' => (int) $stmtDokumenDraft->fetchColumn(),
            'rapat_kosong'  => (int) $stmtRapatKosong->fetchColumn(),
            'total_proker'  => (int) $stmtTotalProker->fetchColumn(),
        ];
    }

    public function completeness(string $periode): array {
        $stmt = $this->db->prepare("
            SELECT p.id_proker, p.nama_proker, d.nama_divisi,
            COUNT(dok.id_dokumen) total_dokumen,
            SUM(CASE WHEN dok.status_dokumen='Final' THEN 1 ELSE 0 END) dokumen_final,
            SUM(CASE WHEN dok.status_dokumen='Draft' THEN 1 ELSE 0 END) dokumen_draft
            FROM program_kerja p 
            JOIN divisi d ON d.id_divisi = p.id_divisi
            LEFT JOIN dokumen_kegiatan dok ON dok.id_proker = p.id_proker
            WHERE p.periode = :periode
            GROUP BY p.id_proker 
            ORDER BY p.id_proker DESC
        ");
        $stmt->execute(['periode' => $periode]);
        return $stmt->fetchAll();
    }
}