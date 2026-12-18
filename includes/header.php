<?php
$titles = [
    'dashboard' => 'Dashboard Overview',
    'equipment' => 'Equipment & History',
    'loans'     => 'Loans & Returns',
    'new_loan'  => 'New Multi-Item Loan',
    'reports'   => 'Reports & Overdue',
    'users'     => 'Borrowers & Officers'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Equipment Loan Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0">
        <?php require __DIR__ . '/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4">
            <!-- Hero Header -->
            <div class="hero-banner">
                <div class="hero-title-wrap">
                    <h1 class="hero-title"><?= $titles[$tab] ?? 'Dashboard Overview' ?></h1>
                    <p class="hero-subtitle">Welcome back, Admin QueryGear! 👋</p>
                </div>
                <div class="text-end">
                    <div class="hero-meta-top">
                        <span><i class="bi bi-calendar3 me-1 text-primary"></i> <?= date('D, j M Y') ?></span>
                        <span class="text-muted">|</span>
                        <span><i class="bi bi-person-circle me-1 text-primary"></i> Admin QueryGear</span>
                    </div>
                    <div class="status-pill">
                        <span class="status-dot"></span> Database Connected
                    </div>
                </div>
            </div>

            <?php if ($msg): ?>
                <div class="alert alert-<?= $msgType ?> alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4">
                    <i class="bi <?= $msgType==='success'?'bi-check-circle-fill':'bi-exclamation-triangle-fill' ?> me-2"></i>
                    <?= htmlspecialchars($msg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>