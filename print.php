<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/fpdf/fpdf.php';

$borrow_id = isset($_GET['borrow_id']) ? intval($_GET['borrow_id']) : 0;
if (!$borrow_id) {
    die('Invalid borrow ID');
}

// Get data
$sql = "SELECT br.*, u.fullname AS user_name, b.title AS book_title, b.author AS book_author, a.username AS approved_by_name
        FROM borrowings br
        LEFT JOIN users u ON br.user_id = u.id
        LEFT JOIN books b ON br.book_id = b.id
        LEFT JOIN admins a ON br.approved_by = a.id
        WHERE br.id = $borrow_id LIMIT 1";

$res = mysqli_query($conn, $sql);
if (!$res || mysqli_num_rows($res) === 0) {
    die('Data tidak ditemukan');
}

$row = mysqli_fetch_assoc($res);

// Helper function
function indo_date($date) {
    if (!$date) return '-';
    $ts = strtotime($date);
    if ($ts === false) return $date;
    $months = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    return date('j', $ts) . ' ' . $months[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}

// Create PDF
$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Helvetica', 'B', 16);
$pdf->Cell(0, 8, 'SLIP PEMINJAMAN BUKU', 0, 1, 'C');
$pdf->Ln(2);

$nomor = 'BK-' . date('Ymd', strtotime($row['borrow_date'] ?? date('Y-m-d'))) . '-' . str_pad($row['id'], 3, '0', STR_PAD_LEFT);
$pdf->SetFont('Helvetica', '', 10);
$pdf->Cell(0, 6, 'Nomor: ' . $nomor, 0, 1, 'C');
$pdf->Ln(2);

$pdf->SetDrawColor(0, 0, 0);
$pdf->SetLineWidth(0.5);
$pdf->Line(20, $pdf->GetY(), 190, $pdf->GetY());
$pdf->Ln(8);

$pdf->SetFont('Helvetica', '', 12);
$pdf->MultiCell(0, 6, 'Yang bertanda tangan di bawah ini menerangkan bahwa:', 0, 'L');
$pdf->Ln(4);

$label_w = 50;
$pdf->SetFont('Helvetica', 'B', 12);
$pdf->Cell($label_w, 8, 'Nama Peminjam', 0, 0);
$pdf->SetFont('Helvetica', '', 12);
$pdf->Cell(0, 8, ': ' . ($row['user_name'] ?? '-'), 0, 1);

$pdf->SetFont('Helvetica', 'B', 12);
$pdf->Cell($label_w, 8, 'Judul Buku', 0, 0);
$pdf->SetFont('Helvetica', '', 12);
$pdf->MultiCell(0, 8, ': ' . ($row['book_title'] ?? '-'));

$pdf->SetFont('Helvetica', 'B', 12);
$pdf->Cell($label_w, 8, 'Pengarang', 0, 0);
$pdf->SetFont('Helvetica', '', 12);
$pdf->Cell(0, 8, ': ' . ($row['book_author'] ?? '-'), 0, 1);

$pdf->SetFont('Helvetica', 'B', 12);
$pdf->Cell($label_w, 8, 'Tanggal Pinjam', 0, 0);
$pdf->SetFont('Helvetica', '', 12);
$pdf->Cell(0, 8, ': ' . indo_date($row['borrow_date']), 0, 1);

$pdf->SetFont('Helvetica', 'B', 12);
$pdf->Cell($label_w, 8, 'Jatuh Tempo', 0, 0);
$pdf->SetFont('Helvetica', '', 12);
$pdf->Cell(0, 8, ': ' . indo_date($row['due_date']), 0, 1);

$pdf->SetFont('Helvetica', 'B', 12);
$pdf->Cell($label_w, 8, 'Tanggal Kembali', 0, 0);
$pdf->SetFont('Helvetica', '', 12);
$pdf->Cell(0, 8, ': ' . indo_date($row['return_date']), 0, 1);

$pdf->SetFont('Helvetica', 'B', 12);
$pdf->Cell($label_w, 8, 'Status', 0, 0);
$pdf->SetFont('Helvetica', '', 12);
$pdf->Cell(0, 8, ': ' . ucfirst($row['status']), 0, 1);

$pdf->Ln(6);
$pdf->SetFont('Helvetica', '', 11);
$pdf->MultiCell(0, 6, 'Demikian slip peminjaman ini dibuat untuk dapat digunakan sebagaimana mestinya.', 0, 'C');

$pdf->Ln(12);

// Signatures
$sig_y = $pdf->GetY();
$left_x = 30;
$right_x = 120;

$pdf->SetFont('Helvetica', 'B', 12);
$pdf->SetXY($left_x, $sig_y);
$pdf->Cell(60, 6, 'Petugas Admin', 0, 0, 'C');
$pdf->SetXY($right_x, $sig_y);
$pdf->Cell(60, 6, 'Peminjam', 0, 0, 'C');

$pdf->Ln(20);
$line_y = $pdf->GetY();
$pdf->Line($left_x + 10, $line_y, $left_x + 70, $line_y);
$pdf->Line($right_x + 10, $line_y, $right_x + 70, $line_y);

$pdf->Ln(6);
$pdf->SetFont('Helvetica', '', 12);
$pdf->SetXY($left_x, $line_y + 2);
$pdf->Cell(60, 6, ($row['approved_by_name'] ?? '-'), 0, 0, 'C');
$pdf->SetXY($right_x, $line_y + 2);
$pdf->Cell(60, 6, ($row['user_name'] ?? '-'), 0, 0, 'C');

// Output - direct method
$pdf->Output('D', 'peminjaman_' . $borrow_id . '.pdf');
?>
