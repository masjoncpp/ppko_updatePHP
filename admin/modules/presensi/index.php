<?php
include '../../../config/koneksi.php';
include '../../layout/header.php';

// Handle Toggle Status
if (isset($_POST['toggle_status'])) {
    $current_status = $_POST['current_status'];
    $new_status = ($current_status == 'buka') ? 'tutup' : 'buka';

    $stmt = mysqli_prepare($koneksi, "UPDATE pengaturan SET nilai = ? WHERE kunci = 'presensi_status'");
    mysqli_stmt_bind_param($stmt, "s", $new_status);
    mysqli_stmt_execute($stmt);

    // Redirect to avoid resubmission
    echo "<script>window.location.href='index';</script>";
    exit;
}

// Get Current Status
$query_setting = mysqli_query($koneksi, "SELECT nilai FROM pengaturan WHERE kunci = 'presensi_status'");
$setting = mysqli_fetch_assoc($query_setting);
$presensi_status = $setting['nilai'] ?? 'tutup';
?>

<div class="module-header">
    <div style="flex: 1;">
        <h2><i class="fas fa-calendar-check"></i> Data Presensi</h2>
    </div>
    <div style="display:flex; gap:10px; align-items: center;">
        <button onclick="document.getElementById('importModal').style.display='block'" class="btn"
            style="background: #3b82f6; color: white; min-width: 120px; border: none; cursor: pointer;">
            <i class="fas fa-file-excel"></i> Import Excel
        </button>
        <span style="font-weight: 600; color: #64748b;">Status Presensi: </span>
        <form method="POST" style="margin: 0;">
            <input type="hidden" name="current_status" value="<?= $presensi_status ?>">
            <button type="submit" name="toggle_status" class="btn"
                style="background: <?= $presensi_status == 'buka' ? '#10b981' : '#ef4444' ?>; color: white; min-width: 120px; border: none; cursor: pointer;">
                <i class="fas fa-<?= $presensi_status == 'buka' ? 'lock-open' : 'lock' ?>"></i>
                <?= strtoupper($presensi_status) ?>
            </button>
        </form>
    </div>
</div>

<!-- Import Modal -->
<div id="importModal"
    style="display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; overflow:auto; background-color:rgba(0,0,0,0.4);">
    <div
        style="background-color:#fefefe; margin:15% auto; padding:20px; border:1px solid #888; width:40%; border-radius:10px; box-shadow:0 4px 6px rgba(0,0,0,0.1);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 style="margin:0;">Import Data Presensi</h3>
            <span onclick="document.getElementById('importModal').style.display='none'"
                style="cursor:pointer; font-size:24px; font-weight:bold;">&times;</span>
        </div>
        <form action="import_presensi" method="POST" enctype="multipart/form-data">
            <div style="margin-bottom:20px;">
                <label for="file_excel" style="display:block; margin-bottom:8px; font-weight:600;">Pilih File Excel
                    (.xlsx)</label>
                <input type="file" name="file_excel" id="file_excel" accept=".xlsx" required
                    style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:6px;">
                <small style="color:#64748b; margin-top:5px; display:block;">Pastikan format file: **Nama Lengkap,
                    Alamat, Program**</small>
            </div>
            <div style="text-align:right;">
                <button type="button" onclick="document.getElementById('importModal').style.display='none'"
                    style="background:#ef4444; color:white; border:none; padding:8px 16px; border-radius:6px; margin-right:8px; cursor:pointer;">Batal</button>
                <button type="submit" name="import"
                    style="background:#10b981; color:white; border:none; padding:8px 16px; border-radius:6px; cursor:pointer;">Import</button>
            </div>
        </form>
    </div>
</div>

</div>

<div class="card"
    style="padding: 20px; border-radius: 16px; border: 1px solid #f1f5f9; margin-top: 24px; background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);">
    <form method="GET" style="display: grid; grid-template-columns: 2fr 1fr auto; gap: 1rem; align-items: center;">
        <div style="position: relative;">
            <i class="fas fa-search"
                style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #94a3b8;"></i>
            <input type="text" name="keyword" placeholder="Cari Nama Lengkap..."
                value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>"
                style="width: 100%; padding: 0.75rem 1rem 0.75rem 2.5rem; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; outline: none; transition: all 0.2s;"
                onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.1)';"
                onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
        </div>

        <div style="position: relative;">
            <i class="fas fa-filter"
                style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #94a3b8;"></i>
            <select name="program"
                style="width: 100%; padding: 0.75rem 1rem 0.75rem 2.5rem; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 0.95rem; outline: none; appearance: none; background-color: white; cursor: pointer; transition: all 0.2s;"
                onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.1)';"
                onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                <option value="">Semua Kelas</option>
                <?php
                $q_kelas = mysqli_query($koneksi, "SELECT nama_kelas FROM kelas ORDER BY nama_kelas ASC");
                while ($kls = mysqli_fetch_array($q_kelas)) {
                    $selected = (isset($_GET['program']) && $_GET['program'] == $kls['nama_kelas']) ? 'selected' : '';
                    echo "<option value='" . htmlspecialchars($kls['nama_kelas']) . "' $selected>" . htmlspecialchars($kls['nama_kelas']) . "</option>";
                }
                ?>
            </select>
            <i class="fas fa-chevron-down"
                style="position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); color: #94a3b8; pointer-events: none; font-size: 0.8rem;"></i>
        </div>

        <div style="display: flex; gap: 0.5rem;">
            <button type="submit" class="btn"
                style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 10px; font-weight: 500; cursor: pointer; transition: transform 0.1s; display: inline-flex; align-items: center; gap: 0.5rem; box-shadow: 0 2px 4px rgba(59, 130, 246, 0.2);"
                onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">
                <i class="fas fa-search"></i> Cari
            </button>

            <?php if (isset($_GET['keyword']) || isset($_GET['program'])): ?>
                <a href="index" class="btn"
                    style="background: #f1f5f9; color: #475569; padding: 0.75rem 1.5rem; border: 1px solid #e2e8f0; border-radius: 10px; font-weight: 500; text-decoration: none; transition: all 0.2s; display: inline-flex; align-items: center; gap: 0.5rem;"
                    onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                    <i class="fas fa-times"></i> Reset
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card"
    style="padding: 0; border-radius: 12px; overflow: hidden; border: 1px solid #e5e7eb; margin-top: 20px;">
    <div class="table-responsive">
        <table class="certificate-table" style="width: 100%; min-width: 700px;">
            <thead>
                <tr>
                    <th style="width: 5%; text-align:center;">No</th>
                    <th>Nama Lengkap</th>
                    <th>Alamat</th>
                    <th>Program Kelas</th>
                    <th>Status Presensi</th>
                    <th style="width: 10%; text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $whereClauses = [];

                if (isset($_GET['keyword']) && !empty($_GET['keyword'])) {
                    $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);
                    $whereClauses[] = "nama_lengkap LIKE '%$keyword%'";
                }

                if (isset($_GET['program']) && !empty($_GET['program'])) {
                    $program = mysqli_real_escape_string($koneksi, $_GET['program']);
                    $whereClauses[] = "program = '$program'";
                }

                $sql = "SELECT * FROM presensi";
                if (!empty($whereClauses)) {
                    $sql .= " WHERE " . implode(' AND ', $whereClauses);
                }
                $sql .= " ORDER BY id DESC";

                $query = mysqli_query($koneksi, $sql);
                if (mysqli_num_rows($query) > 0) {
                    while ($data = mysqli_fetch_array($query)) {
                        ?>
                        <tr>
                            <td style="text-align:center;"><?= $no++ ?></td>
                            <td style="font-weight:600;"><?= htmlspecialchars($data['nama_lengkap']) ?></td>
                            <td><?= htmlspecialchars($data['alamat']) ?></td>
                            <td><span
                                    style="background:var(--secondary); color:var(--primary); padding: 4px 10px; border-radius: 12px; font-size: 0.85rem; font-weight: 600;"><?= htmlspecialchars($data['program']) ?></span>
                            </td>
                            <td><span
                                    style="background:#dcfce7; color:#166534; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;"><?= htmlspecialchars($data['status_kehadiran']) ?></span>
                            </td>
                            <td style="text-align:center;">
                                <a href="hapus?id=<?= $data['id'] ?>" class="table-action-btn btn-delete"
                                    style="background: #ef4444; color: #fff; padding: 6px 10px; border-radius: 6px;"><i
                                        class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo '<tr><td colspan="6" class="text-center p-4">Belum ada data presensi.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>