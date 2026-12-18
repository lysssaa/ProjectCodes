
<?php
if (!isset($availPct)) {
    $availPct = (isset($totalEq, $availEq) && $totalEq > 0)
        ? round(($availEq / $totalEq) * 100)
        : 0;
}
?>
<!-- 4 Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <a href="?tab=equipment" class="stat-card stat-blue">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-circle bg-ic-blue"><i class="bi bi-display"></i></div>
                <div>
                    <div class="stat-label">Total Equipment</div>
                    <div class="stat-value text-dark"><?= $totalEq ?></div>
                </div>
            </div>
            <span class="stat-chevron"><i class="bi bi-chevron-right"></i></span>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a href="?tab=equipment" class="stat-card stat-green">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-circle bg-ic-green"><i class="bi bi-check-lg"></i></div>
                <div>
                    <div class="stat-label">Available</div>
                    <div class="stat-value text-success"><?= $availEq ?></div>
                </div>
            </div>
            <span class="stat-chevron"><i class="bi bi-chevron-right"></i></span>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a href="?tab=loans" class="stat-card stat-amber">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-circle bg-ic-amber"><i class="bi bi-clock-history"></i></div>
                <div>
                    <div class="stat-label">On Loan</div>
                    <div class="stat-value" style="color:#d97706;"><?= $onLoanEq ?></div>
                </div>
            </div>
            <span class="stat-chevron"><i class="bi bi-chevron-right"></i></span>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a href="?tab=reports" class="stat-card stat-red">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-circle bg-ic-red"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <div>
                    <div class="stat-label">Overdue Items</div>
                    <div class="stat-value text-danger"><?= $overdueEq ?></div>
                </div>
            </div>
            <span class="stat-chevron"><i class="bi bi-chevron-right"></i></span>
        </a>
    </div>
</div>

<!-- Middle Row: Charts -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="panel-card">
            <div class="panel-header-navy">
                <span><i class="bi bi-bar-chart-fill me-2"></i>Loan Activity Analytics</span>
                <span class="btn-pill-outline">Last 6 Months</span>
            </div>
            <div class="p-4">
                <canvas id="loanBarChart" height="105"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel-card">
            <div class="panel-header-navy">
                <span><i class="bi bi-pie-chart-fill me-2"></i>Equipment Availability</span>
            </div>
            <div class="p-4 d-flex align-items-center justify-content-between gap-3">
                <div class="donut-wrap">
                    <canvas id="availDonutChart"></canvas>
                    <div class="donut-center">
                        <span class="donut-pct"><?= (int)($availPct ?? 0) ?>%</span>
                        <span class="donut-sub">Available</span>
                    </div>
                </div>
                <div class="flex-grow-1 small">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span><i class="bi bi-circle-fill text-success me-2"></i>Available</span>
                        <span class="fw-bold"><?= $availEq ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span><i class="bi bi-circle-fill text-primary me-2"></i>On Loan</span>
                        <span class="fw-bold"><?= $onLoanEq ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-circle-fill text-secondary me-2"></i>Maintenance</span>
                        <span class="fw-bold"><?= $maintEq ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Row: Active Loans + Overdue Alert -->
<div class="row g-3">
    <div class="col-lg-8">
        <div class="panel-card">
            <div class="panel-header-navy">
                <span><i class="bi bi-journal-text me-2"></i>Recent Active Loans</span>
                <a href="?tab=loans" class="btn-pill-outline">View All <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Loan ID</th><th>Borrower</th><th>Equipment</th><th>Due Date</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php
                    $res = $conn->query("
                        SELECT l.loan_id, b.full_name, e.model, li.due_date
                        FROM loanitem li
                        JOIN loan l ON li.loan_id = l.loan_id
                        JOIN borrower b ON l.borrower_id = b.borrower_id
                        JOIN equipment e ON li.equipment_id = e.equipment_id
                        WHERE li.return_date IS NULL ORDER BY li.due_date ASC LIMIT 5
                    ");
                    if ($res->num_rows === 0): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">No active loans right now.</td></tr>
                    <?php else: while ($r = $res->fetch_assoc()):
                        $isOverdue = ($r['due_date'] < date('Y-m-d'));
                    ?>
                        <tr>
                            <td class="fw-bold text-primary">#<?= $r['loan_id'] ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($r['full_name']) ?></td>
                            <td><i class="bi bi-headphones text-secondary me-2"></i><?= htmlspecialchars($r['model']) ?></td>
                            <td><?= date('d M Y', strtotime($r['due_date'])) ?></td>
                            <td>
                                <?php if ($isOverdue): ?>
                                    <span class="badge-soft badge-soft-red"><i class="bi bi-circle-fill" style="font-size:0.45rem;"></i>Overdue</span>
                                <?php else: ?>
                                    <span class="badge-soft badge-soft-blue"><i class="bi bi-circle-fill" style="font-size:0.45rem;"></i>Active Loan</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel-card">
            <div class="panel-header-red">
                <i class="bi bi-exclamation-triangle-fill"></i> Overdue Alert
            </div>
            <div class="p-4 text-center">
                <div class="d-flex align-items-center justify-content-center gap-3 text-start mb-3">
                    <div style="font-size:3rem; color:#dc2626;"><i class="bi bi-megaphone-fill"></i></div>
                    <div>
                        <h5 class="fw-bold text-danger mb-1"><?= $overdueEq ?> Item<?= $overdueEq == 1 ? '' : 's' ?> Overdue</h5>
                        <p class="small text-muted mb-0">
                            <?= $overdueEq > 0 ? 'Please follow up on overdue equipment items.' : 'All borrowed items are on schedule.' ?>
                        </p>
                    </div>
                </div>
                <a href="?tab=reports" class="btn btn-danger rounded-pill px-4 fw-semibold w-100">
                    View Details <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>