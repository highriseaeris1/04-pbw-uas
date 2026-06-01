<?php
// admin/export_pdf.php
// start session to verify access
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// require connection and fpdf library
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../libs/pdf/fpdf.php';

// redirect if not logged in as admin
if (!isset($_SESSION['username_admin'])) {
    header('Location: ../login.php');
    exit;
}

// define some constants for layout to avoid magic numbers
$margin = 10;
$row_height = 8;
$font_family = 'Arial';

// initialize fpdf document in landscape mode for table width
$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetMargins($margin, $margin, $margin);

// print title
$pdf->SetFont($font_family, 'B', 16);
$pdf->Cell(0, 10, 'LAPORAN DATA REGISTRASI EVENT', 0, 1, 'C');
$pdf->Ln(5);

// draw table headers
$pdf->SetFont($font_family, 'B', 10);
$pdf->SetFillColor(230, 230, 230); // light gray background for header

// widths for each column
$w_no = 10;
$w_nama = 50;
$w_npm = 30;
$w_event = 80;
$w_jenis = 25;
$w_status = 40;
$w_tanggal = 40;

$pdf->Cell($w_no, $row_height, 'NO', 1, 0, 'C', true);
$pdf->Cell($w_nama, $row_height, 'NAMA PESERTA', 1, 0, 'C', true);
$pdf->Cell($w_npm, $row_height, 'NPM', 1, 0, 'C', true);
$pdf->Cell($w_event, $row_height, 'NAMA EVENT', 1, 0, 'C', true);
$pdf->Cell($w_jenis, $row_height, 'JENIS', 1, 0, 'C', true);
$pdf->Cell($w_status, $row_height, 'STATUS', 1, 0, 'C', true);
$pdf->Cell($w_tanggal, $row_height, 'WAKTU DAFTAR', 1, 1, 'C', true);

// switch to normal font for data rows
$pdf->SetFont($font_family, '', 9);

// query to fetch the registration data
$fetch_query = "
    SELECT r.tanggal_daftar, r.status_registrasi, e.nama_event, e.jenis_event, p.nama, p.npm 
    FROM registrasi r
    JOIN event e ON r.id_event = e.id_event
    JOIN peserta p ON r.id_peserta = p.id_peserta
    ORDER BY r.tanggal_daftar DESC
";
$result_set = mysqli_query($conn, $fetch_query);

// output each row of data
$index = 1;
while ($row = mysqli_fetch_assoc($result_set)) {
    // some event names might be too long so we truncate them
    $nama_event_short = (strlen($row['nama_event']) > 45) ? substr($row['nama_event'], 0, 42) . '...' : $row['nama_event'];
    $nama_peserta_short = (strlen($row['nama']) > 25) ? substr($row['nama'], 0, 22) . '...' : $row['nama'];

    $pdf->Cell($w_no, $row_height, $index++, 1, 0, 'C');
    $pdf->Cell($w_nama, $row_height, $nama_peserta_short, 1, 0, 'L');
    $pdf->Cell($w_npm, $row_height, $row['npm'], 1, 0, 'C');
    $pdf->Cell($w_event, $row_height, $nama_event_short, 1, 0, 'L');
    $pdf->Cell($w_jenis, $row_height, $row['jenis_event'], 1, 0, 'C');
    $pdf->Cell($w_status, $row_height, $row['status_registrasi'], 1, 0, 'C');
    $pdf->Cell($w_tanggal, $row_height, $row['tanggal_daftar'], 1, 1, 'C');
}

// output the generated pdf to the browser
$pdf->Output('D', 'Laporan_Registrasi_Event_' . date('Y-m-d') . '.pdf');
exit;
?>
