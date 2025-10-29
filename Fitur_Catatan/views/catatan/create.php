<?php
/**
 * ZENERGY - Halaman Form Buat Catatan
 */
?>

<div class="page-header">
    <div style="display: flex; align-items: center;">
        <button class="btn-back" onclick="window.location.href='index.php'">
            <i class="bi bi-arrow-left"></i>
        </button>
        <h1 class="page-title">Membuat Catatan</h1>
    </div>
    <button class="btn-simpan" onclick="validateAndSubmit()">Simpan</button>
</div>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= $_SESSION['error'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<form id="form-catatan" method="POST" action="index.php?page=store">
    <div class="form-container">
        <div class="form-row">
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" class="form-control" name="tanggal" id="input-tanggal" required>
            </div>
            <div class="form-group">
                <label>Harga per kWh</label>
                <input type="number" step="0.01" class="form-control" name="harga_per_kwh" 
                       id="input-harga" placeholder="1444.70" required>
            </div>
            <div class="form-group">
                <label>Daya listrik rumah</label>
                <input type="number" class="form-control" name="daya_rumah" 
                       id="input-daya" placeholder="1300 VA" required>
            </div>
        </div>

        <div id="alat-container">
            <!-- Alat boxes akan ditambahkan di sini via JavaScript -->
        </div>

        <button type="button" class="btn-add-alat" onclick="tambahAlatBox()">
            <i class="bi bi-plus"></i>
        </button>
    </div>
</form>

<style>
.alat-box {
    background: var(--orange);
    border-radius: 0.5rem;
    padding: 1.5rem;
    margin-bottom: 1rem;
    color: white;
    position: relative;
}

.btn-remove-alat {
    position: absolute;
    top: 0.5rem;
    right: 0.5rem;
    background: rgba(255, 255, 255, 0.3);
    border: none;
    color: white;
    width: 30px;
    height: 30px;
    border-radius: 0.375rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    transition: background 0.2s;
}

.btn-remove-alat:hover {
    background: rgba(255, 255, 255, 0.5);
}

.alat-box-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-top: 0.5rem;
}

.alat-box label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
}

.alat-box input {
    width: 100%;
    padding: 0.5rem;
    border: none;
    border-radius: 0.375rem;
}

@media (max-width: 768px) {
    .alat-box-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// Set default date to today
document.getElementById('input-tanggal').value = new Date().toISOString().split('T')[0];

let alatCounter = 0;

// Tambah box alat baru
function tambahAlatBox() {
    alatCounter++;
    const container = document.getElementById('alat-container');
    const box = document.createElement('div');
    box.className = 'alat-box';
    box.id = `alat-box-${alatCounter}`;
    
    // Tombol remove hanya ditampilkan jika sudah ada minimal 1 box
    const showRemove = document.querySelectorAll('.alat-box').length > 0;
    
    box.innerHTML = `
        ${showRemove ? `<button type="button" class="btn-remove-alat" onclick="hapusAlatBox('alat-box-${alatCounter}')">
            <i class="bi bi-x"></i>
        </button>` : ''}
        <div class="alat-box-grid">
            <div>
                <label>Nama Alat</label>
                <input type="text" name="alat[${alatCounter}][nama]" class="alat-nama" required>
            </div>
            <div>
                <label>Jumlah</label>
                <input type="number" name="alat[${alatCounter}][jumlah]" class="alat-jumlah" value="1" min="1" required>
            </div>
            <div>
                <label>Durasi</label>
                <input type="text" name="alat[${alatCounter}][durasi]" class="alat-durasi" 
                       placeholder="10 jam 20 menit" required>
            </div>
            <div>
                <label>Daya alat</label>
                <input type="number" name="alat[${alatCounter}][daya]" class="alat-daya" 
                       placeholder="watt" min="1" required>
            </div>
        </div>
    `;
    
    container.appendChild(box);
    
    // Tambahkan tombol remove ke box sebelumnya jika baru pertama kali
    if (document.querySelectorAll('.alat-box').length === 1) {
        updateRemoveButtons();
    }
}

// Hapus box alat
function hapusAlatBox(boxId) {
    const box = document.getElementById(boxId);
    if (box) {
        box.remove();
        
        // Jika tinggal 1 box, hilangkan tombol remove
        const boxes = document.querySelectorAll('.alat-box');
        if (boxes.length === 1) {
            const removeBtn = boxes[0].querySelector('.btn-remove-alat');
            if (removeBtn) {
                removeBtn.remove();
            }
        }
    }
}

// Update tombol remove di semua box
function updateRemoveButtons() {
    const boxes = document.querySelectorAll('.alat-box');
    boxes.forEach(box => {
        if (!box.querySelector('.btn-remove-alat') && boxes.length > 1) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn-remove-alat';
            btn.onclick = () => hapusAlatBox(box.id);
            btn.innerHTML = '<i class="bi bi-x"></i>';
            box.insertBefore(btn, box.firstChild);
        }
    });
}

// Validasi form sebelum submit
function validateAndSubmit() {
    const tanggal = document.getElementById('input-tanggal').value;
    const harga = document.getElementById('input-harga').value;
    const daya = document.getElementById('input-daya').value;
    
    if (!tanggal || !harga || !daya) {
        alert('Harap isi semua field wajib!');
        return false;
    }
    
    const boxes = document.querySelectorAll('.alat-box');
    if (boxes.length === 0) {
        alert('Harap tambahkan minimal 1 alat!');
        return false;
    }
    
    // Validasi setiap box alat
    let valid = true;
    boxes.forEach(box => {
        const nama = box.querySelector('.alat-nama').value;
        const jumlah = box.querySelector('.alat-jumlah').value;
        const durasi = box.querySelector('.alat-durasi').value;
        const dayaAlat = box.querySelector('.alat-daya').value;
        
        if (!nama || !jumlah || !durasi || !dayaAlat) {
            valid = false;
        }
    });
    
    if (!valid) {
        alert('Harap isi semua field pada setiap alat!');
        return false;
    }
    
    // Submit form
    document.getElementById('form-catatan').submit();
}

// Tambahkan 1 box alat saat halaman dimuat
tambahAlatBox();
</script>