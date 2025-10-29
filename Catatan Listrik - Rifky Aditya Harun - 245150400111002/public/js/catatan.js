/**
 * ZENERGY - Main JavaScript
 * JavaScript untuk interaksi dan validasi
 */

// Format number dengan pemisah ribuan
function formatNumber(num) {
    return new Intl.NumberFormat('id-ID').format(Math.round(num));
}

// Parse durasi dari string
function parseDurasi(durasiStr) {
    let jam = 0;
    let menit = 0;
    
    const jamMatch = durasiStr.match(/(\d+)\s*jam/i);
    const menitMatch = durasiStr.match(/(\d+)\s*menit/i);
    
    if (jamMatch) {
        jam = parseInt(jamMatch[1]);
    }
    if (menitMatch) {
        menit = parseInt(menitMatch[1]);
    }
    
    // Jika tidak ada keyword jam/menit, anggap sebagai jam
    if (!jamMatch && !menitMatch && !isNaN(parseInt(durasiStr))) {
        jam = parseInt(durasiStr);
    }
    
    return { jam, menit };
}

// Hitung biaya alat
function hitungBiaya(daya, jumlah, jam, menit, hargaKwh) {
    const totalJam = jam + (menit / 60);
    const kwh = (daya * jumlah * totalJam) / 1000;
    return kwh * hargaKwh;
}

// Kalkulasi biaya real-time (opsional)
function calculateRealTimeBiaya() {
    const hargaKwh = parseFloat(document.getElementById('input-harga')?.value || 0);
    
    if (hargaKwh <= 0) return;
    
    document.querySelectorAll('.alat-box').forEach(box => {
        const daya = parseInt(box.querySelector('.alat-daya')?.value || 0);
        const jumlah = parseInt(box.querySelector('.alat-jumlah')?.value || 1);
        const durasiStr = box.querySelector('.alat-durasi')?.value || '0';
        
        if (daya > 0) {
            const { jam, menit } = parseDurasi(durasiStr);
            const biaya = hitungBiaya(daya, jumlah, jam, menit, hargaKwh);
            
            // Tampilkan biaya (opsional - bisa ditambahkan elemen untuk menampilkan)
            console.log('Biaya:', formatNumber(biaya));
        }
    });
}

// Auto-dismiss alert setelah 5 detik
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});

// Validasi angka saja pada input number
document.addEventListener('DOMContentLoaded', function() {
    const numberInputs = document.querySelectorAll('input[type="number"]');
    numberInputs.forEach(input => {
        input.addEventListener('keypress', function(e) {
            if (e.key === '-' || e.key === 'e' || e.key === 'E') {
                e.preventDefault();
            }
        });
    });
});

// Format input harga otomatis dengan pemisah ribuan (opsional)
function formatHargaInput(input) {
    let value = input.value.replace(/\D/g, '');
    if (value) {
        input.value = formatNumber(value);
    }
}