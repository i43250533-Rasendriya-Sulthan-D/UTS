<?php
/**
 * SIAKAD MINI - POLITEKNIK NEGERI JEMBER
 * Update: Layout Sidebar, Generic Avatar, & Info Prodi/Jurusan
 */

session_start();

// --- 1. LOGIKA DATA & FILTER ---
if (!isset($_SESSION['akademik'])) {
    $_SESSION['akademik'] = ['tahun' => '2025/2026', 'semester' => 'Genap', 'tab' => 'dashboard'];
}

if (isset($_GET['set_tab'])) $_SESSION['akademik']['tab'] = $_GET['set_tab'];

if (isset($_POST['update_filter'])) {
    $_SESSION['akademik']['tahun'] = $_POST['tahun'];
    $_SESSION['akademik']['semester'] = $_POST['semester'];
}

// --- 2. LOGIKA OOP ---
abstract class User {
    protected $nama, $id, $prodi, $jurusan, $avatar, $status;
    public function __construct($n, $i, $p, $j, $av, $s) {
        $this->nama = $n; $this->id = $i; $this->prodi = $p; $this->jurusan = $j;
        $this->avatar = $av; $this->status = $s;
    }
}

class Mahasiswa extends User {
    private $kumpulanNilai = [
        "2025/2026-Genap" => [
            ["kode" => "BDIG401", "mk" => "Pemrograman Berorientasi Objek", "n" => 93, "sks" => 3, "dosen" => "Eka Yuniar, S.Kom., MMSI", "icon" => "bi-code-square"],
            ["kode" => "BDIG402", "mk" => "Pendidikan Kewarganegaraan", "n" => 87, "sks" => 2, "dosen" => "Drs.H. Imam Suparto, M.Sc., M.M., M.Pd.", "icon" => "bi-graph-up"],
            ["kode" => "BDIG403", "mk" => "Workshop Visualisasi Keputusan Bisnis", "n" => 85, "sks" => 4, "dosen" => "Imam Abori, S.E., M.M.", "icon" => "bi-database"],
            ["kode" => "BDIG404", "mk" => "Intermediate English", "n" => 83, "sks" => 3, "dosen" => "Nodistya S. Indrastana, M.Pd.", "icon" => "bi-palette"]
        ],
        "2025/2026-Ganjil" => [
            ["kode" => "BDIG501", "mk" => "Dasar-dasar Akuntansi", "n" => 90, "sks" => 3, "dosen" => "Fitriya Andriyani, S.Pd., M.Akun", "icon" => "bi-cart-check"],
            ["kode" => "BDIG402", "mk" => "Literasi Digital", "n" => 87, "sks" => 4, "dosen" => "Muhammad Bahanan, S.E., M.M.", "icon" => "bi-graph-up"]
        ]
    ];

    public function getProfil() {
        return [
            'nama' => $this->nama, 
            'id' => $this->id, 
            'prodi' => $this->prodi, 
            'jurusan' => $this->jurusan,
            'avatar' => $this->avatar, 
            'status' => $this->status
        ];
    }

    public function getNilaiAktif($tahun, $semester) {
        $key = "$tahun-$semester";
        return $this->kumpulanNilai[$key] ?? [];
    }

    public function konversiHuruf($n) {
        return ($n >= 85) ? 'A' : (($n >= 75) ? 'B' : 'C');
    }

    public function hitungIPK($data) {
        if (empty($data)) return 0;
        $totalBobot = 0; $totalSKS = 0;
        foreach($data as $item) {
            $grade = ($item['n'] >= 85) ? 4 : (($item['n'] >= 75) ? 3 : 2);
            $totalBobot += ($grade * $item['sks']);
            $totalSKS += $item['sks'];
        }
        return ($totalSKS == 0) ? 0 : ($totalBobot / $totalSKS);
    }
}

// --- 3. INSTANSIASI ---
// Menggunakan UI Avatars untuk foto profil biasa (berdasarkan inisial nama)
$avatarGenerik = 'https://ui-avatars.com/api/?name=Rasendriya+Sulthan+Denishatmaja&background=3182ce&color=fff&size=128';

$mhs = new Mahasiswa(
    "Rasendriya Sulthan Denishatmaja", 
    "143250533", 
    "Bisnis Digital-D4", 
    "Bisnis",
    $avatarGenerik, 
    "AKTIF"
);

$tahunAktif = $_SESSION['akademik']['tahun'];
$semesterAktif = $_SESSION['akademik']['semester'];
$currentTab = $_SESSION['akademik']['tab'];
$nilaiData = $mhs->getNilaiAktif($tahunAktif, $semesterAktif);
$ipkValue = number_format($mhs->hitungIPK($nilaiData), 2);
$profil = $mhs->getProfil();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIAKAD MINI | Politeknik Negeri Jember</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { background: #f4f7fe; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .nav-container { background: white; border-radius: 12px; padding: 10px 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
        .btn-siakad { background: #1a202c; color: white; border-radius: 8px; font-weight: 700; text-decoration: none; padding: 8px 15px; display: inline-block; }
        .brand-subtitle { font-size: 0.65rem; display: block; color: #a0aec0; font-weight: 600; margin-top: 2px; }
        .nav-link-custom { color: #718096; font-weight: 600; text-decoration: none; padding: 8px 15px; border-radius: 8px; }
        .nav-link-custom.active { color: #3182ce; background: #ebf8ff; }

        .glass-card { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border-radius: 20px; border: 1px solid white; padding: 25px; }
        
        .ipk-card { background: #007bff; color: white; border-radius: 20px; padding: 30px; text-align: center; }
        .ipk-num { font-size: 4rem; font-weight: 800; line-height: 1; }

        .mk-card { background: white; border-radius: 18px; border: 1px solid #edf2f7; padding: 18px; transition: 0.3s; height: 100%; }
        .mk-card:hover { border-color: #3182ce; transform: translateY(-3px); }
        .grade-badge { background: #e6f0ff; color: #3182ce; font-weight: 800; border-radius: 8px; padding: 5px 12px; }
        .dosen-text { font-size: 0.75rem; color: #718096; font-weight: 500; }
        
        .filter-box { background: white; border-radius: 15px; padding: 20px; border-bottom: 4px solid #ffc300; }

        @media print {
            .nav-container, .filter-box, .btn-print, .btn-siakad, .glass-card { display: none !important; }
            .col-lg-4 { display: none; }
            .col-lg-8 { width: 100%; }
            body { background: white; }
            .bg-white { box-shadow: none !important; border: 1px solid #ddd !important; }
        }
    </style>
</head>
<body>

<div class="container py-4">
    <div class="nav-container d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex gap-2 align-items-center">
            <div class="text-center me-2">
                <div class="btn-siakad"><i class="bi bi-mortarboard-fill me-2"></i>SIAKAD MINI</div>
                <span class="brand-subtitle">Politeknik Negeri Jember</span>
            </div>
            <a href="?set_tab=dashboard" class="nav-link-custom <?= $currentTab == 'dashboard' ? 'active' : '' ?>"><i class="bi bi-grid-fill me-2"></i>Dashboard</a>
            <a href="?set_tab=khs" class="nav-link-custom <?= $currentTab == 'khs' ? 'active' : '' ?>"><i class="bi bi-file-earmark-text me-2"></i>KHS Digital</a>
        </div>
        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-bell"></i>
            <img src="<?= $profil['avatar'] ?>" class="rounded-circle" width="35" alt="Avatar">
        </div>
    </div>

    <div class="mb-4">
        <small class="text-muted fw-bold">PORTAL AKADEMIK</small>
        <h4 class="fw-bold"><?= strtoupper($profil['nama']) ?></h4>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="filter-box shadow-sm mb-4">
                <form method="POST">
                    <label class="small fw-bold text-muted mb-2">PERIODE AKADEMIK</label>
                    <select name="tahun" class="form-select border-0 bg-light mb-2 fw-bold">
                        <option value="2025/2026" <?= $tahunAktif == '2025/2026' ? 'selected' : '' ?>>T.A 2025/2026</option>
                    </select>
                    <select name="semester" class="form-select border-0 bg-light mb-3 fw-bold">
                        <option value="Ganjil" <?= $semesterAktif == 'Ganjil' ? 'selected' : '' ?>>Ganjil</option>
                        <option value="Genap" <?= $semesterAktif == 'Genap' ? 'selected' : '' ?>>Genap</option>
                    </select>
                    <button type="submit" name="update_filter" class="btn btn-primary w-100 fw-bold">UPDATE DATA</button>
                </form>
            </div>

            <div class="glass-card mb-4 text-center">
                <img src="<?= $profil['avatar'] ?>" class="rounded-circle border border-4 border-white shadow-sm mb-3" width="90" alt="Profile Picture">
                <h6 class="fw-bold mb-1"><?= $profil['nama'] ?></h6>
                <p class="text-muted small mb-3"><?= $profil['id'] ?></p>
                
                <div class="text-start bg-white p-3 rounded-3 mb-3 border small">
                    <div class="mb-2">
                        <div class="text-muted fw-bold" style="font-size: 0.7rem;">PROGRAM STUDI</div>
                        <div class="fw-bold text-dark"><?= $profil['prodi'] ?></div>
                    </div>
                    <div>
                        <div class="text-muted fw-bold" style="font-size: 0.7rem;">JURUSAN</div>
                        <div class="fw-bold text-dark"><?= $profil['jurusan'] ?></div>
                    </div>
                </div>
                <span class="badge bg-success-subtle text-success rounded-pill px-3">● Mahasiswa Aktif</span>
            </div>
        </div>

        <div class="col-lg-8">
            <?php if ($currentTab == 'dashboard'): ?>
                <div class="ipk-card mb-4 shadow-sm">
                    <p class="small fw-bold opacity-75 mb-1">IPS SEMESTER INI</p>
                    <div class="ipk-num"><?= $ipkValue ?></div>
                    <span class="badge bg-white text-primary rounded-pill px-4 mt-2">Excellent Performance</span>
                </div>

                <h6 class="fw-bold mb-3">MATA KULIAH & CAPAIAN</h6>
                <div class="row g-3">
                    <?php foreach($nilaiData as $n): ?>
                    <div class="col-md-6">
                        <div class="mk-card shadow-sm d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="p-2 bg-primary-subtle text-primary rounded-3"><i class="bi <?= $n['icon'] ?>"></i></div>
                                    <div class="grade-badge"><?= $mhs->konversiHuruf($n['n']) ?></div>
                                </div>
                                <div class="fw-bold small text-dark mb-1"><?= $n['mk'] ?></div>
                                <div class="text-primary fw-bold mb-2" style="font-size: 0.8rem;">Nilai: <?= $n['n'] ?></div>
                            </div>
                            <div class="pt-3 border-top mt-2">
                                <div class="dosen-text text-truncate">
                                    <i class="bi bi-person-badge me-1"></i> <?= $n['dosen'] ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

            <?php else: ?>
                <div class="bg-white p-4 rounded-4 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">Kartu Hasil Studi (KHS)</h5>
                        <button onclick="window.print()" class="btn btn-dark btn-sm rounded-3 px-3 btn-print">
                            <i class="bi bi-printer me-2"></i>Cetak KHS
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light small">
                                <tr>
                                    <th>MATA KULIAH / DOSEN PENGAMPU</th>
                                    <th class="text-center">SKS</th>
                                    <th class="text-center">NILAI</th>
                                    <th class="text-center">GRADE</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($nilaiData as $n): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold small text-dark"><?= $n['mk'] ?></div>
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            <i class="bi bi-person me-1"></i><?= $n['dosen'] ?>
                                        </div>
                                    </td>
                                    <td class="text-center small"><?= $n['sks'] ?></td>
                                    <td class="text-center fw-bold text-primary"><?= $n['n'] ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3">
                                            <?= $mhs->konversiHuruf($n['n']) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 p-3 bg-light rounded-3 d-flex justify-content-between align-items-center">
                        <span class="small fw-bold text-muted">TOTAL SKS DIAMBIL: 12</span>
                        <span class="fw-bold text-primary">IPS: <?= $ipkValue ?></span>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>