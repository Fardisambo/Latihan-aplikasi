<?php
session_start();
require_once '../db.php';

// Check if user is logged in and is RT
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'rt') {
    header("Location: ../index.php");
    exit();
}

// Get user data
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Fungsi untuk menghasilkan warna berdasarkan username
function getProfileColor($username) {
    // Daftar warna pastel
    $colors = [
        '#667eea', // biru
        '#764ba2', // ungu
        '#f6d365', // kuning
        '#fda085', // oranye
        '#43cea2', // hijau
        '#ff6a6a', // merah muda
        '#36d1c4', // toska
        '#ffb86c', // peach
        '#a18cd1', // ungu muda
        '#fbc2eb', // pink muda
    ];
    // Hash username ke index warna
    $index = 0;
    if ($username) {
        $index = abs(crc32(strtolower($username))) % count($colors);
    }
    return $colors[$index];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Laporan - Admin Dashboard</title>
    <link href="../bootstrap-5.3.7-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .navbar {
            background: #fff !important;
            box-shadow: 0 2px 10px rgba(102, 126, 234, 0.08);
            border-bottom: 2px solid #e9ecef;
            padding:  0;
        }
        .navbar-brand {
            font-weight: 700;
            color: #4f5bd5 !important;
            letter-spacing: 1px;
        }
        .nav-link {
            font-weight: 500;
            color: #4f5bd5 !important;
            transition: all 0.2s;
            border-radius: 6px;
            padding: 0.5rem 1rem;
        }
        .nav-link.active, .nav-link:focus, .nav-link:hover {
            background: #e9ecef;
            color: #22223b !important;
        }
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: bold;
            font-size: 1.1rem;
            background: #667eea;
        }
        .dropdown-menu {
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(102,126,234,0.08);
        }
        .dropdown-item:active, .dropdown-item:focus, .dropdown-item:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
        }
        .main-content {
            min-height: calc(100vh - 80px);
            padding: 2rem 0;
        }
        .content-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .table {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }
        .table thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            font-weight: 600;
            padding: 1rem;
        }
        .table tbody tr {
            transition: all 0.3s ease;
        }
        .table tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.05);
            transform: scale(1.01);
        }
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 32px rgba(102,126,234,0.10);
        }
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #f0f0f0;
        }
        .stats-card h3 {
            font-size: 2rem;
        }
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.875rem;
            letter-spacing: 0.5px;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-proses {
            background: #cce5ff;
            color: #004085;
        }
        .status-selesai {
            background: #d4edda;
            color: #155724;
        }
        .status-ditolak {
            background: #f8d7da;
            color: #721c24;
        }
        .status-unknown {
            background: #e2e3e5;
            color: #383d41;
        }
        .foto-thumbnail {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #e9ecef;
            box-shadow: 0 2px 8px rgba(102,126,234,0.08);
        }
        .text-truncate-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        /* Avatar warna profil untuk tabel laporan */
        .avatar-sm {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.1rem;
            color: #fff;
            background: #667eea; /* default, akan di-overwrite inline */
            box-shadow: 0 2px 8px rgba(102,126,234,0.08);
        }
        .btn.active, .btn:active, .btn:focus {
            box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.15) !important;
        }
        .btn-outline-primary.active, .btn-outline-primary:active, .btn-outline-primary:focus {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            color: #fff !important;
            border-color: #667eea !important;
        }
        .btn-outline-warning.active, .btn-outline-warning:active, .btn-outline-warning:focus {
            background: #fff3cd !important;
            color: #856404 !important;
            border-color: #ffeeba !important;
        }
        .btn-outline-info.active, .btn-outline-info:active, .btn-outline-info:focus {
            background: #cce5ff !important;
            color: #004085 !important;
            border-color: #b8daff !important;
        }
        .btn-outline-success.active, .btn-outline-success:active, .btn-outline-success:focus {
            background: #d4edda !important;
            color: #155724 !important;
            border-color: #c3e6cb !important;
        }
        .btn-outline-danger.active, .btn-outline-danger:active, .btn-outline-danger:focus {
            background: #f8d7da !important;
            color: #721c24 !important;
            border-color: #f5c6cb !important;
        }
        .navbar-toggler {
            border: none;
            background: transparent !important;
            outline: none;
        }
        .navbar-toggler-icon {
            width: 28px;
            height: 28px;
            background-image: none;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .navbar-toggler-icon span,
        .navbar-toggler-icon::before,
        .navbar-toggler-icon::after {
            content: '';
            display: block;
            height: 4px;
            width: 100%;
            border-radius: 2px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            margin: 5px 0;
            transition: all 0.3s;
        }
        .navbar-toggler-icon span {
            margin: 0;
        }
        @media (max-width: 991.98px) {
            .navbar-toggler-icon span,
            .navbar-toggler-icon::before,
            .navbar-toggler-icon::after {
                background: linear-gradient(90deg, #764ba2 0%, #667eea 100%);
            }
        }
        @media (max-width: 768px) {
            .stats-card h3 {
                font-size: 1.5rem;
            }
            .stats-card .fa-2x {
                font-size: 1.5rem !important;
            }
            .page-header {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
        <a class="navbar-brand fw-bold" href="home.php">
            <i class="fas fa-users-cog me-2"></i>RT Dashboard
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon">
                <span></span>
            </span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
        <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'home.php') ? 'active' : ''; ?>" href="home.php">
                    <i class="fas fa-home me-1"></i>Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'laporan.php') ? 'active' : ''; ?>" href="laporan.php">
                    <i class="fas fa-file-alt me-1"></i>Laporan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'warga.php') ? 'active' : ''; ?>" href="warga.php">
                    <i class="fas fa-users me-1"></i>Data Warga
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'kk.php') ? 'active' : ''; ?>" href="kk.php">
                    <i class="fas fa-id-card me-1"></i>Kartu Keluarga
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'users.php') ? 'active' : ''; ?>" href="users.php">
                    <i class="fas fa-user-cog me-1"></i>Data User
                </a>
            </li>
        </ul>
        <div class="navbar-nav">
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                    <div class="user-avatar me-2" style="background: <?php echo getProfileColor($user['username']); ?>;">
                        <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                    </div>
                    <span><?php echo htmlspecialchars($user['username']); ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="profil.php">
                        <i class="fas fa-user me-2"></i>Profil
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="logout.php">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a></li>
                </ul>
            </div>
        </div>
        </div>
    </div>
</nav>

    <div class="main-content">
        <div class="container">
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="fw-bold mb-2">
                            <i class="fas fa-clipboard-list me-3"></i>Data Laporan Warga
                        </h1>
                        <p class="mb-0 opacity-75">Kelola dan pantau laporan lingkungan dari warga</p>
                    </div>
                    <div class="col-md-4 text-end d-none">
                        <!-- Tombol filter/export di home.php tidak ada, jadi disembunyikan -->
                    </div>
                </div>
            </div>

            <?php
            $total_laporan = $conn->query("SELECT COUNT(*) as total FROM laporan")->fetch_assoc()['total'];
            $laporan_pending = $conn->query("SELECT COUNT(*) as total FROM laporan WHERE status = 'pending'")->fetch_assoc()['total'];
            $laporan_proses = $conn->query("SELECT COUNT(*) as total FROM laporan WHERE status = 'proses'")->fetch_assoc()['total'];
            $laporan_completed = $conn->query("SELECT COUNT(*) as total FROM laporan WHERE status = 'completed'")->fetch_assoc()['total'];
            $laporan_rejected = $conn->query("SELECT COUNT(*) as total FROM laporan WHERE status = 'rejected'")->fetch_assoc()['total'];
            ?>
            
            <div class="row mb-4">
                <div class="col-6 col-md-2 mb-3">
                    <div class="stats-card text-center">
                        <div class="mb-2">
                            <i class="fas fa-clipboard-list fa-2x text-primary opacity-25"></i>
                        </div>
                        <h3 class="fw-bold text-primary mb-1"><?php echo $total_laporan; ?></h3>
                        <p class="mb-0 text-muted">Total Laporan</p>
                    </div>
                </div>
                <div class="col-6 col-md-2 mb-3">
                    <div class="stats-card text-center">
                        <div class="mb-2">
                            <i class="fas fa-clock fa-2x text-warning opacity-25"></i>
                        </div>
                        <h3 class="fw-bold text-warning mb-1"><?php echo $laporan_pending; ?></h3>
                        <p class="mb-0 text-muted">Menunggu</p>
                    </div>
                </div>
                <div class="col-6 col-md-2 mb-3">
                    <div class="stats-card text-center">
                        <div class="mb-2">
                            <i class="fas fa-cogs fa-2x text-info opacity-25"></i>
                        </div>
                        <h3 class="fw-bold text-info mb-1"><?php echo $laporan_proses; ?></h3>
                        <p class="mb-0 text-muted">Proses</p>
                    </div>
                </div>
                <div class="col-6 col-md-2 mb-3">
                    <div class="stats-card text-center">
                        <div class="mb-2">
                            <i class="fas fa-check-circle fa-2x text-success opacity-25"></i>
                        </div>
                        <h3 class="fw-bold text-success mb-1"><?php echo $laporan_completed; ?></h3>
                        <p class="mb-0 text-muted">Selesai</p>
                    </div>
                </div>
                <div class="col-6 col-md-2 mb-3">
                    <div class="stats-card text-center">
                        <div class="mb-2">
                            <i class="fas fa-times-circle fa-2x text-danger opacity-25"></i>
                        </div>
                        <h3 class="fw-bold text-danger mb-1"><?php echo $laporan_rejected; ?></h3>
                        <p class="mb-0 text-muted">Ditolak</p>
                    </div>
                </div>
                <div class="col-6 col-md-2 mb-3">
                    <div class="stats-card text-center">
                        <div class="mb-2">
                            <i class="fas fa-chart-bar fa-2x text-secondary opacity-25"></i>
                        </div>
                        <h3 class="fw-bold text-secondary mb-1"><?php echo ($laporan_pending + $laporan_proses + $laporan_completed + $laporan_rejected); ?></h3>
                        <p class="mb-0 text-muted">Total Status</p>
                    </div>
                </div>
            </div>

            <!-- Filter Buttons -->
            <div class="content-card p-4 mb-4">
                <div class="row align-items-center">
                    <div class="col-12 col-md-6 mb-3 mb-md-0">
                        <h5 class="fw-bold mb-0">
                            <i class="fas fa-filter me-2"></i>Filter Laporan
                        </h5>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="d-flex gap-1 gap-md-2 flex-wrap">
                            <a href="laporan.php" class="btn btn-sm btn-outline-primary <?php echo !isset($_GET['status']) ? 'active' : ''; ?>">
                                Semua (<?php echo $total_laporan; ?>)
                            </a>
                            <a href="laporan.php?status=pending" class="btn btn-sm btn-outline-warning <?php echo (isset($_GET['status']) && $_GET['status'] === 'pending') ? 'active' : ''; ?>">
                                Menunggu (<?php echo $laporan_pending; ?>)
                            </a>
                            <a href="laporan.php?status=proses" class="btn btn-sm btn-outline-info <?php echo (isset($_GET['status']) && $_GET['status'] === 'proses') ? 'active' : ''; ?>">
                                Proses (<?php echo $laporan_proses; ?>)
                            </a>
                            <a href="laporan.php?status=completed" class="btn btn-sm btn-outline-success <?php echo (isset($_GET['status']) && $_GET['status'] === 'completed') ? 'active' : ''; ?>">
                                Selesai (<?php echo $laporan_completed; ?>)
                            </a>
                            <a href="laporan.php?status=rejected" class="btn btn-sm btn-outline-danger <?php echo (isset($_GET['status']) && $_GET['status'] === 'rejected') ? 'active' : ''; ?>">
                                Ditolak (<?php echo $laporan_rejected; ?>)
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content-card p-4">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user me-2"></i>Pelapor</th>
                                <th><i class="fas fa-file-alt me-2"></i>Laporan</th>
                                <th><i class="fas fa-map-marker-alt me-2"></i>Lokasi</th>
                                <th><i class="fas fa-image me-2"></i>Foto</th>
                                <th><i class="fas fa-calendar me-2"></i>Tanggal</th>
                                <th><i class="fas fa-info-circle me-2"></i>Status</th>
                                <th class="text-center"><i class="fas fa-cogs me-2"></i>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        // Handle status filter
                        $status_filter = isset($_GET['status']) ? $_GET['status'] : '';
                        $where_clause = "";
                        
                        if ($status_filter) {
                            $where_clause = "WHERE l.status = '" . $conn->real_escape_string($status_filter) . "'";
                        }
                        
                        $query = "SELECT l.*, u.username as nama_pelapor FROM laporan l 
                                  LEFT JOIN users u ON l.user_id = u.id";
                        if ($where_clause) {
                            $query .= " " . $where_clause;
                        }
                        $query .= " ORDER BY l.created_at DESC";
                        
                        $result = $conn->query($query);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $status_class = '';
                                $status_text = '';
                                switch($row['status']) {
                                    case 'pending':
                                        $status_class = 'status-pending';
                                        $status_text = 'Menunggu';
                                        break;
                                    case 'proses':
                                        $status_class = 'status-proses';
                                        $status_text = 'Proses';
                                        break;
                                    case 'completed':
                                        $status_class = 'status-selesai';
                                        $status_text = 'Selesai';
                                        break;
                                    case 'rejected':
                                        $status_class = 'status-ditolak';
                                        $status_text = 'Ditolak';
                                        break;
                                    default:
                                        $status_class = 'status-unknown';
                                        $status_text = 'Tidak Diketahui';
                                }
                                
                                // Defensive: check if expected keys exist before using
                                $nama_pelapor = isset($row['nama_pelapor']) ? $row['nama_pelapor'] : '-';
                                $judul = isset($row['judul']) ? $row['judul'] : '';
                                $deskripsi = isset($row['deskripsi']) ? $row['deskripsi'] : '';
                                $lokasi = isset($row['lokasi']) ? $row['lokasi'] : '';
                                $foto = isset($row['foto']) ? $row['foto'] : '';
                                $created_at = isset($row['created_at']) ? $row['created_at'] : '';
                                $status = isset($row['status']) ? $row['status'] : '';
                                $id = isset($row['id']) ? $row['id'] : '';

                                // Warna avatar pelapor
                                $avatar_color = getProfileColor($nama_pelapor);

                                echo "<tr>
                                    <td class='align-middle'>
                                        <div class='d-flex align-items-center'>
                                            <div class='avatar-sm rounded-circle d-flex align-items-center justify-content-center me-3' style='background: " . htmlspecialchars($avatar_color) . ";'>
                                                " . (trim($nama_pelapor) && $nama_pelapor != '-' ? strtoupper(substr($nama_pelapor, 0, 1)) : "<i class='fas fa-user text-white'></i>") . "
                                            </div>
                                            <div>
                                                <strong>" . htmlspecialchars($nama_pelapor) . "</strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td class='align-middle'>
                                        <div class='text-truncate-2'>" . htmlspecialchars($judul) . "</div>
                                        <small class='text-muted'>" . htmlspecialchars($deskripsi) . "</small>
                                    </td>
                                    <td class='align-middle'>" . htmlspecialchars($lokasi) . "</td>
                                    <td class='align-middle'>
                                        " . ($foto ? "<img src='../uploads/" . htmlspecialchars($foto) . "' class='foto-thumbnail' alt='Foto'>" : "<span class='text-muted'>-</span>") . "
                                    </td>
                                    <td class='align-middle'>" . ($created_at ? date('d/m/Y H:i', strtotime($created_at)) : '-') . "</td>
                                    <td class='align-middle'>
                                        <span class='status-badge {$status_class}'>
                                            " . htmlspecialchars($status_text) . "
                                        </span>
                                    </td>
                                    <td class='align-middle text-center'>
                                        <div class='btn-group' role='group'>
                                            <a href='detail_laporan.php?id=" . urlencode($id) . "' class='btn btn-sm btn-info me-1' title='Detail'>
                                                <i class='fas fa-eye'></i>
                                            </a>
                                            <a href='edit_status_laporan.php?id=" . urlencode($id) . "' class='btn btn-sm btn-warning me-1' title='Edit Status'>
                                                <i class='fas fa-edit'></i>
                                            </a>
                                            <form method='POST' action='hapus_laporan.php' style='display:inline;' onsubmit='return confirm(\"Yakin ingin menghapus laporan ini?\");'>
                                                <input type='hidden' name='id' value='" . htmlspecialchars($id) . "'>
                                                <button type='submit' class='btn btn-sm btn-danger' title='Hapus'>
                                                    <i class='fas fa-trash'></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>";
                            }
                        } else {
                            $status_text = '';
                            if ($status_filter) {
                                switch($status_filter) {
                                    case 'pending':
                                        $status_text = 'Menunggu';
                                        break;
                                    case 'proses':
                                        $status_text = 'Proses';
                                        break;
                                    case 'completed':
                                        $status_text = 'Selesai';
                                        break;
                                    case 'rejected':
                                        $status_text = 'Ditolak';
                                        break;
                                    default:
                                        $status_text = $status_filter;
                                }
                            }
                            
                            echo "<tr>
                                <td colspan='7' class='text-center py-4'>
                                    <div class='text-muted'>
                                        <i class='fas fa-inbox fa-3x mb-3 opacity-25'></i>
                                        <p class='mb-0'>" . ($status_filter ? "Tidak ada laporan dengan status \"$status_text\"" : "Belum ada laporan") . "</p>
                                    </div>
                                </td>
                            </tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="../bootstrap-5.3.7-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
