<?php
/**
 * ZENERGY - Catatan Controller
 * Controller untuk mengelola logika bisnis catatan listrik
 */

require_once __DIR__ . '/../models/CatatanModel.php';
require_once __DIR__ . '/../models/AlatModel.php';

class CatatanController {
    private $catatanModel;
    private $alatModel;

    public function __construct() {
        $this->catatanModel = new CatatanModel();
        $this->alatModel = new AlatModel();
    }

    /**
     * Menampilkan halaman daftar catatan
     */
    public function index() {
        // Default ke bulan dan tahun sekarang
        $month = isset($_GET['month']) ? (int)$_GET['month'] : date('n');
        $year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

        // Ambil data catatan
        $catatan = $this->catatanModel->getByMonth($month, $year);
        
        // Ambil data alat untuk setiap catatan
        foreach ($catatan as &$c) {
            $c['alat'] = $this->alatModel->getByCatatanId($c['id']);
        }

        // Hitung total biaya bulan ini
        $totalBiaya = $this->catatanModel->getTotalBiayaByMonth($month, $year);

        // Load view
        require_once __DIR__ . '/../views/catatan/index.php';
    }

    /**
     * Menampilkan halaman form buat catatan
     */
    public function create() {
        require_once __DIR__ . '/../views/catatan/create.php';
    }

    /**
     * Menyimpan catatan baru ke database
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        // Validasi input
        $tanggal = $_POST['tanggal'] ?? '';
        $hargaKwh = $_POST['harga_per_kwh'] ?? 0;
        $dayaRumah = $_POST['daya_rumah'] ?? 0;
        $alat = $_POST['alat'] ?? [];

        if (empty($tanggal) || empty($hargaKwh) || empty($dayaRumah) || empty($alat)) {
            $_SESSION['error'] = 'Harap isi semua field wajib!';
            header('Location: index.php?page=create');
            exit;
        }

        // Validasi minimal 1 alat
        if (count($alat) < 1) {
            $_SESSION['error'] = 'Harap tambahkan minimal 1 alat!';
            header('Location: index.php?page=create');
            exit;
        }

        // Hitung total biaya
        $totalBiaya = 0;
        $alatData = [];

        foreach ($alat as $a) {
            if (empty($a['nama']) || empty($a['daya']) || empty($a['jumlah'])) {
                $_SESSION['error'] = 'Harap isi semua field pada setiap alat!';
                header('Location: index.php?page=create');
                exit;
            }

            // Parse durasi
            $jam = 0;
            $menit = 0;
            if (preg_match('/(\d+)\s*jam/i', $a['durasi'], $matches)) {
                $jam = (int)$matches[1];
            }
            if (preg_match('/(\d+)\s*menit/i', $a['durasi'], $matches)) {
                $menit = (int)$matches[1];
            }
            if ($jam == 0 && $menit == 0 && is_numeric($a['durasi'])) {
                $jam = (int)$a['durasi'];
            }

            // Hitung biaya alat
            $biaya = AlatModel::hitungBiaya(
                $a['daya'],
                $a['jumlah'],
                $jam,
                $menit,
                $hargaKwh
            );

            $totalBiaya += $biaya;

            $alatData[] = [
                'nama_alat' => $a['nama'],
                'daya_watt' => $a['daya'],
                'jumlah' => $a['jumlah'],
                'durasi_jam' => $jam,
                'durasi_menit' => $menit,
                'biaya' => $biaya
            ];
        }

        // Simpan catatan
        $catatanId = $this->catatanModel->create([
            'tanggal' => $tanggal,
            'harga_per_kwh' => $hargaKwh,
            'daya_rumah' => $dayaRumah,
            'total_biaya_harian' => $totalBiaya
        ]);

        if ($catatanId) {
            // Simpan semua alat
            foreach ($alatData as $a) {
                $a['catatan_id'] = $catatanId;
                $this->alatModel->create($a);
            }

            $_SESSION['success'] = 'Catatan berhasil disimpan!';
            header('Location: index.php');
            exit;
        } else {
            $_SESSION['error'] = 'Gagal menyimpan catatan!';
            header('Location: index.php?page=create');
            exit;
        }
    }

    /**
     * Menghapus catatan
     */
    public function delete($id) {
        if ($this->catatanModel->delete($id)) {
            $_SESSION['success'] = 'Catatan berhasil dihapus!';
        } else {
            $_SESSION['error'] = 'Gagal menghapus catatan!';
        }
        header('Location: index.php');
        exit;
    }

    /**
     * Format angka dengan pemisah ribuan
     */
    public static function formatNumber($number) {
        return number_format($number, 0, ',', '.');
    }

    /**
     * Format tanggal Indonesia
     */
    public static function formatDate($date) {
        $months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        
        $timestamp = strtotime($date);
        $day = date('j', $timestamp);
        $month = $months[(int)date('n', $timestamp)];
        $year = date('Y', $timestamp);
        $dayName = $days[(int)date('w', $timestamp)];
        
        return [
            'num' => $day,
            'month' => $month,
            'year' => $year,
            'day' => $dayName
        ];
    }
}
?>