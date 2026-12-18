<?php
$totalLoans      = (int)$conn->query("SELECT COUNT(*) c FROM loan")->fetch_assoc()['c'];
$activeItems     = (int)$conn->query("SELECT COUNT(*) c FROM loanitem WHERE return_date IS NULL")->fetch_assoc()['c'];
$overdueItemsCnt = (int)$conn->query("SELECT COUNT(*) c FROM loanitem WHERE return_date IS NULL AND due_date < CURDATE()")->fetch_assoc()['c'];
$returnedMonth   = (int)$conn->query("SELECT COUNT(*) c FROM loanitem WHERE return_date IS NOT NULL AND DATE_FORMAT(return_date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')")->fetch_assoc()['c'];
?>

<!-- 4 Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-blue">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-circle bg-ic-blue"><i class="bi bi-journal-text"></i></div>
                <div>
                    <div class="stat-label">Total Loans</div>
                    <div class="stat-value text-dark"><?= $totalLoans ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-green">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-circle bg-ic-green"><i class="bi bi-check-lg"></i></div>
                <div>
                    <div class="stat-label">Active Loans</div>
                    <div class="stat-value text-success"><?= $activeItems ?></div>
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
                    <div class="stat-value" style="color:#d97706;"><?= $overdueItemsCnt ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-purple">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-circle bg-ic-purple"><i class="bi bi-calendar-check"></i></div>
                <div>
                    <div class="stat-label">Returned This Month</div>
                    <div class="stat-value" style="color:#7c3aed;"><?= $returnedMonth ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loan Records Table -->
<div class="panel-card">
    <div class="panel-header-navy flex-wrap gap-2">
        <span><i class="bi bi-receipt me-2"></i>Loan Records & Partial Returns</span>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <div class="position-relative">
                <i class="bi bi-search position-absolute text-white-50" style="left:12px; top:50%; transform:translateY(-50%); font-size:0.8rem;"></i>
                <input type="text" id="loanSearch" class="header-search" placeholder="Search by borrower or equipment..." onkeyup="filterLoans()">
            </div>
            <select id="loanStatusFilter" class="header-select" onchange="filterLoans()">
                <option value="">All Status</option>
                <option value="Active">Active</option>
                <option value="Overdue">Overdue</option>
                <option value="Returned">Returned</option>
            </select>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table mb-0" id="loansTable">
            <thead>
                <tr>
                    <th>Loan ID</th><th>Item ID</th><th>Borrower</th><th>Officer</th>
                    <th>Equipment</th><th>Due Date</th><th>Status</th><th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $res = $conn->query("
                SELECT l.loan_id, l.loan_date, l.remarks, li.loan_item_id, b.full_name,
                       o.officer_name, e.model, e.serial_no, li.due_date, li.return_date, li.return_condition
                FROM loan l
                JOIN borrower b ON l.borrower_id = b.borrower_id
                JOIN officer o ON l.officer_id = o.officer_id
                JOIN loanitem li ON l.loan_id = li.loan_id
                JOIN equipment e ON li.equipment_id = e.equipment_id
                ORDER BY l.loan_id DESC, li.loan_item_id ASC
            ");
            $loanCount = 0;
            while ($r = $res->fetch_assoc()):
                $loanCount++;
                $isReturned = !empty($r['return_date']);
                $isOverdue  = (!$isReturned && $r['due_date'] < date('Y-m-d'));
                $statusKey  = $isReturned ? 'Returned' : ($isOverdue ? 'Overdue' : 'Active');
            ?>
                <tr data-status="<?= $statusKey ?>">
                    <td class="fw-bold text-primary">#<?= $r['loan_id'] ?></td>
                    <td class="text-muted"><?= $r['loan_item_id'] ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($r['full_name']) ?></td>
                    <td><?= htmlspecialchars($r['officer_name']) ?></td>
                    <td><?= htmlspecialchars($r['model']) ?></td>
                    <td><?= $r['due_date'] ?></td>
                    <td>
                        <?php if ($isReturned): ?>
                            <span class="badge-soft badge-soft-green"><i class="bi bi-circle-fill" style="font-size:0.45rem;"></i>Returned (<?= htmlspecialchars($r['return_condition']) ?>)</span>
                        <?php elseif ($isOverdue): ?>
                            <span class="badge-soft badge-soft-red"><i class="bi bi-circle-fill" style="font-size:0.45rem;"></i>Overdue</span>
                        <?php else: ?>
                            <span class="badge-soft badge-soft-blue"><i class="bi bi-circle-fill" style="font-size:0.45rem;"></i>Active</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center text-nowrap">
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1 fw-semibold" data-bs-toggle="modal" data-bs-target="#viewModal<?= $r['loan_item_id'] ?>">
                            <i class="bi bi-eye me-1"></i>View
                        </button>
                        <?php if (!$isReturned): ?>
                            <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#returnModal<?= $r['loan_item_id'] ?>">
                                <i class="bi bi-arrow-return-left me-1"></i>Return
                            </button>
                        <?php endif; ?>
                    </td>
                </tr>

                <!-- View Modal -->
                <div class="modal fade" id="viewModal<?= $r['loan_item_id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow rounded-4">
                            <div class="modal-header text-white" style="background: linear-gradient(90deg, #0f2952, #163b73);">
                                <h6 class="modal-title fw-bold"><i class="bi bi-info-circle me-2"></i>Loan #<?= $r['loan_id'] ?> Details (Item #<?= $r['loan_item_id'] ?>)</h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4 small">
                                <div class="row g-2">
                                    <div class="col-5 text-muted fw-semibold">Borrower</div>
                                    <div class="col-7 fw-bold"><?= htmlspecialchars($r['full_name']) ?></div>
                                    <div class="col-5 text-muted fw-semibold">Officer</div>
                                    <div class="col-7"><?= htmlspecialchars($r['officer_name']) ?></div>
                                    <div class="col-5 text-muted fw-semibold">Equipment</div>
                                    <div class="col-7 fw-semibold"><?= htmlspecialchars($r['model']) ?> (<code><?= htmlspecialchars($r['serial_no']) ?></code>)</div>
                                    <div class="col-5 text-muted fw-semibold">Loan Date</div>
                                    <div class="col-7"><?= $r['loan_date'] ?></div>
                                    <div class="col-5 text-muted fw-semibold">Due Date</div>
                                    <div class="col-7"><?= $r['due_date'] ?></div>
                                    <div class="col-5 text-muted fw-semibold">Return Date</div>
                                    <div class="col-7"><?= $r['return_date'] ?: '<span class="text-muted">Not returned yet</span>' ?></div>
                                    <div class="col-5 text-muted fw-semibold">Remarks</div>
                                    <div class="col-7"><?= $r['remarks'] ? htmlspecialchars($r['remarks']) : '-' ?></div>
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0">
                                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!$isReturned): ?>
                <!-- Return Modal -->
                <div class="modal fade" id="returnModal<?= $r['loan_item_id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow rounded-4">
                            <form method="POST">
                                <input type="hidden" name="action" value="return_item">
                                <input type="hidden" name="loan_item_id" value="<?= $r['loan_item_id'] ?>">
                                <div class="modal-header text-white bg-primary">
                                    <h6 class="modal-title fw-bold"><i class="bi bi-arrow-return-left me-2"></i>Process Return — Loan #<?= $r['loan_id'] ?></h6>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <p class="small text-muted mb-3">Returning <strong><?= htmlspecialchars($r['model']) ?></strong> borrowed by <strong><?= htmlspecialchars($r['full_name']) ?></strong>.</p>
                                    <label class="form-label fw-semibold small">Return Condition</label>
                                    <select name="return_condition" class="form-select rounded-3" required>
                                        <option value="Excellent">Excellent</option>
                                        <option value="Good" selected>Good</option>
                                        <option value="Fair">Fair</option>
                                        <option value="Damaged">Damaged (Moves to Maintenance)</option>
                                    </select>
                                </div>
                                <div class="modal-footer border-0 pt-0">
                                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">Confirm Return</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-top bg-light d-flex justify-content-between align-items-center small text-muted">
        <span id="loanCountLabel">Showing <?= $loanCount === 0 ? 0 : 1 ?> – <?= $loanCount ?> of <?= $loanCount ?> records</span>
        <span>Page 1</span>
    </div>
</div>

<script>
function filterLoans() {
    const q = document.getElementById('loanSearch').value.toLowerCase();
    const status = document.getElementById('loanStatusFilter').value;
    const rows = document.querySelectorAll('#loansTable tbody tr');
    let visible = 0;
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        const rowStatus = row.getAttribute('data-status');
        const match = text.includes(q) && (status === '' || rowStatus === status);
        row.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    document.getElementById('loanCountLabel').textContent = `Showing ${visible === 0 ? 0 : 1} – ${visible} of ${rows.length} records`;
}
</script>