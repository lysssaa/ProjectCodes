<?php
$repTotalLoans = (int)$conn->query("SELECT COUNT(*) c FROM loan")->fetch_assoc()['c'];
$repReturned   = (int)$conn->query("SELECT COUNT(*) c FROM loanitem WHERE return_date IS NOT NULL")->fetch_assoc()['c'];
$repOverdue    = (int)$conn->query("SELECT COUNT(*) c FROM loanitem WHERE return_date IS NULL AND due_date < CURDATE()")->fetch_assoc()['c'];
$repThisMonth  = (int)$conn->query("SELECT COUNT(*) c FROM loan WHERE DATE_FORMAT(loan_date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')")->fetch_assoc()['c'];
?>

<!-- 4 Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-blue">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-circle bg-ic-blue"><i class="bi bi-journal-text"></i></div>
                <div>
                    <div class="stat-label">Total Loans</div>
                    <div class="stat-value text-dark"><?= $repTotalLoans ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-green">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-circle bg-ic-green"><i class="bi bi-check-lg"></i></div>
                <div>
                    <div class="stat-label">Returned Loans</div>
                    <div class="stat-value text-success"><?= $repReturned ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-amber">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-circle bg-ic-amber"><i class="bi bi-clock-history"></i></div>
                <div>
                    <div class="stat-label">Overdue Loans</div>
                    <div class="stat-value" style="color:#d97706;"><?= $repOverdue ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-purple">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-circle bg-ic-purple"><i class="bi bi-calendar-month"></i></div>
                <div>
                    <div class="stat-label">This Month</div>
                    <div class="stat-value" style="color:#7c3aed;"><?= $repThisMonth ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Red Warning Banner -->
<div class="rounded-4 p-3 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2 shadow-sm" style="background: linear-gradient(90deg, #fef2f2 0%, #fee2e2 100%); border: 1px solid #fecaca;">
    <div class="d-flex align-items-center gap-3">
        <div class="stat-icon-circle bg-ic-red" style="width:44px; height:44px; font-size:1.2rem;"><i class="bi bi-exclamation-triangle-fill"></i></div>
        <div>
            <div class="fw-bold text-danger">Overdue Equipment Items & Penalty (@ RM 2.00/day)</div>
            <div class="small text-muted">Please return the items as soon as possible to avoid additional charges.</div>
        </div>
    </div>
    <a href="#overdueList" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold">View All Overdue <i class="bi bi-arrow-right ms-1"></i></a>
</div>

<!-- Overdue Equipment List -->
<div class="panel-card mb-4" id="overdueList">
    <div class="panel-header-navy flex-wrap gap-2">
        <span><i class="bi bi-exclamation-circle-fill me-2"></i>Overdue Equipment List</span>
        <div class="position-relative">
            <i class="bi bi-search position-absolute text-white-50" style="left:12px; top:50%; transform:translateY(-50%); font-size:0.8rem;"></i>
            <input type="text" id="overdueSearch" class="header-search" placeholder="Search by borrower or equipment..." onkeyup="filterOverdue()">
        </div>
    </div>
    <?php
    $res = $conn->query("
        SELECT l.loan_id, l.loan_date, b.full_name, CONCAT(b.phone_no, ' / ', b.email) AS contact,
               e.model, e.serial_no, li.loan_item_id, li.due_date, DATEDIFF(CURDATE(), li.due_date) AS days_overdue
        FROM loanitem li
        JOIN loan l ON li.loan_id = l.loan_id
        JOIN borrower b ON l.borrower_id = b.borrower_id
        JOIN equipment e ON li.equipment_id = e.equipment_id
        WHERE li.return_date IS NULL AND li.due_date < CURDATE()
        ORDER BY days_overdue DESC
    ");
    $overdueCount = $res->num_rows;
    if ($overdueCount === 0): ?>
        <div class="p-4 text-success fw-semibold"><i class="bi bi-check-circle me-2"></i>No overdue unreturned items currently.</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table mb-0" id="overdueTable">
            <thead><tr><th>Loan ID</th><th>Borrower</th><th>Contact</th><th>Model</th><th>Due Date</th><th>Days Overdue</th><th>Penalty</th><th class="text-center">Action</th></tr></thead>
            <tbody>
            <?php while ($r = $res->fetch_assoc()): ?>
                <tr>
                    <td class="fw-bold text-primary">#<?= $r['loan_id'] ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($r['full_name']) ?></td>
                    <td class="text-muted small"><?= htmlspecialchars($r['contact']) ?></td>
                    <td><?= htmlspecialchars($r['model']) ?></td>
                    <td><?= $r['due_date'] ?></td>
                    <td><span class="badge-soft badge-soft-red"><?= $r['days_overdue'] ?> days</span></td>
                    <td class="text-danger fw-bold">RM <?= number_format($r['days_overdue'] * 2, 2) ?></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#ovModal<?= $r['loan_item_id'] ?>"><i class="bi bi-eye me-1"></i>View</button>
                    </td>
                </tr>
                <div class="modal fade" id="ovModal<?= $r['loan_item_id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow rounded-4">
                            <div class="modal-header text-white bg-danger">
                                <h6 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle me-2"></i>Overdue Details — Loan #<?= $r['loan_id'] ?></h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4 small">
                                <div class="row g-2">
                                    <div class="col-5 text-muted fw-semibold">Borrower</div>
                                    <div class="col-7 fw-bold"><?= htmlspecialchars($r['full_name']) ?></div>
                                    <div class="col-5 text-muted fw-semibold">Contact</div>
                                    <div class="col-7"><?= htmlspecialchars($r['contact']) ?></div>
                                    <div class="col-5 text-muted fw-semibold">Equipment</div>
                                    <div class="col-7 fw-semibold"><?= htmlspecialchars($r['model']) ?> (<code><?= htmlspecialchars($r['serial_no']) ?></code>)</div>
                                    <div class="col-5 text-muted fw-semibold">Due Date</div>
                                    <div class="col-7"><?= $r['due_date'] ?></div>
                                    <div class="col-5 text-muted fw-semibold">Days Overdue</div>
                                    <div class="col-7 text-danger fw-bold"><?= $r['days_overdue'] ?> days</div>
                                    <div class="col-5 text-muted fw-semibold">Total Penalty</div>
                                    <div class="col-7 text-danger fw-bold fs-6">RM <?= number_format($r['days_overdue'] * 2, 2) ?></div>
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0">
                                <a href="?tab=loans" class="btn btn-primary btn-sm rounded-pill px-4">Go to Returns</a>
                                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-top bg-light d-flex justify-content-between align-items-center small text-muted">
        <span id="overdueCountLabel">Showing 1 – <?= $overdueCount ?> of <?= $overdueCount ?> records</span>
        <span>Page 1</span>
    </div>
    <?php endif; ?>
</div>

<!-- Quarterly Summary -->
<div class="panel-card">
    <div class="panel-header-navy"><span><i class="bi bi-calendar3 me-2"></i>Quarterly Loan Summary (2026)</span></div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Year</th><th>Quarter</th><th>Equipment Type</th><th>Borrower Type</th><th>Total Loans</th><th>Total Items Issued</th></tr></thead>
            <tbody>
            <?php
            $res = $conn->query("
                SELECT YEAR(l.loan_date) AS yr, CONCAT('Q', QUARTER(l.loan_date)) AS qtr,
                       et.type_name, b.borrower_type, COUNT(DISTINCT l.loan_id) AS total_loans, COUNT(li.loan_item_id) AS total_items
                FROM loan l
                JOIN borrower b ON l.borrower_id = b.borrower_id
                JOIN loanitem li ON l.loan_id = li.loan_id
                JOIN equipment e ON li.equipment_id = e.equipment_id
                JOIN equipmenttype et ON e.type_id = et.type_id
                WHERE l.loan_date >= '2026-01-01 00:00:00' AND l.loan_date < '2027-01-01 00:00:00'
                GROUP BY YEAR(l.loan_date), QUARTER(l.loan_date), et.type_name, b.borrower_type
                ORDER BY yr, qtr, et.type_name, b.borrower_type
            ");
            while ($r = $res->fetch_assoc()): ?>
                <tr>
                    <td><?= $r['yr'] ?></td>
                    <td><span class="badge-soft badge-soft-blue"><?= $r['qtr'] ?></span></td>
                    <td class="fw-semibold"><?= htmlspecialchars($r['type_name']) ?></td>
                    <td><?= htmlspecialchars($r['borrower_type']) ?></td>
                    <td class="fw-bold"><?= $r['total_loans'] ?></td>
                    <td><?= $r['total_items'] ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function filterOverdue() {
    const q = document.getElementById('overdueSearch').value.toLowerCase();
    const rows = document.querySelectorAll('#overdueTable tbody tr');
    let visible = 0;
    rows.forEach(row => {
        const match = row.innerText.toLowerCase().includes(q);
        row.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    const lbl = document.getElementById('overdueCountLabel');
    if (lbl) lbl.textContent = `Showing ${visible === 0 ? 0 : 1} – ${visible} of ${rows.length} records`;
}
</script>