<?php 
session_start();
include_once('config/database.php'); 
$halaman_aktif = 'service';
include_once('includes/header.php'); 

// 1. QUERY LAYANAN
$query = "SELECT * FROM layanan ORDER BY id_layanan ASC";
$result = $conn->query($query);

// 2. QUERY PEGAWAI
$query_pegawai = "SELECT id_pegawai, nama_pegawai, spesialis FROM pegawai";
$result_pegawai = $conn->query($query_pegawai);
$list_pegawai = [];
if($result_pegawai) {
    while($p = $result_pegawai->fetch_assoc()) {
        $list_pegawai[] = $p;
    }
}
?>

<style>
    /* --- GLOBAL & CONTAINER --- */
    body { background-color: #f9fbff; font-family: 'Poppins', sans-serif; color: #333; }
    .service-container { max-width: 1100px; margin: 0 auto; padding: 40px 20px; }

    .section-header { text-align: center; margin-bottom: 60px; }
    .section-header h2 { font-size: 2.5rem; font-weight: 800; color: #1a202c; margin-bottom: 10px; }
    .section-header p { color: #718096; font-size: 1.1rem; }

    /* --- SERVICE ITEM (ZIG-ZAG LAYOUT) --- */
    .services-list { display: flex; flex-direction: column; gap: 60px; }

    .service-row {
        display: flex;
        align-items: center;
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        border: 1px solid #f0f0f0;
        transition: 0.3s;
    }
    .service-row:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0, 123, 255, 0.1); }

    /* Zig-Zag Logic */
    .row-normal { flex-direction: row; }
    .row-reverse { flex-direction: row-reverse; }

    /* Image Area */
    .service-img-box {
        flex: 1;
        height: 350px; /* Tinggi tetap agar rapi */
        position: relative;
        overflow: hidden;
    }
    .service-img-box img {
        width: 100%; height: 100%; object-fit: cover; transition: 0.5s;
    }
    .service-row:hover .service-img-box img { transform: scale(1.05); }

    /* Content Area */
    .service-content {
        flex: 1;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .service-title { font-size: 2rem; font-weight: 700; color: #333; margin: 0 0 10px 0; }
    
    .service-price {
        display: inline-block;
        background: #e6f0ff; color: #007bff;
        padding: 6px 15px; border-radius: 50px;
        font-weight: 600; font-size: 1rem;
        margin-bottom: 20px; align-self: flex-start;
    }

    .service-desc {
        color: #666; line-height: 1.7; font-size: 1rem; margin-bottom: 30px;
    }

    /* Action Buttons */
    .btn-group { display: flex; gap: 15px; }

    .btn-detail {
        background: white; border: 2px solid #eef2f6; color: #555;
        padding: 12px 25px; border-radius: 50px; font-weight: 600; cursor: pointer; transition: 0.3s;
    }
    .btn-detail:hover { border-color: #007bff; color: #007bff; }

    .btn-order {
        background: linear-gradient(45deg, #007bff, #0056b3);
        color: white; border: none; padding: 12px 30px; border-radius: 50px;
        font-weight: 600; cursor: pointer; transition: 0.3s; box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
    }
    .btn-order:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0, 123, 255, 0.4); }


    /* --- MODALS (POP UP) STYLE --- */
    .modal-overlay {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.6); z-index: 9999;
        display: none; justify-content: center; align-items: center;
        backdrop-filter: blur(5px);
    }
    .modal-content {
        background: white; width: 90%; max-width: 500px;
        padding: 30px; border-radius: 20px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.25);
        position: relative; animation: slideUp 0.3s ease;
        max-height: 90vh; overflow-y: auto;
    }
    @keyframes slideUp { from { transform: translateY(50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    
    .close-modal { position: absolute; top: 20px; right: 25px; font-size: 28px; cursor: pointer; color: #ccc; transition:0.2s; }
    .close-modal:hover { color: #333; }

    /* Style Khusus Modal Detail */
    .detail-section h4 { 
        margin: 20px 0 10px 0; color: #007bff; font-size: 1.1rem; 
        border-bottom: 2px solid #f0f0f0; padding-bottom: 5px; display: inline-block;
    }
    .clean-list { list-style: none; padding: 0; }
    .clean-list li {
        padding: 8px 0; border-bottom: 1px dashed #eee; color: #555;
        display: flex; align-items: flex-start; gap: 10px;
    }
    .clean-list li:last-child { border-bottom: none; }
    .clean-list li i { color: #28a745; margin-top: 4px; } 

    /* Style untuk Modal Order */
    .form-group-modal { margin-bottom: 15px; }
    .form-group-modal label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; }
    .input-modal { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; box-sizing: border-box; }
    .row-split { display: flex; gap: 15px; }
    .col-half { flex: 1; }
    .estimation-box { background-color: #e7f1ff; color: #0056b3; padding: 12px; border-radius: 10px; margin-bottom: 20px; font-size: 0.9rem; }
    .btn-submit-order { width: 100%; padding: 15px; background: #007BFF; color: white; border: none; border-radius: 50px; font-weight: bold; cursor: pointer; margin-top: 10px; font-size:1rem; transition:0.3s; }
    .btn-submit-order:hover { background: #0056b3; transform: scale(1.02); }

    /* Responsive */
    @media (max-width: 800px) {
        .service-row, .row-reverse { flex-direction: column; }
        .service-img-box { height: 250px; width: 100%; }
        .service-content { padding: 30px 20px; }
    }
</style>

<section class="services-section">
    <div class="service-container">
        
        <div class="section-header">
            <h2>Layanan Kami</h2>
            <p>Solusi kebersihan lengkap yang dapat disesuaikan dengan kebutuhan rumah Anda.</p>
        </div>

        <div class="services-list">
            <?php 
            if ($result && $result->num_rows > 0): 
                $counter = 0; 
                while($row = $result->fetch_assoc()): 
                    $counter++;
                    // Logika Zig-Zag (Kiri-Kanan)
                    $row_class = ($counter % 2 != 0) ? 'row-normal' : 'row-reverse';
                    
                    // Data Variables
                    $id_srv = $row['id_layanan'];
                    $nama_srv = $row['nama_layanan'];
                    $harga_srv = $row['harga'];
                    $unit = strtolower($row['satuan']); 
                    $deskripsi = $row['deskripsi'];
                    $path_gambar = 'assets/images/services/' . $row['gambar'];
                    
                    $cakupan_raw = isset($row['cakupan']) ? $row['cakupan'] : '';
                    $peralatan_raw = isset($row['peralatan']) ? $row['peralatan'] : '';
                    
                    $detail_json = htmlspecialchars(json_encode([
                        'nama' => $nama_srv,
                        'deskripsi' => $deskripsi,
                        'cakupan' => $cakupan_raw,
                        'peralatan' => $peralatan_raw
                    ]), ENT_QUOTES, 'UTF-8');
            ?>

            <div class="service-row <?php echo $row_class; ?>">
                <div class="service-img-box">
                    <?php if(!empty($row['gambar']) && file_exists($path_gambar)): ?>
                        <img src="<?php echo $path_gambar; ?>" alt="<?php echo htmlspecialchars($nama_srv); ?>">
                    <?php else: ?>
                        <img src="https://dummyimage.com/600x400/e0e0e0/555555&text=<?php echo urlencode($nama_srv); ?>" alt="Service Image">
                    <?php endif; ?>
                </div>

                <div class="service-content">
                    <h3 class="service-title"><?php echo htmlspecialchars($nama_srv); ?></h3>
                    <div class="service-price">
                        Rp <?php echo number_format($harga_srv, 0, ',', '.'); ?> / <?php echo htmlspecialchars($unit); ?>
                    </div>

                    <p class="service-desc">
                        <?php echo htmlspecialchars($deskripsi); ?>
                    </p>

                    <div class="btn-group">
                        <button type="button" class="btn-detail" onclick="openDetailModal(<?php echo $detail_json; ?>)">
                            <i class="fas fa-info-circle"></i> Lihat Detail
                        </button>

                        <button type="button" class="btn-order" 
                                onclick="openOrderModal('<?php echo $id_srv; ?>', 
                                                        '<?php echo htmlspecialchars($nama_srv); ?>', 
                                                        '<?php echo $harga_srv; ?>', 
                                                        '<?php echo $unit; ?>')">
                            Pesan Sekarang <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>

            <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 50px; color:#777;">
                    <p>Belum ada layanan yang ditambahkan oleh Admin.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</section>

<div id="detailModal" class="modal-overlay">
    <div class="modal-content">
        <span class="close-modal" onclick="closeDetailModal()">&times;</span>
        
        <h2 id="detailTitle" style="color:#007bff; margin-top:0;">Judul Layanan</h2>
        <p id="detailDesc" style="color:#666; line-height:1.6; font-size:0.95rem;"></p>

        <div id="wrapperCakupan" class="detail-section" style="display:none;">
            <h4><i class="fas fa-list-ul"></i> Cakupan Pengerjaan</h4>
            <ul id="listCakupan" class="clean-list"></ul>
        </div>

        <div id="wrapperPeralatan" class="detail-section" style="display:none;">
            <h4><i class="fas fa-tools"></i> Peralatan Kami</h4>
            <ul id="listPeralatan" class="clean-list"></ul>
        </div>

        <button onclick="closeDetailModal()" style="width:100%; padding:12px; margin-top:25px; border:none; background:#f4f4f4; color:#333; font-weight:bold; border-radius:10px; cursor:pointer;">Tutup</button>
    </div>
</div>

<div id="orderModal" class="modal-overlay">
    <div class="modal-content">
        <span class="close-modal" onclick="closeOrderModal()">&times;</span>
        
        <h3 style="margin-top:0; color:#333;">Form Pemesanan</h3>
        <h2 id="modalName" style="color:#007BFF; margin:5px 0 20px 0;">Nama Layanan</h2>
        <p id="modalPrice" style="display:none;">0</p> 
        
        <form action="cart_action.php" method="POST">
            <input type="hidden" name="service_id" id="inputId">
            <input type="hidden" name="base_price" id="inputPrice">
            <input type="hidden" name="service_name" id="inputNameHidden">
            <input type="hidden" name="unit_type" id="inputUnitHidden">
            <input type="hidden" name="action" value="add"> 
            
            <div class="form-group-modal">
                <label>Pilih Pegawai (Opsional)</label>
                <select name="id_pegawai" class="input-modal">
                    <option value="">-- Pilihkan Petugas Terbaik --</option>
                    <?php foreach($list_pegawai as $pgw): ?>
                        <option value="<?php echo $pgw['id_pegawai']; ?>">
                            <?php echo $pgw['nama_pegawai']; ?> (<?php echo $pgw['spesialis']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group-modal">
                <label id="labelQty">Durasi (Jam)</label>
                <div style="display:flex; align-items:center; gap:10px;">
                    <input type="number" name="durasi" id="inputQty" class="input-modal" value="1" min="1" required onchange="hitungEstimasi()" onkeyup="hitungEstimasi()">
                    <span id="labelUnit" style="font-weight:bold; color:#666; background:#eee; padding:12px; border-radius:8px;">Jam</span>
                </div>
            </div>

            <div id="infoEstimasi" class="estimation-box" style="display:none;">
                <div>
                    <i class="fas fa-clock"></i> Estimasi: <strong><span id="textTotalJam">1</span></strong><br>
                    <small style="color:#666;" id="subTextEstimasi">(Order maksimal jam <span id="textMaxJam">19:00</span>)</small>
                </div>
            </div>

            <div class="row-split">
                <div class="col-half form-group-modal">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" id="inputDate" class="input-modal" required onchange="refreshTimeSlot()">
                </div>
                <div class="col-half form-group-modal">
                    <label>Jam Mulai</label>
                    <select id="inputTime" class="input-modal" required onchange="updateHiddenTime()">
                        <option value="">-- Pilih Jam --</option>
                    </select>
                </div>
            </div>

            <input type="hidden" name="jam_h" id="hiddenJamH" value="00">
            <input type="hidden" name="jam_m" id="hiddenJamM" value="00">

            <div class="form-group-modal">
                <label>Catatan Tambahan</label>
                <textarea name="catatan" class="input-modal" rows="2" placeholder="Contoh: Kunci di bawah pot bunga..."></textarea>
            </div>

            <button type="submit" class="btn-submit-order">
                <i class="fas fa-cart-plus"></i> Masukkan Keranjang
            </button>
        </form>
    </div>
</div>

<script>
    // --- KONFIGURASI LOGIKA ---
    const RUMUS_KONVERSI = { 'm2': 20, 'kg': 5, 'item': 1 };
    const JAM_BUKA = 8;
    const JAM_TUTUP = 20;
    
    // Variabel Global
    let satuanSaatIni = 'jam';
    let namaLayananSaatIni = ''; // Tambahan untuk cek nama layanan

    function getTodayString() {
        const today = new Date();
        return today.toISOString().split('T')[0];
    }
    function getTomorrowString() {
        const today = new Date();
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);
        return tomorrow.toISOString().split('T')[0];
    }

    // --- FUNGSI BUKA DETAIL MODAL ---
    function openDetailModal(data) {
        document.getElementById('detailTitle').innerText = data.nama;
        document.getElementById('detailDesc').innerText = data.deskripsi;

        // Render List Cakupan
        const listCakupan = document.getElementById('listCakupan');
        const wrapperCakupan = document.getElementById('wrapperCakupan');
        listCakupan.innerHTML = '';
        if(data.cakupan && data.cakupan.trim() !== '') {
            const items = data.cakupan.split(/\r?\n/);
            items.forEach(item => {
                if(item.trim()) listCakupan.innerHTML += `<li><i class="fas fa-check-circle"></i> ${item}</li>`;
            });
            wrapperCakupan.style.display = 'block';
        } else { wrapperCakupan.style.display = 'none'; }

        // Render List Peralatan
        const listPeralatan = document.getElementById('listPeralatan');
        const wrapperPeralatan = document.getElementById('wrapperPeralatan');
        listPeralatan.innerHTML = '';
        if(data.peralatan && data.peralatan.trim() !== '') {
            const items = data.peralatan.split(/\r?\n/);
            items.forEach(item => {
                if(item.trim()) listPeralatan.innerHTML += `<li><i class="fas fa-tools"></i> ${item}</li>`;
            });
            wrapperPeralatan.style.display = 'block';
        } else { wrapperPeralatan.style.display = 'none'; }

        document.getElementById('detailModal').style.display = 'flex';
    }

    function closeDetailModal() {
        document.getElementById('detailModal').style.display = 'none';
    }

    // --- FUNGSI BUKA ORDER MODAL ---
    function openOrderModal(id, nama, harga, satuan) {
        document.getElementById('inputId').value = id;
        document.getElementById('inputPrice').value = harga;
        document.getElementById('inputNameHidden').value = nama;
        document.getElementById('inputUnitHidden').value = satuan;
        
        document.getElementById('modalName').innerText = nama;
        
        satuanSaatIni = satuan.toLowerCase();
        namaLayananSaatIni = nama.toLowerCase(); // Simpan nama layanan ke variabel global
        
        const sekarang = new Date();
        const jamSekarang = sekarang.getHours();
        const inputDate = document.getElementById('inputDate');

        // Set default date logic
        if(!inputDate.value) {
            if (jamSekarang >= JAM_TUTUP) {
                inputDate.min = getTomorrowString();
                inputDate.value = getTomorrowString();
            } else {
                inputDate.min = getTodayString();
                inputDate.value = getTodayString();
            }
        } else {
            if (jamSekarang >= JAM_TUTUP) inputDate.min = getTomorrowString();
            else inputDate.min = getTodayString();
        }
        
        // Label Adjustment
        if(satuanSaatIni.includes('jam')) {
            document.getElementById('labelQty').innerText = "Durasi Pengerjaan";
            document.getElementById('labelUnit').innerText = "Jam";
        } else {
            document.getElementById('labelQty').innerText = "Jumlah Pesanan";
            document.getElementById('labelUnit').innerText = satuan;
        }

        hitungEstimasi(); 
        document.getElementById('orderModal').style.display = 'flex';
    }

    function refreshTimeSlot() { hitungEstimasi(); }

    function hitungEstimasi() {
        let qty = parseInt(document.getElementById('inputQty').value) || 1;
        let durasiJam = 0;
        let isLaundry = false;

        // Cek Apakah Layanan adalah Cuci Gosok / Laundry
        if (namaLayananSaatIni.includes('cuci') || namaLayananSaatIni.includes('gosok')) {
            isLaundry = true;
        }

        // --- 1. HITUNG DURASI SECARA MATEMATIS ---
        if (satuanSaatIni.includes('jam')) durasiJam = qty;
        else if (satuanSaatIni.includes('m2')) durasiJam = Math.ceil(qty / RUMUS_KONVERSI['m2']);
        else if (satuanSaatIni.includes('kg')) durasiJam = Math.ceil(qty / RUMUS_KONVERSI['kg']);
        else if (satuanSaatIni.includes('item')) durasiJam = Math.ceil(qty / RUMUS_KONVERSI['item']);
        else durasiJam = 1; 

        document.getElementById('infoEstimasi').style.display = 'flex';

        // --- 2. TAMPILAN ESTIMASI & LOGIKA SLOT WAKTU ---
        let batasJamTerakhir;
        
        if (isLaundry) {
            // KHUSUS LAUNDRY: Tampilan "24 Jam", tapi slot waktu dianggap 1 jam (drop-off)
            document.getElementById('textTotalJam').innerText = "24 Jam (Diantar Besok)";
            document.getElementById('subTextEstimasi').innerHTML = "(Bebas pilih jam antar hari ini)";
            
            // Logika slot: Hanya butuh 1 jam untuk pick-up, jadi bisa order sampai jam tutup - 1
            batasJamTerakhir = JAM_TUTUP - 1; 
        } else {
            // LAYANAN BIASA (General Cleaning, dll)
            document.getElementById('textTotalJam').innerText = durasiJam + " Jam";
            document.getElementById('subTextEstimasi').innerHTML = `(Order maksimal jam <span id="textMaxJam"></span>)`;
            
            // Logika slot: Harus selesai sebelum toko tutup
            batasJamTerakhir = JAM_TUTUP - durasiJam;
            document.getElementById('textMaxJam').innerText = batasJamTerakhir + ":00";
        }

        // --- 3. GENERATE SLOT JAM ---
        let selectTime = document.getElementById('inputTime');
        selectTime.innerHTML = '<option value="">-- Pilih Jam --</option>';

        const tanggalDipilih = document.getElementById('inputDate').value;
        const hariIniStr = getTodayString();
        const sekarang = new Date();
        const jamSekarang = sekarang.getHours();
        let startJam = JAM_BUKA;

        if (tanggalDipilih === hariIniStr) {
            if (jamSekarang >= JAM_BUKA) {
                startJam = jamSekarang + 1; 
            }
        }

        // Jika durasi terlalu lama melebihi jam tutup (Khusus Non-Laundry)
        if (startJam > batasJamTerakhir) {
            let option = document.createElement('option');
            option.text = (tanggalDipilih === hariIniStr) ? "Waktu habis hari ini!" : "Durasi terlalu panjang untuk 1 hari!";
            option.disabled = true;
            selectTime.add(option);
        } else {
            for (let jam = startJam; jam <= batasJamTerakhir; jam++) {
                let jamStr = jam.toString().padStart(2, '0') + ":00";
                let option = document.createElement('option');
                option.value = jamStr;
                option.text = jamStr;
                selectTime.add(option);
            }
        }
        updateHiddenTime(); 
    }

    function updateHiddenTime() {
        let timeVal = document.getElementById('inputTime').value;
        if (timeVal && timeVal.includes(':')) {
            let parts = timeVal.split(':');
            document.getElementById('hiddenJamH').value = parts[0];
            document.getElementById('hiddenJamM').value = parts[1];
        } else {
            document.getElementById('hiddenJamH').value = "00";
            document.getElementById('hiddenJamM').value = "00";
        }
    }

    function closeOrderModal() {
        document.getElementById('orderModal').style.display = 'none';
    }

    window.onclick = function(event) {
        var modalOrder = document.getElementById('orderModal');
        var modalDetail = document.getElementById('detailModal');
        if (event.target == modalOrder) { modalOrder.style.display = "none"; }
        if (event.target == modalDetail) { modalDetail.style.display = "none"; }
    }
</script>

<?php include_once('includes/footer.php'); ?>