<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - Absensi Kelas</title>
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
        .table-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
            padding: 20px 15px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 1px;
        }
        td {
            padding: 18px 15px;
            border-bottom: 1px solid #f1f3f4;
            color: #2c3e50;
            font-weight: 500;
        }
        tr:nth-child(even) {
            background: #f8f9fa;
        }
        tr:hover {
            background: #e8f4fd;
            transition: background 0.3s ease;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
            font-style: italic;
        }
        .action-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-right: 5px;
            transition: all 0.3s ease;
        }
        .edit-btn {
            background: linear-gradient(45deg, #f39c12, #e67e22);
            color: white;
        }
        .edit-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(243, 156, 18, 0.4);
        }
        .delete-btn {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            color: white;
        }
        .delete-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.4);
        }
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main { margin-left: 0; width: 100%; }
            .header { flex-direction: column; text-align: center; }
            .table-container { overflow-x: auto; }
            table { min-width: 600px; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>🏫 Absensi Kelas</h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="siswa.php" class="active">👨‍🎓 Data Siswa</a>
        <a href="absensi.php">📝 Data Absensi</a>
        <a href="logout.php">🚪 Logout</a>
    </div>
    <div class="main">
        <div class="header">
            <h1>Data Siswa</h1>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto Profil</th>
                        <th>Nama Siswa</th>
                        <th>Jenis Kelamin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM students ORDER BY nama_siswa";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        $no = 1;
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>";
                            if ($row["foto_profil"]) {
                                echo "<img src='uploads/" . $row["foto_profil"] . "' alt='Foto Profil' style='width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #e1e8ed; box-shadow: 0 2px 8px rgba(0,0,0,0.1);'>";
                            } else {
                                echo "<div style='width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; font-size: 20px; color: white; font-weight: 600; border: 2px solid #e1e8ed; box-shadow: 0 2px 8px rgba(0,0,0,0.1);'>" . substr($row["nama_siswa"], 0, 1) . "</div>";
                            }
                            echo "</td>";
                            echo "<td>" . $row["nama_siswa"] . "</td>";
                            echo "<td>" . ($row["jenis_kelamin"] ? $row["jenis_kelamin"] : "-") . "</td>";
                            echo "<td>";
                            echo "<a href='edit_siswa.php?id=" . $row["id"] . "' class='action-btn edit-btn'>Edit</a>";
                            echo "<a href='hapus.php?type=siswa&id=" . $row["id"] . "' class='action-btn delete-btn' onclick='return confirm(\"Apakah Anda yakin ingin menghapus?\")'>Hapus</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='no-data'>Tidak ada data siswa.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php $conn->close(); ?>
</body>
</html>
