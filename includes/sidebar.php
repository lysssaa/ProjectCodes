<?php
$tab = $tab ?? ($_GET['tab'] ?? 'dashboard');
?>

<!-- Sidebar -->
<div class="col-md-3 col-lg-2 sidebar">
    <div class="unimas-brand">
        <div class="unimas-logo-wrap">
            <img src="images/unimas_logo.png" alt="UNIMAS Logo" class="unimas-logo-img">
        </div>
        <div class="system-title-side">Campus Equipment<br>Loan Management System</div>
    </div>

    <nav class="flex-grow-1">
        <a href="?tab=dashboard" class="nav-link-custom <?= $tab==='dashboard'?'active':'' ?>">
            <i class="bi bi-house-door-fill"></i> Dashboard
        </a>
        <a href="?tab=equipment" class="nav-link-custom <?= $tab==='equipment'?'active':'' ?>">
            <i class="bi bi-box-seam-fill"></i> Equipment & History
        </a>
        <a href="?tab=loans" class="nav-link-custom <?= $tab==='loans'?'active':'' ?>">
            <i class="bi bi-receipt"></i> Loans & Returns
        </a>
        <a href="?tab=new_loan" class="nav-link-custom <?= $tab==='new_loan'?'active':'' ?>">
            <i class="bi bi-plus-circle-fill"></i> New Loan
        </a>
        <a href="?tab=reports" class="nav-link-custom <?= $tab==='reports'?'active':'' ?>">
            <i class="bi bi-bar-chart-fill"></i> Reports & Overdue
        </a>
        <a href="?tab=users" class="nav-link-custom <?= $tab==='users'?'active':'' ?>">
            <i class="bi bi-people-fill"></i> Borrowers & Officers
        </a>
    </nav>

    <div class="sidebar-footer">
        Knowledge &bull; Innovation &bull; Excellence
    </div>
</div>