<?php
// start the session if it has not been started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// require the database connection file to interact with the database
require_once __DIR__ . '/../koneksi.php';

// require the fpdf library file to generate the pdf document
require_once __DIR__ . '/../libs/pdf/fpdf.php';

// redirect the user to the login page if they are not logged in as a participant
if (!isset($_SESSION['id_peserta'])) {
    header('Location: ../login.php');
    exit;
}

// store the active participant id in a descriptive variable
$active_participant_id = $_SESSION['id_peserta'];

// redirect back to the dashboard if no ticket id is provided in the url
if (!isset($_GET['id_tiket'])) {
    header('Location: dashboard-peserta.php');
    exit;
}

// sanitize the ticket id from the url to prevent sql injection
$requested_ticket_id = mysqli_real_escape_string($conn, $_GET['id_tiket']);

// create a query to fetch all required details for the ticket
// this joins the ticket table with registration event and participant tables
$fetch_ticket_details_query = "
    SELECT 
        t.kode_tiket, 
        t.status_tiket,
        p.tanggal_daftar,
        e.nama_event, 
        e.tanggal AS tanggal_event, 
        e.waktu AS waktu_event, 
        e.lokasi AS lokasi_event, 
        e.jenis_event,
        u.nama AS nama_peserta,
        u.npm AS npm_peserta,
        u.jurusan AS jurusan_peserta
    FROM tiket_masuk t
    JOIN registrasi p ON t.id_registrasi = p.id_registrasi
    JOIN event e ON p.id_event = e.id_event
    JOIN peserta u ON p.id_peserta = u.id_peserta
    WHERE t.id_tiket = '$requested_ticket_id' 
      AND p.id_peserta = '$active_participant_id'
";

// execute the query to fetch the ticket data
$ticket_result_set = mysqli_query($conn, $fetch_ticket_details_query);

// redirect to the dashboard if the ticket is not found or does not belong to the participant
if (mysqli_num_rows($ticket_result_set) === 0) {
    header('Location: dashboard-peserta.php');
    exit;
}

// fetch the ticket data as an associative array
$ticket_data = mysqli_fetch_assoc($ticket_result_set);

// define constants for layout spacing and dimensions to avoid magic numbers
$page_margin = 15;
$cell_height_standard = 8;
$cell_height_small = 6;
$border_none = 0;
$border_all = 1;
$align_left = 'L';
$align_center = 'C';
$align_right = 'R';
$font_family_primary = 'Arial';

// create a new fpdf instance for portrait orientation in millimeters and a4 size
$pdf = new FPDF('P', 'mm', 'A4');

// set the margins for the page layout (with 5mm padding inside the 15mm border)
$pdf->SetMargins($page_margin + 5, $page_margin + 5, $page_margin + 5);

// add a new page to the pdf document
$pdf->AddPage();

// draw an outer border for the ticket to make it look like a physical card
$ticket_width = 180;
$ticket_height = 100;
$pdf->Rect($page_margin, $page_margin, $ticket_width, $ticket_height, 'D');

// draw a dashed line inside to simulate a tear off section
// fpdf does not have a native dashed line so we simulate it with small lines
$line_x_start = $page_margin + 130;
$line_y_start = $page_margin;
$line_y_end = $page_margin + $ticket_height;
$dash_length = 2;
$gap_length = 2;
for ($current_y = $line_y_start; $current_y < $line_y_end; $current_y += ($dash_length + $gap_length)) {
    $pdf->Line($line_x_start, $current_y, $line_x_start, $current_y + $dash_length);
}

// set the font for the main title of the ticket
$pdf->SetFont($font_family_primary, 'B', 16);

// print the application or organization name as the ticket header
$pdf->Cell(120, $cell_height_standard, 'DHIKARA NIRMALA - TIKET EVENT', $border_none, 1, $align_left);

// add some vertical space
$pdf->Ln(5);

// set the font for the event name
$pdf->SetFont($font_family_primary, 'B', 14);

// print the specific event name that this ticket is for
$pdf->Cell(120, $cell_height_standard, strtoupper($ticket_data['nama_event']), $border_none, 1, $align_left);

// set the font for the standard event details
$pdf->SetFont($font_family_primary, '', 11);

// format the event date to a more readable string
$formatted_event_date = date('d F Y', strtotime($ticket_data['tanggal_event']));

// print the event date and time
$pdf->Cell(120, $cell_height_small, 'Tanggal : ' . $formatted_event_date . ' (' . $ticket_data['waktu_event'] . ')', $border_none, 1, $align_left);

// print the event location
$pdf->Cell(120, $cell_height_small, 'Lokasi  : ' . $ticket_data['lokasi_event'], $border_none, 1, $align_left);

// add some vertical space before participant details
$pdf->Ln(5);

// set the font for the participant section header
$pdf->SetFont($font_family_primary, 'B', 10);

// print a separator or header for the participant info
$pdf->Cell(120, $cell_height_small, 'INFORMASI PESERTA', $border_none, 1, $align_left);

// reset the font to normal for participant data
$pdf->SetFont($font_family_primary, '', 10);

// print the participant name
$pdf->Cell(120, $cell_height_small, 'Nama    : ' . $ticket_data['nama_peserta'], $border_none, 1, $align_left);

// print the participant student id and major
$pdf->Cell(120, $cell_height_small, 'NPM     : ' . $ticket_data['npm_peserta'] . ' / ' . $ticket_data['jurusan_peserta'], $border_none, 1, $align_left);

// now position the cursor for the tear off section on the right
$tear_off_x_position = $page_margin + 135;
$tear_off_y_position = $page_margin + 15;

// move the cursor to the tear off section
$pdf->SetXY($tear_off_x_position, $tear_off_y_position);

// set the font for the ticket code title
$pdf->SetFont($font_family_primary, 'B', 10);

// print the title for the ticket code
$pdf->Cell(40, $cell_height_small, 'KODE TIKET', $border_none, 2, $align_center);

// set the font to be slightly larger for the actual ticket code
$pdf->SetFont($font_family_primary, 'B', 12);

// add some vertical gap
$pdf->Ln(2);
$pdf->SetX($tear_off_x_position);

// print the unique ticket code
$pdf->Cell(40, $cell_height_standard, $ticket_data['kode_tiket'], $border_none, 2, $align_center);

// add some vertical gap
$pdf->Ln(15);
$pdf->SetX($tear_off_x_position);

// set the font for the status indicator
$pdf->SetFont($font_family_primary, 'B', 10);

// determine the text color based on the ticket status
if ($ticket_data['status_tiket'] === 'Aktif') {
    $pdf->SetTextColor(0, 150, 0); // set color to green for active
} else {
    $pdf->SetTextColor(255, 0, 0); // set color to red for inactive or other
}

// print the ticket status
$pdf->Cell(40, $cell_height_small, 'STATUS: ' . strtoupper($ticket_data['status_tiket']), $border_none, 2, $align_center);

// reset the text color to black for any subsequent drawing
$pdf->SetTextColor(0, 0, 0);

// generate the final pdf and force a download for the user
$pdf_file_name = 'Tiket_' . $ticket_data['kode_tiket'] . '.pdf';
$pdf->Output('D', $pdf_file_name);

// terminate the script successfully
exit;
?>
