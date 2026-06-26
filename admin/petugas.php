<?php 
include_once('../config/database.php');
include_once('includes/auth_check.php');
$halaman_aktif = 'petugas'; 
include_once('includes/header.php'); 
include_once('includes/sidebar.php'); 
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* --- CSS Modern Admin --- */
    .admin-content { background-color: #f4f6f9; min-height: 100vh; padding: 30px; font-family: 'Poppins', sans-serif; }
    
    .content-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .content-header h1 { font-size: 1.8rem; color: #333; margin: 0; font-weight: 700; border-left: 5px solid #007bff; padding-left: 15px; }

    /* Tombol Tambah Modern */
    .btn-tambah {
        background: linear-gradient(45deg, #28a745, #218838);
        color: white; padding: 10px 20px; border-radius: 50px;
        border: none; cursor: pointer;
        font-weight: 600; font-size: 0.9rem;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3); transition: 0.3s;
        display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-tambah:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4); }

    /* Card Container */
    .table-card {
        background: white; border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        overflow: hidden; border: 1px solid #eee;
    }

    /* Table Styling */
    .modern-table { width: 100%; border-collapse: collapse; }
    
    .modern-table thead { background-color: #007bff; color: white; }
    .modern-table th { padding: 18px 20px; text-align: left; font-size: 0.9rem; letter-spacing: 0.5px; font-weight: 600; text-transform: uppercase; border: none; }
    
    .modern-table td { padding: 15px 20px; border-bottom: 1px solid #f0f0f0; color: #555; vertical-align: middle; font-size: 0.95rem; transition: 0.2s; }
    
    /* Efek Hover pada Baris */
    .modern-table tbody tr:hover td { background-color: #f8fbff; color: #007bff; }

    /* Badge Status */
    .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 700; display: inline-block; text-transform: uppercase; }
    .status-sibuk { background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; }
    .status-aman { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }

    /* Tombol Aksi */
    .action-flex { display: flex; gap: 5px; }
    .btn-action {
        width: 32px; height: 32px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        text-decoration: none; transition: 0.2s; border: none; cursor: pointer;
        font-size: 0.85rem;
    }
    .btn-libur { background: #e0f7fa; color: #006064; } .btn-libur:hover { background: #b2ebf2; transform: scale(1.1); }
    .btn-history { background: #eceff1; color: #455a64; } .btn-history:hover { background: #cfd8dc; transform: scale(1.1); }
    .btn-edit { background: #fff3cd; color: #856404; } .btn-edit:hover { background: #ffeeba; transform: scale(1.1); }
    .btn-delete { background: #f8d7da; color: #721c24; } .btn-delete:hover { background: #f5c6cb; transform: scale(1.1); }

    /* Modal Styling */
    .modal { display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); backdrop-filter: blur(4px); }
    .modal-content { background-color: #ffffff; margin: 5% auto; padding: 30px; border-radius: 16px; width: 500px; max-width: 90%; position: relative; animation: slideUp 0.3s ease-out; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
    @keyframes slideUp { from {transform: translateY(20px); opacity: 0;} to {transform: translateY(0); opacity: 1;} }
    
    .close-btn { position: absolute; top: 20px; right: 20px; font-size: 1.5rem; color: #999; cursor: pointer; transition: 0.2s; line-height: 1; }
    .close-btn:hover { color: #333; }
    
    .modal h2 { font-size: 1.5rem; font-weight: 700; margin-bottom: 20px; color: #333; border-bottom: 1px solid #eee; padding-bottom: 15px; }

    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.9rem; color: #555; }
    .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 0.95rem; transition: 0.3s; outline: none; }
    .form-group input:focus, .form-group select:focus { border-color: #007bff; box-shadow: 0 0 0 3px rgba(0,123,255,0.1); }
    
    .btn-submit { width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 1rem; transition: 0.3s; margin-top: 15px; }
    .btn-submit:hover { background: #0056b3; transform: translateY(-2px); }

    /* List History */
    .history-list { list-style: none; padding: 0; margin-top: 0; max-height: 250px; overflow-y: auto; }
    .history-item { background: #f8f9fa; border: 1px solid #eee; padding: 12px; margin-bottom: 10px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; }
    .btn-sm-danger { background: #f8d7da; color: #721c24; border: none; width: 28px; height: 28px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition:0.2s; }
    .btn-sm-danger:hover { background: #f5c6cb; }

    /* Responsive */
    @media (max-width: 768px) {
        .admin-content { padding: 15px; }
        .modern-table th, .modern-table td { padding: 10px; font-size: 0.85rem; }
    }
</style>

<main class="admin-content">
    <div class="content-header">
        <h1>Kelola Data Petugas</h1>
        <button onclick="openModal('modalAdd')" class="btn-tambah">
            <i class="fas fa-plus"></i> Tambah Petugas
        </button>
    </div>

    <div class="content-body">
        <div class="table-card">
            <div style="overflow-x: auto;">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th width="5%">ID</th>
                            <th width="25%">Info Petugas</th>
                            <th width="20%">Spesialis</th>
                            <th width="10%">Rating</th>
                            <th width="20%">Status Hari Ini</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT p.*, 
                                  (SELECT AVG(rating) FROM ulasan u JOIN pesanan ps ON u.nomor_order = ps.nomor_order WHERE ps.id_pegawai = p.id_pegawai) as avg_rating,
                                  (SELECT COUNT(*) FROM pesanan ps WHERE ps.id_pegawai = p.id_pegawai AND ps.status IN ('Dikonfirmasi','Sedang Dikerjakan') AND DATE(ps.tanggal_layanan) = CURDATE()) as jobs_today,
                                  (SELECT COUNT(*) FROM pegawai_libur pl WHERE pl.id_pegawai = p.id_pegawai AND CURDATE() BETWEEN pl.tanggal_mulai AND pl.tanggal_selesai) as is_libur
                                  FROM pegawai p ORDER BY p.id_pegawai DESC";
                        
                        $result = $conn->query($query);
                        while($row = $result->fetch_assoc()):
                            // Cek jika null, ganti jadi 0
                            $nilai_rating = $row['avg_rating'] ?? 0; 
                            $rating = number_format((float)$nilai_rating, 1);
                            
                            if ($row['is_libur'] > 0) {
                                $status_label = "<span class='status-badge status-sibuk'>SEDANG CUTI</span>";
                            } elseif ($row['jobs_today'] > 0) {
                                $status_label = "<span class='status-badge status-sibuk'>SIBUK ({$row['jobs_today']} Job)</span>";
                            } else {
                                $status_label = "<span class='status-badge status-aman'>TERSEDIA</span>";
                            }

                            // Ambil History Libur
                            $id_pgw = $row['id_pegawai'];
                            $q_hist = $conn->query("SELECT * FROM pegawai_libur WHERE id_pegawai = '$id_pgw' AND tanggal_selesai >= CURDATE() ORDER BY tanggal_mulai ASC");
                            $history_data = [];
                            while($h = $q_hist->fetch_assoc()){ $history_data[] = $h; }
                            $json_history = htmlspecialchars(json_encode($history_data), ENT_QUOTES, 'UTF-8');
                        ?>
                        <tr>
                            <td><span style="font-weight:bold; color:#888;">#<?php echo $row['id_pegawai']; ?></span></td>
                            <td>
                                <strong style="color:#333; font-size:1rem;"><?php echo htmlspecialchars($row['nama_pegawai']); ?></strong><br>
                                <small style="color:#666; font-size:0.85rem;">
                                    <i class="fas fa-envelope" style="margin-right:5px; color:#aaa;"></i> <?php echo htmlspecialchars($row['email'] ?? '-'); ?><br>
                                    <i class="fas fa-phone" style="margin-right:5px; color:#aaa;"></i> <?php echo htmlspecialchars($row['nomor_hp']); ?>
                                </small>
                            </td>
                            <td>
                                <span style="font-weight:600; color:#555;"><?php echo htmlspecialchars($row['spesialis']); ?></span> <br> 
                                <small style="color:#888;"><?php echo $row['pengalaman']; ?></small>
                            </td>
                            <td>
                                <div style="display:flex; align-items:center; gap:5px; font-weight:bold; color:#555;">
                                    <i class="fas fa-star" style="color:#ffc107;"></i> <?php echo $rating ?: '0.0'; ?>
                                </div>
                            </td>
                            <td><?php echo $status_label; ?></td>
                            <td>
                                <div class="action-flex">
                                    <button class="btn-action btn-libur" title="Atur Cuti" 
                                            onclick="openModalLibur('<?php echo $row['id_pegawai']; ?>', '<?php echo $row['nama_pegawai']; ?>')">
                                        <i class="fas fa-calendar-plus"></i>
                                    </button>

                                    <button class="btn-action btn-history" title="Riwayat Cuti" 
                                            onclick="openModalHistory('<?php echo $row['nama_pegawai']; ?>', '<?php echo $json_history; ?>')">
                                        <i class="fas fa-history"></i>
                                    </button>

                                    <button class="btn-action btn-edit" title="Edit Data"
                                            onclick="openModalEdit(
                                                '<?php echo $row['id_pegawai']; ?>',
                                                '<?php echo htmlspecialchars($row['nama_pegawai']); ?>',
                                                '<?php echo htmlspecialchars($row['email'] ?? ''); ?>',
                                                '<?php echo htmlspecialchars($row['nomor_hp']); ?>',
                                                '<?php echo htmlspecialchars($row['spesialis']); ?>',
                                                '<?php echo htmlspecialchars($row['pengalaman']); ?>'
                                            )">
                                        <i class="fas fa-pencil-alt"></i>
                                    </button>

                                    <a href="javascript:void(0)" onclick="confirmDelete(<?php echo $row['id_pegawai']; ?>)" class="btn-action btn-delete" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<div id="modalAdd" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('modalAdd')">&times;</span>
        <h2>Tambah Petugas Baru</h2>
        <form action="petugas_action.php?act=add" method="POST">
            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
            <div class="form-group"><label>Nomor HP</label><input type="text" name="hp" required></div>
            <div class="form-group"><label>Spesialisasi</label>
                <select name="spesialis">
                    <option>General Cleaning</option>
                    <option>Deep Cleaning</option>
                    <option>Ironing</option>
                    <option>Hydro Cleaning</option>
                </select>
            </div>
            <div class="form-group"><label>Pengalaman</label><input type="text" name="pengalaman" placeholder="Contoh: 2 Tahun"></div>
            <button type="submit" class="btn-submit">Simpan Data</button>
        </form>
    </div>
</div>

<div id="modalEdit" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('modalEdit')">&times;</span>
        <h2>Edit Data Petugas</h2>
        <form action="petugas_action.php?act=edit" method="POST">
            <input type="hidden" name="id_pegawai" id="edit_id">
            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama" id="edit_nama" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" id="edit_email" required></div>
            
            <div class="form-group" style="background:#fff3cd; padding:15px; border-radius:8px; border:1px solid #ffeeba;">
                <label style="color:#856404; font-size:0.9rem; margin-bottom:5px;">Password Baru</label>
                <input type="password" name="password" placeholder="Biarkan kosong jika tidak ganti" style="background:white;">
                <small style="color:#856404; display:block; margin-top:5px; font-size:0.8rem;">*Isi hanya jika ingin mereset password petugas.</small>
            </div>

            <div class="form-group"><label>Nomor HP</label><input type="text" name="hp" id="edit_hp" required></div>
            <div class="form-group"><label>Spesialisasi</label><input type="text" name="spesialis" id="edit_spesialis" required></div>
            <div class="form-group"><label>Pengalaman</label><input type="text" name="pengalaman" id="edit_pengalaman"></div>
            <button type="submit" class="btn-submit">Update Data</button>
        </form>
    </div>
</div>

<div id="modalLibur" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('modalLibur')">&times;</span>
        <h2>Atur Jadwal Cuti</h2>
        <p style="color:#666; font-size:14px; margin-bottom:20px; border-bottom:1px dashed #eee; padding-bottom:10px;">
            Setting untuk: <b id="libur_nama_pegawai" style="color:#007bff;"></b>
        </p>
        <form action="petugas_action.php?act=set_libur" method="POST">
            <input type="hidden" name="id_pegawai" id="libur_id_pegawai">
            <div style="display:flex; gap:15px;">
                <div class="form-group" style="flex:1;"><label>Tanggal Mulai</label><input type="date" name="tgl_mulai" required></div>
                <div class="form-group" style="flex:1;"><label>Tanggal Selesai</label><input type="date" name="tgl_selesai" required></div>
            </div>
            <div class="form-group"><label>Keterangan</label><input type="text" name="keterangan" placeholder="Alasan cuti..." required></div>
            <button type="submit" class="btn-submit" style="background:linear-gradient(45deg, #17a2b8, #138496);">Simpan Jadwal</button>
        </form>
    </div>
</div>

<div id="modalHistory" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('modalHistory')">&times;</span>
        <h2>Jadwal Cuti Mendatang</h2>
        <p style="color:#007bff; font-weight:bold; margin-bottom:15px; border-bottom:1px solid #eee; padding-bottom:10px;" id="hist_nama_pegawai"></p>
        
        <div id="history_container"></div>
        <p id="no_history" style="color:#999; text-align:center; padding:30px; background:#f9f9f9; border-radius:8px; display:none; font-style:italic;">Tidak ada jadwal cuti mendatang.</p>
    </div>
</div>

<script>
    // --- 1. SETUP NOTIFIKASI TOAST ---
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end', 
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    // Handle URL Messages
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');
    const msg = urlParams.get('msg');

    if(status === 'success') { 
        Toast.fire({ icon: 'success', title: msg });
        window.history.replaceState(null, null, window.location.pathname); 
    }
    if(status === 'error') { 
        Toast.fire({ icon: 'error', title: msg });
        window.history.replaceState(null, null, window.location.pathname); 
    }

    // --- 2. MODAL FUNCTIONS ---
    function openModal(id) { document.getElementById(id).style.display = "block"; }
    function closeModal(id) { document.getElementById(id).style.display = "none"; }
    
    function openModalEdit(id, nama, email, hp, spesialis, pengalaman) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_hp').value = hp;
        document.getElementById('edit_spesialis').value = spesialis;
        document.getElementById('edit_pengalaman').value = pengalaman;
        openModal('modalEdit');
    }

    function openModalLibur(id, nama) {
        document.getElementById('libur_id_pegawai').value = id;
        document.getElementById('libur_nama_pegawai').innerText = nama;
        openModal('modalLibur');
    }

    // --- 3. FILL HISTORY MODAL ---
    function openModalHistory(nama, jsonData) {
        document.getElementById('hist_nama_pegawai').innerText = nama;
        const data = JSON.parse(jsonData);
        const container = document.getElementById('history_container');
        const emptyMsg = document.getElementById('no_history');
        
        container.innerHTML = '<ul class="history-list"></ul>';
        const list = container.querySelector('ul');

        if(data.length === 0) {
            emptyMsg.style.display = 'block';
        } else {
            emptyMsg.style.display = 'none';
            data.forEach(item => {
                const li = document.createElement('li');
                li.className = 'history-item';
                
                const tglMulai = new Date(item.tanggal_mulai).toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'});
                const tglSelesai = new Date(item.tanggal_selesai).toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'});

                li.innerHTML = `
                    <div>
                        <strong style="color:#333; font-size:0.95rem;">${tglMulai} - ${tglSelesai}</strong><br>
                        <small style="color:#666;">${item.keterangan}</small>
                    </div>
                    
                    <button type="button" 
                       onclick="confirmDeleteLibur(${item.id_libur})" 
                       class="btn-sm-danger" title="Hapus Jadwal">
                       <i class="fas fa-trash-alt"></i>
                    </button>
                `;
                list.appendChild(li);
            });
        }
        openModal('modalHistory');
    }

    // --- 4. KONFIRMASI DELETE PETUGAS ---
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Petugas?',
            text: "Data yang dihapus tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) { 
                window.location.href = 'petugas_action.php?act=delete&id=' + id; 
            }
        })
    }

    // --- 5. KONFIRMASI DELETE JADWAL LIBUR ---
    function confirmDeleteLibur(id_libur) {
        Swal.fire({
            title: 'Hapus jadwal libur ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) { 
                window.location.href = 'petugas_action.php?act=hapus_libur&id_libur=' + id_libur; 
            }
        })
    }
    
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = "none";
        }
    }
</script>

<?php 
// include_once('includes/footer.php'); 
?>
</div></body></html>