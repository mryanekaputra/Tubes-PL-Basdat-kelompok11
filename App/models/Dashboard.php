<?php
class Dashboard {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function availablePeriods(): array {
        $periods = $this->db->query("
            SELECT DISTINCT periode
            FROM program_kerja
            WHERE periode IS NOT NULL AND TRIM(periode) <> ''
        ")->fetchAll(PDO::FETCH_COLUMN);

        $periods = array_values(array_unique(array_map('trim', $periods)));

        $rapatYears = $this->db->query("
            SELECT DISTINCT YEAR(tanggal_rapat) AS y
            FROM rapat_koordinasi
            WHERE tanggal_rapat IS NOT NULL
        ")->fetchAll(PDO::FETCH_COLUMN);

        foreach ($rapatYears as $year) {
            $yearStr = (string)$year;
            if ($yearStr === '' || $yearStr === '0') {
                continue;
            }
            $covered = false;
            foreach ($periods as $p) {
                if (str_contains($p, $yearStr)) {
                    $covered = true;
                    break;
                }
            }
            if (!$covered) {
                $periods[] = $yearStr;
            }
        }

        if (!$periods) {
            $tahunSekarang = (int)date('Y');
            $periods[] = $tahunSekarang . '/' . ($tahunSekarang + 1);
        }

        usort($periods, static fn(string $a, string $b): int => strnatcasecmp($b, $a));
        return $periods;
    }

    public function resolveSelectedPeriode(?string $requested, array $periods): string {
        $requested = trim((string)$requested);
        if ($requested === 'all') {
            return 'all';
        }
        if ($requested !== '' && in_array($requested, $periods, true)) {
            return $requested;
        }
        return $periods[0] ?? 'all';
    }

    private function extractYears(string $periode): array {
        if (!preg_match_all('/\b(?:19|20)\d{2}\b/', $periode, $matches)) {
            return [];
        }
        return array_values(array_unique(array_map('intval', $matches[0])));
    }

    private function prokerCondition(string $periode, string $alias = 'p'): array {
        if ($periode === 'all') {
            return ['1=1', []];
        }
        return ["$alias.periode = ?", [$periode]];
    }

    private function rapatCondition(string $periode, string $prokerAlias = 'p', string $rapatAlias = 'r'): array {
        if ($periode === 'all') {
            return ['1=1', []];
        }
        $years = $this->extractYears($periode);
        if ($years) {
            $placeholders = implode(',', array_fill(0, count($years), '?'));
            return [
                "($prokerAlias.periode = ? OR ($rapatAlias.id_proker IS NULL AND YEAR($rapatAlias.tanggal_rapat) IN ($placeholders)))",
                array_merge([$periode], $years),
            ];
        }
        return ["$prokerAlias.periode = ?", [$periode]];
    }

    private function paginate(string $countSql, string $dataSql, array $params, int $limit, int $page): array {
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $totalPages = max(1, (int)ceil($total / max(1, $limit)));
        $safePage = max(1, min($page, $totalPages));
        $offset = ($safePage - 1) * $limit;

        $dataStmt = $this->db->prepare($dataSql . " LIMIT $limit OFFSET $offset");
        $dataStmt->execute($params);

        return [
            'rows' => $dataStmt->fetchAll(),
            'total' => $total,
            'page' => $safePage,
            'total_pages' => $totalPages,
        ];
    }

    public function summary(string $periode = 'all'): array {
        [$pWhere, $pParams] = $this->prokerCondition($periode, 'p');
        [$rWhere, $rParams] = $this->rapatCondition($periode, 'p', 'r');

        $prokerStmt = $this->db->prepare("
            SELECT
                COUNT(*) AS total_proker,
                SUM(CASE WHEN p.status_persiapan <> 'Selesai' THEN 1 ELSE 0 END) AS proker_belum,
                SUM(CASE WHEN p.status_persiapan = 'Selesai' THEN 1 ELSE 0 END) AS proker_selesai
            FROM program_kerja p
            WHERE $pWhere
        ");
        $prokerStmt->execute($pParams);
        $prokerStats = $prokerStmt->fetch() ?: [];

        $dokStmt = $this->db->prepare("
            SELECT
                COUNT(*) AS total_dokumen,
                SUM(CASE WHEN dok.status_dokumen = 'Draft' THEN 1 ELSE 0 END) AS dokumen_draft,
                SUM(CASE WHEN dok.status_dokumen = 'Final' THEN 1 ELSE 0 END) AS dokumen_final
            FROM dokumen_kegiatan dok
            JOIN program_kerja p ON p.id_proker = dok.id_proker
            WHERE $pWhere
        ");
        $dokStmt->execute($pParams);
        $dokStats = $dokStmt->fetch() ?: [];

        $rapatStmt = $this->db->prepare("
            SELECT
                COUNT(*) AS total_rapat,
                SUM(CASE WHEN r.tanggal_rapat >= NOW() THEN 1 ELSE 0 END) AS rapat_mendatang,
                SUM(CASE WHEN r.hasil_keputusan IS NULL OR TRIM(r.hasil_keputusan) = '' THEN 1 ELSE 0 END) AS rapat_kosong
            FROM rapat_koordinasi r
            LEFT JOIN program_kerja p ON p.id_proker = r.id_proker
            WHERE $rWhere
        ");
        $rapatStmt->execute($rParams);
        $rapatStats = $rapatStmt->fetch() ?: [];

        $orgStats = $this->db->query("
            SELECT
                (SELECT COUNT(*) FROM divisi) AS total_divisi,
                (SELECT COUNT(*) FROM pengurus) AS total_pengurus,
                (SELECT COUNT(*) FROM pengurus WHERE status_aktif = 'Aktif') AS total_pengurus_aktif
        ")->fetch() ?: [];

        return [
            'total_proker' => (int)($prokerStats['total_proker'] ?? 0),
            'proker_belum' => (int)($prokerStats['proker_belum'] ?? 0),
            'proker_selesai' => (int)($prokerStats['proker_selesai'] ?? 0),
            'total_dokumen' => (int)($dokStats['total_dokumen'] ?? 0),
            'dokumen_draft' => (int)($dokStats['dokumen_draft'] ?? 0),
            'dokumen_final' => (int)($dokStats['dokumen_final'] ?? 0),
            'total_rapat' => (int)($rapatStats['total_rapat'] ?? 0),
            'rapat_mendatang' => (int)($rapatStats['rapat_mendatang'] ?? 0),
            'rapat_kosong' => (int)($rapatStats['rapat_kosong'] ?? 0),
            'total_divisi' => (int)($orgStats['total_divisi'] ?? 0),
            'total_pengurus' => (int)($orgStats['total_pengurus'] ?? 0),
            'total_pengurus_aktif' => (int)($orgStats['total_pengurus_aktif'] ?? 0),
        ];
    }

    public function completeness(string $periode = 'all', int $limit = 5, int $page = 1, string $sort = 'newest'): array {
        [$pWhere, $pParams] = $this->prokerCondition($periode, 'p');
        $orderMap = [
            'az' => 'p.nama_proker ASC, p.id_proker DESC',
            'za' => 'p.nama_proker DESC, p.id_proker DESC',
            'newest' => 'p.id_proker DESC',
        ];
        $orderBy = $orderMap[$sort] ?? $orderMap['newest'];

        $countSql = "SELECT COUNT(*) FROM program_kerja p WHERE $pWhere";
        $dataSql = "
            SELECT p.id_proker, p.nama_proker, p.periode, d.nama_divisi,
                   COUNT(dok.id_dokumen) AS total_dokumen,
                   SUM(CASE WHEN dok.status_dokumen = 'Final' THEN 1 ELSE 0 END) AS dokumen_final,
                   SUM(CASE WHEN dok.status_dokumen = 'Draft' THEN 1 ELSE 0 END) AS dokumen_draft
            FROM program_kerja p
            JOIN divisi d ON d.id_divisi = p.id_divisi
            LEFT JOIN dokumen_kegiatan dok ON dok.id_proker = p.id_proker
            WHERE $pWhere
            GROUP BY p.id_proker, p.nama_proker, p.periode, d.nama_divisi
            ORDER BY $orderBy
        ";
        return $this->paginate($countSql, $dataSql, $pParams, $limit, $page);
    }

    public function prokerList(string $periode = 'all', int $limit = 5, int $page = 1): array {
        [$pWhere, $pParams] = $this->prokerCondition($periode, 'p');
        $countSql = "SELECT COUNT(*) FROM program_kerja p WHERE $pWhere";
        $dataSql = "
            SELECT p.*, d.nama_divisi
            FROM program_kerja p
            JOIN divisi d ON d.id_divisi = p.id_divisi
            WHERE $pWhere
            ORDER BY (p.status_persiapan = 'Selesai') ASC, p.tanggal_pelaksanaan ASC, p.id_proker DESC
        ";
        return $this->paginate($countSql, $dataSql, $pParams, $limit, $page);
    }

    public function draftDocuments(string $periode = 'all', int $limit = 5, int $page = 1): array {
        [$pWhere, $pParams] = $this->prokerCondition($periode, 'p');
        $where = "$pWhere AND dok.status_dokumen = 'Draft'";
        $countSql = "
            SELECT COUNT(*)
            FROM dokumen_kegiatan dok
            JOIN program_kerja p ON p.id_proker = dok.id_proker
            WHERE $where
        ";
        $dataSql = "
            SELECT dok.*, p.nama_proker, p.periode, d.nama_divisi
            FROM dokumen_kegiatan dok
            JOIN program_kerja p ON p.id_proker = dok.id_proker
            JOIN divisi d ON d.id_divisi = p.id_divisi
            WHERE $where
            ORDER BY dok.id_dokumen DESC
        ";
        return $this->paginate($countSql, $dataSql, $pParams, $limit, $page);
    }

    public function rapatList(string $periode = 'all', int $limit = 5, int $page = 1): array {
        [$rWhere, $rParams] = $this->rapatCondition($periode, 'p', 'r');
        $countSql = "
            SELECT COUNT(*)
            FROM rapat_koordinasi r
            LEFT JOIN program_kerja p ON p.id_proker = r.id_proker
            WHERE $rWhere
        ";
        $dataSql = "
            SELECT r.*, p.nama_proker, p.periode
            FROM rapat_koordinasi r
            LEFT JOIN program_kerja p ON p.id_proker = r.id_proker
            WHERE $rWhere
            ORDER BY r.tanggal_rapat DESC, r.id_rapat DESC
        ";
        return $this->paginate($countSql, $dataSql, $rParams, $limit, $page);
    }

    public function divisiOverview(string $periode = 'all'): array {
        $params = [];
        $prokerJoinCondition = "p.id_divisi = d.id_divisi";
        if ($periode !== 'all') {
            $prokerJoinCondition .= " AND p.periode = ?";
            $params[] = $periode;
        }
        $stmt = $this->db->prepare("
            SELECT d.id_divisi, d.nama_divisi, d.fokus_kegiatan,
                   COUNT(DISTINCT CASE WHEN pg.status_aktif = 'Aktif' THEN pg.id_pengurus END) AS pengurus_aktif,
                   COUNT(DISTINCT p.id_proker) AS total_proker
            FROM divisi d
            LEFT JOIN pengurus pg ON pg.id_divisi = d.id_divisi
            LEFT JOIN program_kerja p ON $prokerJoinCondition
            GROUP BY d.id_divisi, d.nama_divisi, d.fokus_kegiatan
            ORDER BY d.nama_divisi ASC
        ");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
