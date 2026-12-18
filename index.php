<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/actions/handle_post.php';

$tab = $_GET['tab'] ?? 'dashboard';

// Shared Summary Statistics
$totalEq   = (int)$conn->query("SELECT COUNT(*) c FROM equipment")->fetch_assoc()['c'];
$availEq   = (int)$conn->query("SELECT COUNT(*) c FROM equipment WHERE availability_status='Available'")->fetch_assoc()['c'];
$onLoanEq  = (int)$conn->query("SELECT COUNT(*) c FROM equipment WHERE availability_status='On Loan'")->fetch_assoc()['c'];
$maintEq   = (int)$conn->query("SELECT COUNT(*) c FROM equipment WHERE availability_status='Maintenance'")->fetch_assoc()['c'];
$overdueEq = (int)$conn->query("SELECT COUNT(*) c FROM loanitem WHERE return_date IS NULL AND due_date < CURDATE()")->fetch_assoc()['c'];
$availPct  = $totalEq > 0 ? round(($availEq / $totalEq) * 100) : 0;

// Last 6 Months Loan Data (for Dashboard Chart)
$months = [];
$monthCounts = [];
for ($i = 5; $i >= 0; $i--) {
    $ym = date('Y-m', strtotime("-$i months"));
    $months[] = date('M Y', strtotime("-$i months"));
    $q = $conn->query("SELECT COUNT(*) c FROM loan WHERE DATE_FORMAT(loan_date, '%Y-%m') = '$ym'");
    $monthCounts[] = (int)$q->fetch_assoc()['c'];
}

require __DIR__ . '/includes/header.php';

$moduleMap = [
    'dashboard' => __DIR__ . '/modules/dashboard.php',
    'equipment' => __DIR__ . '/modules/equipment.php',
    'loans'     => __DIR__ . '/modules/loans.php',
    'new_loan'  => __DIR__ . '/modules/new_loan.php',
    'reports'   => __DIR__ . '/modules/reports.php',
    'users'     => __DIR__ . '/modules/borrowers.php',
];

$moduleFile = $moduleMap[$tab] ?? $moduleMap['dashboard'];
require $moduleFile;

require __DIR__ . '/includes/footer.php';