<?php
/**
 * ZENERGY - Ajax Controller
 * Controller untuk menangani request AJAX
 */

require_once __DIR__ . '/../models/CatatanModel.php';
require_once __DIR__ . '/../models/AlatModel.php';

header('Content-Type: application/json');

class AjaxController {
    private $catatanModel;
    private $alatModel;

    public function __construct() {
        $this->catatanModel = new CatatanModel();
        $this->alatModel = new AlatModel();
    }

    /**
     * Mendapatkan catatan berdasarkan filter
     */
    public function getCatatanByFilter() {
        $type = $_GET['type'] ?? 'harian';
        $month = $_GET['month'] ?? date('n');
        $year = $_GET['year'] ?? date('Y');

        $catatan = $this->catatanModel->getByMonth($month, $year);
        
        // Ambil data alat untuk setiap catatan
        foreach ($catatan as &$c) {
            $c['alat'] = $this->alatModel->getByCatatanId($c['id']);
        }

        // Hitung total biaya
        $totalBiaya = $this->catatanModel->getTotalBiayaByMonth($month, $year);

        echo json_encode([
            'success' => true,
            'data' => $catatan,
            'total' => $totalBiaya
        ]);
    }
}

// Handle request
$action = $_GET['action'] ?? '';
$controller = new AjaxController();

switch ($action) {
    case 'get_catatan':
        $controller->getCatatanByFilter();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>