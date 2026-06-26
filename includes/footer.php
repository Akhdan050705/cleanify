<footer class="main-footer">
        <div class="container">
            
            <div class="footer-grid">
                
                <div class="footer-col brand-col">
                    <h3>CLEANIFY</h3>
                    <p>
                        Solusi kebersihan profesional untuk Anda yang sibuk.
                        <br>
                        <strong>Based in Bandung, Indonesia.</strong>
                    </p>
                </div>

                <div class="footer-col">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="about.php">About Us</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Account</h4>
                    <ul>
                        <?php if(isset($_SESSION['user_logged_in'])): ?>
                            <li><a href="profile.php">Profil Saya</a></li>
                            <li><a href="tracking.php">Riwayat Pesanan</a></li>
                        <?php else: ?>
                            <li><a href="login.php">Sign In / Register</a></li>
                        <?php endif; ?>
                        <li><a href="order.php">Keranjang</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Help</h4>
                    <ul>
                        <li><a href="contact.php">Contact</a></li>
                        <li><a href="contact.php">FAQ</a></li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom-bar">
                <div class="copyright">
                    &copy; 2025 Cleanify. Based in Bandung.
                </div>
                <div class="social-media-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

        </div>
    </footer>

    <div id="orderModal" class="modal-overlay" style="display: none;">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            
            <h2 id="modalTitle" style="margin-top:0;">Atur Pesanan</h2>
            <h4 id="modalServiceName" style="color: #007BFF; margin-bottom: 20px;">Layanan</h4>

            <form action="cart_action.php" method="POST">
                
                <input type="hidden" name="action" id="modalAction" value="add">
                <input type="hidden" name="cart_index" id="modalCartIndex" value="">
                <input type="hidden" name="service_id" id="modalServiceId" value="">
                <input type="hidden" name="service_name" id="modalServiceNameInput" value="">
                <input type="hidden" name="base_price" id="modalBasePrice" value="">
                <input type="hidden" name="unit_type" id="modalUnitType" value="">

                <div style="margin-bottom:15px;">
                    <label style="font-weight:bold; display:block; margin-bottom:8px; font-size:13px;">Pilih Teknisi</label>
                    <select name="id_pegawai" id="modalTeknisi" class="form-control-select" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px;">
                        <option value="">-- Pilih Teknisi Tersedia --</option>
                        <?php 
                        // Cek koneksi sebelum query agar tidak error
                        if(isset($conn)) {
                            $q_tech = $conn->query("SELECT * FROM pegawai WHERE status = 'Tersedia'");
                            while($t = $q_tech->fetch_assoc()) {
                                echo "<option value='".$t['id_pegawai']."'>".$t['nama_pegawai']." (Rating: ".$t['rating'].")</option>";
                            }
                        }
                        ?>
                    </select>
                </div>

                <div style="margin-bottom:15px;">
                    <label id="labelQuantity" style="font-weight:bold; display:block; margin-bottom:8px; font-size:13px;">Detail Pesanan</label>
                    
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <input type="number" name="durasi" id="inputQuantity" class="form-control-line" 
                               style="width: 100px; padding: 10px; border: 1px solid #ccc; border-radius: 8px; text-align: center; font-size: 16px; font-weight: bold;" 
                               required onchange="updateTimeLimit()" onkeyup="updateTimeLimit()">
                        
                        <span id="textSatuan" style="font-weight: bold; color: #555;">Unit</span>
                    </div>
                    <small id="hintLimit" style="color: #888; font-size: 11px; margin-top: 5px; display: block;"></small>
                </div>

                <div style="margin-bottom:25px;">
                    <label style="font-weight:bold; display:block; margin-bottom:8px; font-size:13px;">Jadwal Pengerjaan</label>
                    <div style="display:flex; gap:10px;">
                        <input type="date" name="tanggal" id="modalTanggal" required style="flex:2; padding:10px; border:1px solid #ccc; border-radius:8px;">
                        
                        <select name="jam_h" id="modalJamH" required style="flex:1; padding:10px; border:1px solid #ccc; border-radius:8px;">
                            <option value="">Jam</option>
                            <?php for($i=7; $i<=20; $i++): $h = str_pad($i, 2, '0', STR_PAD_LEFT); ?>
                                <option value="<?php echo $h; ?>"><?php echo $h; ?></option>
                            <?php endfor; ?>
                        </select>

                        <select name="jam_m" id="modalJamM" required style="flex:1; padding:10px; border:1px solid #ccc; border-radius:8px;">
                            <option value="00">00</option>
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="30">30</option>
                            <option value="40">40</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                    <small style="color:#dc3545; font-size:11px; display:none; margin-top:5px;" id="timeWarning">* Pengerjaan selesai lewat jam 20.00. Pilih jam lebih awal.</small>
                </div>

                <div style="display:flex; gap:10px; margin-top: 30px;">
                    <button type="button" id="btnBackToMenu" class="btn" style="display:none; flex:1; text-align:center; border:1px solid #ccc; background:#f9f9f9; color:#333; cursor:pointer;">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </button>

                    <button type="button" id="btnCancelModal" onclick="closeModal()" class="btn" style="flex:1; text-align:center; border:1px solid #333; background:white; color:#333; cursor:pointer;">
                        Batal
                    </button>
                    
                    <button type="submit" class="btn btn-black" style="flex:2; cursor:pointer;" id="modalSubmitBtn">
                        Masukan Keranjang
                    </button>
                </div>

            </form>
        </div>
    </div>

<script>
    // Konfigurasi Label & Batasan
    const unitConfigs = {
        'jam':  { label: 'Durasi', unit: 'Jam', min: 1, max: 3, hint: 'Min 1 jam, Max 3 jam' },
        'kg':   { label: 'Berat Pakaian', unit: 'Kg', min: 1, max: 10, hint: 'Maksimal 10 Kg per pesanan' },
        'm2':   { label: 'Luas Ruangan', unit: 'm²', min: 10, max: 40, hint: 'Maksimal 40 m²' },
        'item': { label: 'Jumlah Barang', unit: 'Item', min: 1, max: 3, hint: 'Maksimal 3 item' }
    };

    function openModal(id, name, price, unit = 'jam', action = 'add', index = '', currentData = null) {
        
        // 1. DEBUG: Cek di Console browser apakah harga masuk
        console.log("Membuka Modal:", { id, name, price, unit });

        // 2. PAKSA pengisian nilai ke Input Hidden
        document.getElementById('modalServiceId').value = id;
        document.getElementById('modalServiceName').innerText = name;
        document.getElementById('modalServiceNameInput').value = name;
        
        // Konversi price ke string angka murni agar aman
        document.getElementById('modalBasePrice').value = price.toString();
        document.getElementById('modalUnitType').value = unit;
        document.getElementById('modalAction').value = action;
        document.getElementById('modalCartIndex').value = index;

        // Reset Tombol Kembali
        if(document.getElementById('btnBackToMenu')) {
            document.getElementById('btnBackToMenu').style.display = 'none';
            document.getElementById('btnCancelModal').style.display = 'block';
            document.getElementById('btnBackToMenu').onclick = null; 
        }

        // --- SETUP TAMPILAN INPUT JUMLAH ---
        const config = unitConfigs[unit] || unitConfigs['jam'];
        const inputQty = document.getElementById('inputQuantity');
        
        document.getElementById('labelQuantity').innerText = config.label;
        document.getElementById('textSatuan').innerText = config.unit;
        document.getElementById('hintLimit').innerText = config.hint;
        
        inputQty.min = config.min;
        inputQty.max = config.max;
        
        // Reset nilai input jika mode 'add'
        if (action !== 'update') {
            inputQty.value = config.min;
            // Reset Jam juga agar bersih
            document.getElementById('modalJamH').value = ""; 
            document.getElementById('modalJamM').value = "00";
            document.getElementById('modalTeknisi').value = "";
            document.getElementById('modalTanggal').value = "";
        }

        // --- ISI DATA JIKA MODE EDIT ---
        if (action === 'update' && currentData) {
            document.getElementById('modalTitle').innerText = "Edit Pesanan";
            document.getElementById('modalSubmitBtn').innerText = "Simpan Perubahan";
            
            document.getElementById('modalTeknisi').value = currentData.id_pegawai;
            document.getElementById('modalTanggal').value = currentData.tanggal;
            inputQty.value = currentData.durasi; 
            
            // Perbaikan Split Jam
            if(currentData.jam && currentData.jam.includes(':')) {
                let parts = currentData.jam.split(':');
                document.getElementById('modalJamH').value = parts[0];
                document.getElementById('modalJamM').value = parts[1];
            }
        } else {
            document.getElementById('modalTitle').innerText = "Atur Pesanan";
            document.getElementById('modalSubmitBtn').innerText = "Masukan Keranjang";
        }

        // Tampilkan Modal
        document.getElementById('orderModal').style.display = 'flex';
    }

    function closeModal() { document.getElementById('orderModal').style.display = 'none'; }
    window.onclick = function(event) { if (event.target == document.getElementById('orderModal')) { closeModal(); } }

    function updateTimeLimit() {
        const unit = document.getElementById('modalUnitType').value;
        const selectJam = document.getElementById('modalJamH');
        const inputQty = document.getElementById('inputQuantity');
        const warning = document.getElementById('timeWarning');
        
        let qty = parseInt(inputQty.value);
        if (isNaN(qty)) qty = 0;

        // Validasi Max
        const config = unitConfigs[unit] || unitConfigs['jam'];
        if (qty > config.max) {
            inputQty.value = config.max;
            qty = config.max;
            alert('Maaf, ' + config.hint);
        }
        
        // Logic Jam
        let closingTime = 20;
        let maxStartHour = (unit === 'jam') ? (closingTime - qty) : 19;
        let options = selectJam.options;
        let isResetNeeded = false;

        for (let i = 0; i < options.length; i++) {
            let hour = parseInt(options[i].value);
            if (!isNaN(hour)) {
                if (hour > maxStartHour) {
                    options[i].disabled = true;
                    options[i].style.color = '#ccc'; 
                    if (selectJam.value == hour) isResetNeeded = true;
                } else {
                    options[i].disabled = false;
                    options[i].style.color = '#333';
                }
            }
        }

        if(isResetNeeded) {
            selectJam.value = "";
            warning.style.display = 'block';
        } else {
            warning.style.display = 'none';
        }
    }
    </script>
</body>
</html>