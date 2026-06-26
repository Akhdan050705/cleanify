<?php 
session_start();
include_once('config/database.php');
$halaman_aktif = 'order';
include_once('includes/header.php'); 

// 1. Hitung Total Harga Layanan (Subtotal)
$subtotal = 0;
if(isset($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $c) { $subtotal += $c['total_price']; }
}

// 2. LOGIKA BIAYA BARU
$ongkir_flat = 20000;
$biaya_aplikasi = $subtotal * 0.10; // 10%
$biaya_admin = $subtotal * 0.05;    // 5%

// 3. Hitung Grand Total
$grand_total = $subtotal + $ongkir_flat + $biaya_aplikasi + $biaya_admin;

// 4. AMBIL DATA USER
$saved_addresses = [];
$user_nama = "";
$user_hp = ""; 

if(isset($_SESSION['user_logged_in'])) {
    $uid = $_SESSION['user_id'];
    $q_user = $conn->query("SELECT nama_lengkap, nomor_hp FROM users WHERE id_user = '$uid'");
    if($q_user && $q_user->num_rows > 0) {
        $d_user = $q_user->fetch_assoc();
        $user_nama = $d_user['nama_lengkap'];
        $user_hp   = $d_user['nomor_hp']; 
    }
    $q_addr = $conn->query("SELECT * FROM user_addresses WHERE id_user = '$uid'");
    while($r = $q_addr->fetch_assoc()) { $saved_addresses[] = $r; }
}

// 5. AMBIL DATA PEGAWAI (UNTUK OPSI EDIT)
$list_pegawai = [];
$q_pegawai = $conn->query("SELECT id_pegawai, nama_pegawai, rating FROM pegawai"); 
if($q_pegawai) {
    while($p = $q_pegawai->fetch_assoc()) { $list_pegawai[] = $p; }
}
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Modern Styling */
    body { background-color: #f4f7f6; font-family: 'Poppins', sans-serif; color: #333; }
    .order-page { padding: 40px 0; min-height: 85vh; }
    
    /* UPDATE: Mengganti nama class agar tidak menimpa header global */
    .order-container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
    
    .page-title { font-size: 1.8rem; font-weight: 700; color: #1a1a1a; margin-bottom: 25px; }
    .order-layout { display: grid; grid-template-columns: 1.8fr 1fr; gap: 30px; }
    
    /* Card Styles */
    .card-box { background: white; border-radius: 16px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid #edf2f7; margin-bottom: 25px; }
    .card-header { border-bottom: 2px solid #f4f4f4; padding-bottom: 15px; margin-bottom: 20px; font-size: 1.1rem; font-weight: 700; color: #333; }

    /* Cart Items */
    .cart-item { display: flex; justify-content: space-between; align-items: flex-start; background: #fff; border: 1px solid #eee; border-radius: 12px; padding: 20px; margin-bottom: 15px; transition: 0.3s; }
    .cart-item:hover { border-color: #007bff; box-shadow: 0 5px 15px rgba(0, 123, 255, 0.05); }
    .item-info h4 { margin: 0 0 5px 0; color: #007bff; font-size: 1.1rem; }
    .item-meta { font-size: 0.85rem; color: #666; display: flex; gap: 10px; align-items: center; }
    
    .item-price-actions { text-align: right; }
    .price-tag { font-weight: 800; font-size: 1.1rem; color: #333; margin-bottom: 8px; }
    .action-links button { font-size: 0.85rem; font-weight: 600; margin-left: 15px; cursor: pointer; background: none; border: none; padding: 0; }
    .link-edit { color: #28a745; } 
    .link-delete { color: #dc3545; }

    .btn-add-more { display: block; width: 100%; text-align: center; padding: 15px; border: 2px dashed #007bff; color: #007bff; border-radius: 12px; text-decoration: none; font-weight: 600; transition: 0.3s; background: #f8fbff; }
    .btn-add-more:hover { background: #e6f0ff; }

    /* Form Styles */
    .input-group-row { display: flex; gap: 20px; margin-bottom: 20px; }
    .input-wrapper { width: 100%; }
    .form-control-line { width: 100%; padding: 12px 0; border: none; border-bottom: 2px solid #eee; background: transparent; font-size: 1rem; color: #333; outline: none; }
    .form-control-select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #fff; outline: none; }

    /* Summary */
    .sticky-summary { position: sticky; top: 20px; }
    .summary-row { display: flex; justify-content: space-between; margin-bottom: 12px; color: #666; }
    .summary-total { display: flex; justify-content: space-between; margin-top: 20px; padding-top: 20px; border-top: 2px dashed #ddd; font-size: 1.3rem; font-weight: 800; color: #007bff; }
    
    .btn-checkout-final { display: block; width: 100%; background: linear-gradient(45deg, #007bff, #0056b3); color: white; border: none; padding: 15px; border-radius: 50px; font-size: 1.1rem; font-weight: 700; cursor: pointer; margin-top: 25px; transition: 0.3s; text-align: center; text-decoration: none; box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3); }

    /* Modal Styles (Edit Pop Up) */
    .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; display: none; justify-content: center; align-items: center; backdrop-filter: blur(4px); }
    .modal-content { background: white; width: 90%; max-width: 500px; padding: 30px; border-radius: 15px; box-shadow: 0 15px 40px rgba(0,0,0,0.2); position: relative; animation: slideUp 0.3s ease; }
    @keyframes slideUp { from { transform: translateY(50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    .close-modal { position: absolute; top: 15px; right: 20px; font-size: 24px; cursor: pointer; color: #aaa; }
    
    .form-group-modal { margin-bottom: 15px; }
    .form-group-modal label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; font-size: 0.9rem; }
    .input-modal { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 1rem; }
    .btn-save-modal { width: 100%; padding: 12px; background: #000; color: white; border: none; border-radius: 50px; font-weight: bold; cursor: pointer; margin-top: 15px; transition: 0.3s; }
    .btn-save-modal:hover { background: #333; }
    .btn-cancel-modal { width: 100%; padding: 12px; background: white; color: #333; border: 1px solid #333; border-radius: 50px; font-weight: bold; cursor: pointer; margin-top: 10px; transition: 0.3s; }
    
    .row-split { display: flex; gap: 15px; }
    .col-half { flex: 1; }

    @media (max-width: 900px) { .order-layout { grid-template-columns: 1fr; } .cart-item { flex-direction: column; gap: 15px; } }
</style>

<main class="order-page">
    <div class="order-container">
        
        <h2 class="page-title">Keranjang & Checkout</h2>

        <form action="order_process.php" method="POST" id="orderForm">
            <div class="order-layout">
                
                <div class="left-column">
                    <div class="card-box">
                        <div class="card-header">Layanan Dipilih</div>
                        
                        <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                            <?php foreach($_SESSION['cart'] as $k => $item): ?>
                                <div class="cart-item">
                                    <div class="item-info">
                                        <h4><?php echo htmlspecialchars($item['nama']); ?></h4>
                                        <div class="item-meta">
                                            <span><i class="far fa-user"></i> <?php echo htmlspecialchars($item['nama_pegawai']); ?></span> |
                                            <span><i class="fas fa-cube"></i> <?php echo $item['durasi']; ?> <?php echo ($item['unit_type'] == 'kg') ? 'Kg' : (($item['unit_type'] == 'item') ? 'Item' : (($item['unit_type'] == 'm2') ? 'm²' : 'Jam')); ?></span> |
                                            <span><i class="far fa-calendar-alt"></i> <?php echo date('d M Y, H:i', strtotime($item['tanggal'] . ' ' . $item['jam'])); ?></span>
                                        </div>
                                    </div>
                                    <div class="item-price-actions">
                                        <div class="price-tag">Rp <?php echo number_format($item['total_price']); ?></div>
                                        <div class="action-links">
                                            <?php $item_json = htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8'); ?>
                                            
                                            <button type="button" class="link-edit"
                                                    onclick="openEditModal('<?php echo $item['id']; ?>', '<?php echo $item['nama']; ?>', '<?php echo $item['base_price']; ?>', '<?php echo $item['unit_type']; ?>', 'update', '<?php echo $k; ?>', <?php echo $item_json; ?>)">
                                                Edit
                                            </button>
                                            
                                            <button type="button" class="link-delete" onclick="confirmDelete(<?php echo $k; ?>)">
                                                Hapus
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div style="text-align:center; padding:30px; color:#999;">Keranjang kosong.</div>
                        <?php endif; ?>

                        <a href="services.php" class="btn-add-more">
                            + Tambah Layanan Lain
                        </a>
                    </div>

                    <div class="card-box">
                        <div class="card-header">Informasi Pengiriman</div>
                        <div class="input-group-row">
                            <div class="input-wrapper"><label>Nama</label><input type="text" name="nama_lengkap" class="form-control-line" value="<?php echo htmlspecialchars($user_nama); ?>" required></div>
                            <div class="input-wrapper"><label>Nomor HP</label><input type="text" name="nomor_hp" class="form-control-line" value="<?php echo htmlspecialchars($user_hp); ?>" required></div>
                        </div>
                        
                        <?php if(isset($_SESSION['user_logged_in']) && count($saved_addresses) > 0): ?>
                            <label style="margin-top:15px; display:block; font-weight:bold; font-size:0.9rem;">Alamat Pengerjaan</label>
                            <select id="savedAddressSelect" class="form-control-select" onchange="fillAddress()" style="margin-bottom:15px;">
                                <option value="">-- Pilih Alamat Tersimpan --</option>
                                <?php foreach($saved_addresses as $addr): ?>
                                    <option value="<?php echo htmlspecialchars($addr['alamat_lengkap']); ?>" data-type="<?php echo $addr['tipe_bangunan']; ?>"><?php echo $addr['label_alamat']; ?></option>
                                <?php endforeach; ?>
                                <option value="new">+ Input Alamat Baru</option>
                            </select>
                        <?php endif; ?>

                        <input type="text" name="alamat" id="inputAlamat" class="form-control-line" placeholder="Ketik Alamat Lengkap..." required style="margin-top:10px;">
                        
                        <div class="input-group-row" style="margin-top:20px;">
                            <div class="input-wrapper">
                                <select name="tipe_bangunan" id="inputTipe" class="form-control-line">
                                    <option value="Rumah">Rumah</option><option value="Apartemen">Apartemen</option><option value="Kantor">Kantor</option><option value="Kost">Kost</option>
                                </select>
                            </div>
                            <div class="input-wrapper"><input type="text" name="catatan" class="form-control-line" placeholder="Catatan (Opsional)"></div>
                        </div>

                        <?php if(isset($_SESSION['user_logged_in'])): ?>
                            <div style="margin-top:15px; font-size:0.9rem;">
                                <input type="checkbox" name="simpan_alamat" id="saveAddr"> <label for="saveAddr">Simpan alamat ini</label>
                                <input type="text" name="label_alamat" id="labelAddr" placeholder="Label (cth: Rumah)" class="form-control-line" style="display:none; margin-top:10px;">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="right-column">
                    <div class="card-box sticky-summary">
                        <div class="card-header">Rincian Biaya</div>
                        <div class="summary-row"><span>Subtotal Layanan</span><span>Rp <?php echo number_format($subtotal); ?></span></div>
                        <div class="summary-row"><span>Ongkir (Flat)</span><span>Rp <?php echo number_format($ongkir_flat); ?></span></div>
                        <div class="summary-row"><span>Biaya Aplikasi (10%)</span><span>Rp <?php echo number_format($biaya_aplikasi); ?></span></div>
                        <div class="summary-row"><span>Biaya Admin (5%)</span><span>Rp <?php echo number_format($biaya_admin); ?></span></div>
                        <div class="summary-total"><span>Total Bayar</span><span>Rp <?php echo number_format($grand_total); ?></span></div>
                        
                        <input type="hidden" name="biaya_ongkir" value="<?php echo $ongkir_flat; ?>">
                        <input type="hidden" name="biaya_aplikasi" value="<?php echo $biaya_aplikasi; ?>">
                        <input type="hidden" name="biaya_admin" value="<?php echo $biaya_admin; ?>">
                        <input type="hidden" name="total_bayar" value="<?php echo $grand_total; ?>">

                        <?php if(isset($_SESSION['user_logged_in'])): ?>
                            <button type="submit" class="btn-checkout-final">Bayar Sekarang</button>
                        <?php else: ?>
                            <a href="login.php?redirect=order" class="btn-checkout-final">Login untuk Memesan</a>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </form>
    </div>
</main>

<div id="editModal" class="modal-overlay">
    <div class="modal-content">
        <span class="close-modal" onclick="closeEditModal()">&times;</span>
        <h3 style="margin-top:0;">Edit Pesanan</h3>
        <h4 id="editName" style="color:#007BFF; margin:5px 0 20px 0;"></h4>
        
        <form action="cart_action.php" method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="index" id="editIndex">
            <input type="hidden" name="base_price" id="editBasePrice">
            
            <div class="form-group-modal">
                <label>Pilih Teknisi</label>
                <select name="id_pegawai" id="editPegawai" class="input-modal">
                    <option value="">-- Pilihkan Petugas Terbaik --</option>
                    <?php foreach($list_pegawai as $pgw): ?>
                        <option value="<?php echo $pgw['id_pegawai']; ?>">
                            <?php echo $pgw['nama_pegawai']; ?> 
                            <?php echo isset($pgw['rating']) ? "(Rating: " . $pgw['rating'] . ")" : ""; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group-modal">
                <label id="labelQty">Durasi</label>
                <div style="display:flex; align-items:center; gap:10px;">
                    <input type="number" name="durasi" id="editQty" class="input-modal" min="1" required onchange="generateJam()" onkeyup="generateJam()">
                    <span style="font-weight:bold;">Jam</span>
                </div>
                <small style="color:#666;">Min 1 jam.</small>
            </div>

            <div class="form-group-modal">
                <label>Jadwal Pengerjaan</label>
                <div class="row-split">
                    <input type="date" name="tanggal" id="editDate" class="input-modal" required onchange="generateJam()">
                    
                    <select name="jam" id="editTime" class="input-modal" required>
                        </select>
                </div>
            </div>

            <button type="submit" class="btn-save-modal">Simpan Perubahan</button>
            <button type="button" class="btn-cancel-modal" onclick="closeEditModal()">Batal</button>
        </form>
    </div>
</div>

<script>
// --- LOGIKA HAPUS (SweetAlert) ---
function confirmDelete(index) {
    Swal.fire({
        title: 'Hapus Layanan?', text: "Layanan ini akan dihapus dari keranjang.", icon: 'warning',
        showCancelButton: true, confirmButtonColor: '#dc3545', cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) { window.location.href = 'cart_action.php?action=delete&index=' + index; }
    })
}

// --- LOGIKA EDIT & WAKTU (Tanpa Menit, Otomatis :00) ---
const JAM_BUKA = 8;
const JAM_TUTUP = 20;

function getTodayString() { return new Date().toISOString().split('T')[0]; }
function getTomorrowString() {
    const d = new Date(); d.setDate(d.getDate() + 1);
    return d.toISOString().split('T')[0];
}

function openEditModal(id, nama, harga, satuan, action, index, itemData) {
    document.getElementById('editIndex').value = index;
    document.getElementById('editBasePrice').value = harga;
    document.getElementById('editName').innerText = nama;
    
    // Set Nilai Awal
    document.getElementById('editQty').value = itemData.durasi || 1;
    document.getElementById('editPegawai').value = itemData.id_pegawai || "";
    
    // Set Tanggal
    const inputDate = document.getElementById('editDate');
    inputDate.value = itemData.tanggal;
    
    // Validasi Min Date
    const sekarang = new Date();
    const jamSekarang = sekarang.getHours();
    
    if (jamSekarang >= JAM_TUTUP) inputDate.min = getTomorrowString();
    else inputDate.min = getTodayString();

    // Generate Jam (Hanya Jam)
    generateJam(itemData.jam); 

    document.getElementById('editModal').style.display = 'flex';
}

function generateJam(selectedTime = null) {
    let durasi = parseInt(document.getElementById('editQty').value) || 1;
    let selectTime = document.getElementById('editTime');
    
    selectTime.innerHTML = ''; // Reset

    let batasJamTerakhir = JAM_TUTUP - durasi;
    
    const tanggalDipilih = document.getElementById('editDate').value;
    const hariIniStr = getTodayString();
    const jamSekarang = new Date().getHours();
    
    let startJam = JAM_BUKA;
    
    // Jika hari ini, start jam harus lebih dari sekarang
    if (tanggalDipilih === hariIniStr) {
        if (jamSekarang >= JAM_BUKA) {
            startJam = jamSekarang + 1; 
        }
    }

    if (startJam > batasJamTerakhir) {
        let option = document.createElement('option');
        option.text = "Tutup / Penuh";
        option.disabled = true;
        selectTime.add(option);
    } else {
        for (let jam = startJam; jam <= batasJamTerakhir; jam++) {
            // FORMAT KHUSUS HH:00 (Tanpa Menit Lain)
            let jamStr = jam.toString().padStart(2, '0') + ":00";
            
            let option = document.createElement('option');
            option.value = jamStr;
            option.text = jamStr;
            
            // Jika ada selectedTime (saat buka modal), pilih itu
            if (selectedTime && selectedTime.startsWith(jam.toString().padStart(2, '0'))) {
                option.selected = true;
            }
            
            selectTime.add(option);
        }
    }
}

function closeEditModal() { document.getElementById('editModal').style.display = 'none'; }

// --- LOGIKA ALAMAT ---
function fillAddress() {
    var select = document.getElementById('savedAddressSelect');
    var inputAlamat = document.getElementById('inputAlamat');
    var inputTipe = document.getElementById('inputTipe');
    if(select.value !== "" && select.value !== "new") {
        inputAlamat.value = select.value;
        var type = select.options[select.selectedIndex].getAttribute('data-type');
        for(var i=0; i < inputTipe.options.length; i++){
            if(inputTipe.options[i].value == type){ inputTipe.selectedIndex = i; break; }
        }
    } else { inputAlamat.value = ""; }
}

const checkbox = document.getElementById('saveAddr');
const labelInput = document.getElementById('labelAddr');
if(checkbox){
    checkbox.addEventListener('change', function() {
        if(this.checked) { labelInput.style.display = 'block'; labelInput.required = true; }
        else { labelInput.style.display = 'none'; labelInput.required = false; }
    });
}

window.onclick = function(e) { if(e.target == document.getElementById('editModal')) closeEditModal(); }
</script>

<?php include_once('includes/footer.php'); ?>