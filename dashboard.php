<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

// Statistik
$sql_total_absensi = "SELECT COUNT(*) as total FROM absensi";
$result_total = $conn->query($sql_total_absensi);
$total_absensi = $result_total->fetch_assoc()['total'];

$sql_total_siswa = "SELECT COUNT(DISTINCT nama_siswa) as total FROM absensi";
$result_siswa = $conn->query($sql_total_siswa);
$total_siswa = $result_siswa->fetch_assoc()['total'];

$sql_hadir = "SELECT COUNT(*) as total FROM absensi WHERE kehadiran = 'Hadir'";
$result_hadir = $conn->query($sql_hadir);
$total_hadir = $result_hadir->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Absensi Kelas</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
        }
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
            color: white;
            height: 100vh;
            padding: 30px 20px;
            position: fixed;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        .sidebar h2 {
            margin-bottom: 30px;
            font-size: 24px;
            font-weight: 600;
            text-align: center;
            border-bottom: 2px solid #3498db;
            padding-bottom: 15px;
        }
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px 20px;
            margin-bottom: 8px;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-weight: 500;
            position: relative;
        }
        .sidebar a:hover, .sidebar a.active {
            background: linear-gradient(45deg, #3498db, #2980b9);
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }
        .sidebar a:before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: #3498db;
            border-radius: 2px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .sidebar a.active:before { opacity: 1; }
        .main {
            margin-left: 280px;
            padding: 30px;
            width: calc(100% - 280px);
            background: #f8f9fa;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .header h1 {
            color: #2c3e50;
            font-size: 28px;
            font-weight: 700;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        .stat {
            background: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-left: 5px solid #3498db;
        }
        .stat:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.15);
        }
        .stat h2 {
            color: #3498db;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .stat p {
            color: #7f8c8d;
            font-size: 16px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main { margin-left: 0; width: 100%; }
            .header { flex-direction: column; text-align: center; }
            .stats { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Absensi Kelas</h2>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="siswa.php">Data Siswa</a>
        <a href="absensi.php">Data Absensi</a>
        <a href="logout.php">Logout</a>
    </div>
    <div class="main">
        <div class="header">
            <h1>Dashboard</h1>
        </div>
        <div class="stats">
            <div class="stat">
                <h2><?php echo $total_absensi; ?></h2>
                <p>Total Absensi</p>
            </div>
            <div class="stat">
                <h2><?php echo $total_siswa; ?></h2>
                <p>Total Siswa</p>
            </div>
            <div class="stat">
                <h2><?php echo $total_hadir; ?></h2>
                <p>Total Hadir</p>
            </div>
        </div>
    </div>

    <?php $conn->close(); ?>
</body>
</html>
