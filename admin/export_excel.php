<?php
// admin/export_excel.php
// start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// include database connection
require_once __DIR__ . '/../koneksi.php';

// check if user is admin
if (!isset($_SESSION['username_admin'])) {
    header("Location: ../login.php");
    exit();
}

// tell the browser that the response is an excel file download
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Registrasi_Event_" . date('Y-m-d') . ".xls");

// write the html content that excel will parse into a spreadsheet
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <h2>Laporan Data Registrasi Event Kampus</h2>
    <table border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peserta</th>
                <th>NPM</th>
                <th>Jurusan</th>
                <th>Event</th>
                <th>Jenis Event</th>
                <th>Waktu Daftar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // create query to fetch all registrations joined with events and participants
            $query = mysqli_query($conn, "
                SELECT r.tanggal_daftar, r.status_registrasi, e.nama_event, e.jenis_event, p.nama, p.npm, p.jurusan 
                FROM registrasi r
                JOIN event e ON r.id_event = e.id_event
                JOIN peserta p ON r.id_peserta = p.id_peserta
                ORDER BY r.tanggal_daftar DESC
            ");
            
            // output the data rows
            $no = 1;
            while ($row = mysqli_fetch_assoc($query)) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . $row['nama'] . "</td>";
                echo "<td>" . $row['npm'] . "</td>";
                echo "<td>" . $row['jurusan'] . "</td>";
                echo "<td>" . $row['nama_event'] . "</td>";
                echo "<td>" . $row['jenis_event'] . "</td>";
                echo "<td>" . $row['tanggal_daftar'] . "</td>";
                echo "<td>" . $row['status_registrasi'] . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
