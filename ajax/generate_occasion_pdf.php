<?php
// Set the working directory to the parent directory
chdir(dirname(__DIR__));

require_once 'config.php';
require_once 'includes/functions.php';
require_once 'includes/data_handler.php';
require_once 'vendor/autoload.php';

// Set headeRs for PDF output
header('Content-Type: application/pdf');

// Get occasion ID from request
$occasionId = isset($_GET['occasion_id']) ? $_GET['occasion_id'] : '';

if (empty($occasionId)) {
    http_response_code(400);
    die('Occasion ID is required');
}

// Get occasion data
$occasions = getOccasionsData();
$occasion = null;
foreach ($occasions as $occ) {
    if ($occ['id'] === $occasionId) {
        $occasion = $occ;
        break;
    }
}

if (!$occasion) {
    http_response_code(404);
    die('Occasion not found');
}

// Get all financial data
$receiptIncome = getReceiptIncomeData();
$nonReceiptIncome = getNonReceiptIncomeData();
$expenses = getExpenseData();

// Filter data by occasion categories
$occasionReceiptIncome = array_filter($receiptIncome, function($item) use ($occasion) {
    return in_array($item['category'], $occasion['categories']['income'] ?? []);
});

$occasionNonReceiptIncome = array_filter($nonReceiptIncome, function($item) use ($occasion) {
    return in_array($item['category'], $occasion['categories']['income'] ?? []);
});

$occasionExpenses = array_filter($expenses, function($item) use ($occasion) {
    return in_array($item['category'], $occasion['categories']['expense'] ?? []);
});

// Calculate totals
$totalReceiptIncome = array_sum(array_column($occasionReceiptIncome, 'amount'));
$totalNonReceiptIncome = array_sum(array_column($occasionNonReceiptIncome, 'amount'));
$totalIncome = $totalReceiptIncome + $totalNonReceiptIncome;
$totalExpenses = array_sum(array_column($occasionExpenses, 'amount'));
$balance = $totalIncome - $totalExpenses;

// Create PDF
$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

// Set document information
$pdf->SetCreator(getAppName());
$pdf->SetAuthor(getAppName());
$pdf->SetTitle('Program Financial Report - ' . $occasion['name']);
$pdf->SetSubject('Financial Report');

// Set margins
$pdf->SetMargins(15, 20, 15);
$pdf->SetHeaderMargin(10);
$pdf->SetFooterMargin(10);

// Set header and footer
$pdf->setHeaderFont(Array('helvetica', '', 12));
$pdf->setFooterFont(Array('helvetica', '', 8));

// Header removed as requested

$pdf->setFooterData();

// Add page
$pdf->AddPage();

// Set font
$pdf->SetFont('helvetica', '', 10);

// Title
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'Financial Report for ' . $occasion['name'], 0, 1, 'C');
$pdf->Ln(5);

// Program details
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 8, 'Program Details', 0, 1, 'L');
$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(0, 6, 'Name: ' . $occasion['name'], 0, 1, 'L');
$pdf->Cell(0, 6, 'Description: ' . ($occasion['description'] ?: 'No description'), 0, 1, 'L');
$pdf->Cell(0, 6, 'Report Generated: ' . date('Y-m-d H:i:s'), 0, 1, 'L');
$pdf->Ln(5);

// Summary
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 8, 'Financial Summary', 0, 1, 'L');
$pdf->SetFont('helvetica', '', 10);

// Create summary table
$html = '<table border="1" cellpadding="5" cellspacing="0" style="width: 100%;">
    <tr style="background-color: #f0f0f0; font-weight: bold;">
        <td width="50%">Item</td>
        <td width="25%" align="right">Amount</td>
        <td width="25%" align="right">Count</td>
    </tr>
    <tr>
        <td>Receipt-based Income</td>
        <td align="right">Rs ' . number_format($totalReceiptIncome, 2) . '</td>
        <td align="right">' . count($occasionReceiptIncome) . '</td>
    </tr>
    <tr>
        <td>Non-receipt Income</td>
        <td align="right">Rs ' . number_format($totalNonReceiptIncome, 2) . '</td>
        <td align="right">' . count($occasionNonReceiptIncome) . '</td>
    </tr>
    <tr style="background-color: #e8f5e8; font-weight: bold;">
        <td>Total Income</td>
        <td align="right">Rs ' . number_format($totalIncome, 2) . '</td>
        <td align="right">' . (count($occasionReceiptIncome) + count($occasionNonReceiptIncome)) . '</td>
    </tr>
    <tr>
        <td>Total Expenses</td>
        <td align="right">Rs ' . number_format($totalExpenses, 2) . '</td>
        <td align="right">' . count($occasionExpenses) . '</td>
    </tr>
    <tr style="background-color: ' . ($balance >= 0 ? '#e8f5e8' : '#ffe8e8') . '; font-weight: bold;">
        <td>Net Balance</td>
        <td align="right">Rs ' . number_format($balance, 2) . '</td>
        <td align="right">-</td>
    </tr>
</table>';

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Ln(10);

// Receipt-based Income Details
if (!empty($occasionReceiptIncome)) {
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 8, 'Receipt-based Income Details', 0, 1, 'L');
    $pdf->SetFont('helvetica', '', 9);
    
    $html = '<table border="1" cellpadding="3" cellspacing="0" style="width: 100%;">
        <tr style="background-color: #f0f0f0; font-weight: bold;">
            <td width="15%">Date</td>
            <td width="20%">Category</td>
            <td width="15%">Receipt #</td>
            <td width="20%">Amount</td>
            <td width="30%">Notes</td>
        </tr>';
    
    foreach ($occasionReceiptIncome as $income) {
        $html .= '<tr>
            <td>' . $income['date'] . '</td>
            <td>' . htmlspecialchars($income['category']) . '</td>
            <td>' . htmlspecialchars($income['receipt_number']) . '</td>
            <td align="right">Rs ' . number_format($income['amount'], 2) . '</td>
            <td>' . htmlspecialchars($income['notes'] ?? '') . '</td>
        </tr>';
    }
    $html .= '</table>';
    
    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Ln(5);
}

// Non-receipt Income Details
if (!empty($occasionNonReceiptIncome)) {
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 8, 'Non-receipt Income Details', 0, 1, 'L');
    $pdf->SetFont('helvetica', '', 9);
    
    $html = '<table border="1" cellpadding="3" cellspacing="0" style="width: 100%;">
        <tr style="background-color: #f0f0f0; font-weight: bold;">
            <td width="15%">Date</td>
            <td width="20%">Category</td>
            <td width="20%">Donor</td>
            <td width="15%">Amount</td>
            <td width="15%">Payment</td>
            <td width="15%">Notes</td>
        </tr>';
    
    foreach ($occasionNonReceiptIncome as $income) {
        $html .= '<tr>
            <td>' . $income['date'] . '</td>
            <td>' . htmlspecialchars($income['category']) . '</td>
            <td>' . htmlspecialchars($income['donor_name']) . '</td>
            <td align="right">Rs ' . number_format($income['amount'], 2) . '</td>
            <td>' . htmlspecialchars($income['payment_method']) . '</td>
            <td>' . htmlspecialchars($income['notes'] ?? '') . '</td>
        </tr>';
    }
    $html .= '</table>';
    
    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Ln(5);
}

// Expense Details
if (!empty($occasionExpenses)) {
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Cell(0, 8, 'Expense Details', 0, 1, 'L');
    $pdf->SetFont('helvetica', '', 9);
    
    $html = '<table border="1" cellpadding="3" cellspacing="0" style="width: 100%;">
        <tr style="background-color: #f0f0f0; font-weight: bold;">
            <td width="15%">Date</td>
            <td width="20%">Category</td>
            <td width="25%">Description</td>
            <td width="15%">Amount</td>
            <td width="15%">Vendor</td>
            <td width="10%">Payment</td>
        </tr>';
    
    foreach ($occasionExpenses as $expense) {
        $html .= '<tr>
            <td>' . $expense['date'] . '</td>
            <td>' . htmlspecialchars($expense['category']) . '</td>
            <td>' . htmlspecialchars($expense['description']) . '</td>
            <td align="right">Rs ' . number_format($expense['amount'], 2) . '</td>
            <td>' . htmlspecialchars($expense['vendor'] ?? '') . '</td>
            <td>' . htmlspecialchars($expense['payment_method']) . '</td>
        </tr>';
    }
    $html .= '</table>';
    
    $pdf->writeHTML($html, true, false, true, false, '');
}

// Add footer note
$pdf->Ln(10);
$pdf->SetFont('helvetica', 'I', 8);
$pdf->Cell(0, 6, 'This report contains all financial transactions related to the categories defined for this program.', 0, 1, 'L');
$pdf->Cell(0, 6, 'Generated by Masjid Financial Management System on ' . date('Y-m-d H:i:s'), 0, 1, 'L');

// Output PDF
$filename = 'Occasion_Report_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $occasion['name']) . '_' . date('Y-m-d') . '.pdf';
$pdf->Output($filename, 'D');
?>