<?php
session_start();
require_once '../db.php';

// Check if user is logged in and is RT
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'rt') {
    header("Location: ../index.php");
    exit();
}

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

// Get user data
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Warga - Admin Dashboard</title>
    <link href="../bootstrap-5.3.7-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        /* Navbar style dan warna SAMA PERSIS dengan laporan.php */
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
        .navbar .nav-link {
            font-weight: 500;
            color: #4f5bd5 !important;
            transition: all 0.2s;
            border-radius: 6px;
            padding: 0.5rem 1rem;
        }
        .navbar .nav-link.active, .navbar .nav-link:focus, .navbar .nav-link:hover {
            background: #e9ecef;
            color: #22223b !important;
        }
        .navbar .dropdown-menu {
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(102, 126, 234, 0.10);
            border: none;
            margin-top: 10px;
            background: #fff;
        }
        .navbar .dropdown-item {
            color: #495057;
            font-weight: 500;
            border-radius: 8px;
            transition: background 0.2s, color 0.2s;
        }
        .navbar .dropdown-item:hover, .navbar .dropdown-item:focus {
            background: #f6f8ff;
            color: #667eea;
        }
        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.1rem;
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
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .table {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }
        .table thead th {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            font-weight: 600;
            padding: 1rem;
        }
        .table tbody tr {
            transition: all 0.3s ease;
        }
        .table tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.07);
            transform: scale(1.01);
        }
        .btn-sm {
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-sm:hover {
            transform: translateY(-1px);
        }
        .page-header {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }
        /* Navbar toggler icon warna putih */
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
                            <i class="fas fa-users me-3"></i>Data Warga
                        </h1>
                        <p class="mb-0 opacity-75">Kelola data warga perorangan</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="tambah_warga.php" class="btn btn-light btn-custom">
                            <i class="fas fa-plus me-2"></i>Tambah Warga
                        </a>
                    </div>
                </div>
            </div>

            <?php
            $total_warga_row = $conn->query("SELECT COUNT(*) as total FROM warga");
            $total_warga = 0;
            if ($total_warga_row && $total_warga_row->num_rows > 0) {
                $total_warga = $total_warga_row->fetch_assoc()['total'];
            }
            ?>
            
            <div class="row mb-4">
                <div class="col-12 col-md-4">
                    <div class="stats-card">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="fw-bold text-primary mb-1"><?php echo $total_warga; ?></h3>
                                <p class="mb-0 text-muted">Total Warga</p>
                            </div>
                            <div class="col-4 text-end">
                                <i class="fas fa-users fa-2x text-primary opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content-card p-4">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user me-2"></i>Nama</th>
                                <th><i class="fas fa-map-marker-alt me-2"></i>Alamat</th>
                                <th><i class="fas fa-id-card me-2"></i>NIK</th>
                                <th class="text-center"><i class="fas fa-cogs me-2"></i>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM warga ORDER BY username ASC");
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                    <td class='align-middle'>
                                        <div class='d-flex align-items-center'>
                                            <div class='avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-3'>
                                                <i class='fas fa-user text-white'></i>
                                            </div>
                                            <div>
                                                <strong>" . htmlspecialchars($row['username']) . "</strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td class='align-middle'>" . htmlspecialchars($row['alamat']) . "</td>
                                    <td class='align-middle'>" . htmlspecialchars($row['nik']) . "</td>
                                    <td class='align-middle text-center'>
                                        <div class='btn-group' role='group'>
                                            <a href='edit_warga.php?id=" . urlencode($row['id']) . "' class='btn btn-sm btn-warning me-1' title='Edit'>
                                                <i class='fas fa-edit'></i>
                                            </a>
                                            <a href='hapus_warga.php?id=" . urlencode($row['id']) . "' class='btn btn-sm btn-danger' 
                                               onclick='return confirm(\"Yakin ingin menghapus warga ini?\")' title='Hapus'>
                                                <i class='fas fa-trash'></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr>
                                <td colspan='4' class='text-center py-4'>
                                    <div class='text-muted'>
                                        <i class='fas fa-inbox fa-3x mb-3 opacity-25'></i>
                                        <p class='mb-0'>Belum ada data warga</p>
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
