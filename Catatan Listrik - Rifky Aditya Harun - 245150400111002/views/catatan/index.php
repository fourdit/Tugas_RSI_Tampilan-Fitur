<?php
/**
 * ZENERGY - Halaman Daftar Catatan Listrik
 */
$months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$currentMonthName = $months[$month] . ' ' . $year;
?>

<div class="page-header">
    <h1 class="page-title">Catatan Listrik</h1>
    <button class="btn-create" onclick="window.location.href='index.php?page=create'">Buat catatan</button>
</div>

<div class="filter-section">
    <div class="month-nav">
        <button onclick="changeMonth(-1)"><i class="bi bi-chevron-left"></i></button>
        <span id="current-month"><?= $currentMonthName ?></span>
        <button onclick="changeMonth(1)"><i class="bi bi-chevron-right"></i></button>
    </div>
</div>

<div class="tabs">
    <div class="tab active">Harian</div>
    <div class="tab">Mingguan</div>
    <div class="tab">Bulanan</div>
    <div class="tab">Tahunan</div>
</div>

<div class="total-biaya">
    <div class="total-biaya-label">Biaya Listrik</div>
    <div class="total-biaya-value"><?= CatatanController::formatNumber($totalBiaya) ?></div>
</div>

<div id="catatan-list">
    <?php if (empty($catatan)): ?>
        <div style="text-align: center; padding: 3rem; color: #999;">
            <i class="bi bi-inbox" style="font-size: 3rem;"></i>
            <p style="margin-top: 1rem;">Belum ada catatan untuk bulan ini</p>
        </div>
    <?php else: ?>
        <?php foreach ($catatan as $c): ?>
            <?php 
                $date = CatatanController::formatDate($c['tanggal']);
                $biayaHarian = $c['total_biaya_harian'];
            ?>
            <div class="catatan-card">
                <div class="catatan-header">
                    <div class="catatan-date">
                        <div class="date-box">
                            <div class="date-num"><?= $date['num'] ?></div>
                            <div class="date-day"><?= $date['month'] ?> <?= $date['year'] ?><br><?= $date['day'] ?></div>
                        </div>
                    </div>
                    <div class="catatan-info">
                        <span>Biaya per kWh: <?= CatatanController::formatNumber($c['harga_per_kwh']) ?></span>
                        <span>Daya rumah: <?= $c['daya_rumah'] ?> VA</span>
                        <span class="daily-total"><?= CatatanController::formatNumber($biayaHarian) ?></span>
                    </div>
                </div>
                <table class="alat-table">
                    <?php foreach ($c['alat'] as $alat): ?>
                        <tr>
                            <td>
                                <div class="alat-name"><?= htmlspecialchars($alat['nama_alat']) ?></div>
                                <div class="alat-specs"><?= $alat['daya_watt'] ?> watt</div>
                            </td>
                            <td class="alat-specs">
                                <?= $alat['durasi_jam'] ?> jam <?= $alat['durasi_menit'] ?> menit
                            </td>
                            <td class="alat-biaya"><?= CatatanController::formatNumber($alat['biaya']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
    let currentMonth = <?= $month ?>;
    let currentYear = <?= $year ?>;

    function changeMonth(delta) {
        currentMonth += delta;
        
        if (currentMonth > 12) {
            currentMonth = 1;
            currentYear++;
        } else if (currentMonth < 1) {
            currentMonth = 12;
            currentYear--;
        }
        
        window.location.href = `index.php?month=${currentMonth}&year=${currentYear}`;
    }
</script>