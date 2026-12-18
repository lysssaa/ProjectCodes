<!-- 4 Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-blue">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-circle bg-ic-blue"><i class="bi bi-display"></i></div>
                <div>
                    <div class="stat-label">Total Equipment</div>
                    <div class="stat-value text-dark"><?= $totalEq ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-green">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-circle bg-ic-green"><i class="bi bi-check-lg"></i></div>
                <div>
                    <div class="stat-label">Available</div>
                    <div class="stat-value text-success"><?= $availEq ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-amber">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-circle bg-ic-amber"><i class="bi bi-clock-history"></i></div>
                <div>
                    <div class="stat-label">On Loan</div>
                    <div class="stat-value" style="color:#d97706;"><?= $onLoanEq ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-purple">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-circle bg-ic-purple"><i class="bi bi-wrench"></i></div>
                <div>
                    <div class="stat-label">Maintenance</div>
                    <div class="stat-value" style="color:#7c3aed;"><?= $maintEq ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- All Equipment Table -->
<div class="panel-card mb-4">
    <div class="panel-header-navy flex-wrap gap-2">
        <span><i class="bi bi-card-list me-2"></i>All Equipment Items</span>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <div class="position-relative">
                <i class="bi bi-search position-absolute text-white-50" style="left:12px; top:50%; transform:translateY(-50%); font-size:0.8rem;"></i>
                <input type="text" id="eqSearch" class="header-search" placeholder="Search equipment..." onkeyup="filterEquipment()">
            </div>
            <select id="eqTypeFilter" class="header-select" onchange="filterEquipment()">
                <option value="">All Types</option>
                <?php
                $types =$conn->query("SELECT type_name FROM equipmenttype ORDER BY type_name");
                while ($t =$types->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($t['type_name']) ?>"><?= htmlspecialchars($t['type_name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table mb-0" id="eqTable">
            <thead>
                <tr>
                    <th>ID</th><th>Serial No</th><th>Model</th><th>Type</th>
                    <th>Loan Days</th><th>Condition</th><th>Status</th><th>Borrower</th><th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $res =$conn->query("
                SELECT e.equipment_id, e.serial_no, e.model, et.type_name, et.standard_loan_days,
                       e.current_condition, e.availability_status, b.full_name AS current_borrower
                FROM equipment e
                JOIN equipmenttype et ON e.type_id = et.type_id
                LEFT JOIN loanitem li ON e.equipment_id = li.equipment_id AND li.return_date IS NULL
                LEFT JOIN loan l ON li.loan_id = l.loan_id
                LEFT JOIN borrower b ON l.borrower_id = b.borrower_id
                ORDER BY e.equipment_id ASC
            ");
            $rowCount = 0;
            while ($r = $res->fetch_assoc()):$rowCount++;
                $badge =$r['availability_status']==='Available'?'badge-soft-green':($r['availability_status']==='On Loan'?'badge-soft-blue':'badge-soft-amber');$condColor = ($r['current_condition']==='Damaged') ? 'text-danger' : (($r['current_condition']==='Fair') ? 'text-warning' : 'text-success');
            ?>
                <tr data-type="<?= htmlspecialchars($r['type_name']) ?>">
                    <td class="text-muted fw-semibold"><?= $r['equipment_id'] ?></td>
                    <td><code class="bg-light px-2 py-1 rounded text-dark"><?= htmlspecialchars($r['serial_no']) ?></code></td>
                    <td class="fw-semibold"><?= htmlspecialchars($r['model']) ?></td>
                    <td><?= htmlspecialchars($r['type_name']) ?></td>
                    <td><?= $r['standard_loan_days'] ?> days</td>
                    <td><i class="bi bi-circle-fill <?= $condColor ?> me-1" style="font-size:0.5rem;"></i><?= $r['current_condition'] ?></td>
                    <td><span class="badge-soft <?= $badge ?>"><?= $r['availability_status'] ?></span></td>
                    <td><?= $r['current_borrower'] ? htmlspecialchars($r['current_borrower']) : '<span class="text-muted">-</span>' ?></td>
                    <td class="text-center">
                        <a href="#auditLog" class="btn-action-icon bg-primary text-white me-1" title="View History"><i class="bi bi-eye-fill"></i></a>
                        <a href="?tab=loans" class="btn-action-icon bg-primary bg-opacity-75 text-white" title="Manage Loan"><i class="bi bi-pencil-fill"></i></a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-top bg-light d-flex justify-content-between align-items-center small text-muted">
        <span id="eqCountLabel">Showing <?= $rowCount === 0 ? 0 : 1 ?> – <?= $rowCount ?> of <?= $rowCount ?> items</span>
        <span>Page 1</span>
    </div>
</div>

<!-- Audit History -->
<div class="panel-card" id="auditLog">
    <div class="panel-header-navy"><span><i class="bi bi-clock-history me-2"></i>Equipment Audit History (equipment_hist Trigger Log)</span></div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Hist ID</th><th>Equipment</th><th>Prev Condition</th><th>Prev Status</th><th>Changed At</th></tr></thead>
            <tbody>
            <?php
            $res =$conn->query("SELECT h.hist_id, e.model, h.prev_condition, h.prev_status, h.changed_at FROM equipment_hist h JOIN equipment e ON h.equipment_id = e.equipment_id ORDER BY h.changed_at DESC, h.hist_id DESC");
            while ($r =$res->fetch_assoc()): ?>
                <tr>
                    <td class="fw-semibold text-muted">#<?= $r['hist_id'] ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($r['model']) ?></td>
                    <td><?= $r['prev_condition'] ?></td>
                    <td><span class="badge-soft badge-soft-amber"><?= $r['prev_status'] ?></span></td>
                    <td class="text-muted"><?= $r['changed_at'] ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function filterEquipment() {
    const q = document.getElementById('eqSearch').value.toLowerCase();
    const type = document.getElementById('eqTypeFilter').value;
    const rows = document.querySelectorAll('#eqTable tbody tr');
    let visible = 0;
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        const rowType = row.getAttribute('data-type');
        const match = text.includes(q) && (type === '' || rowType === type);
        row.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    document.getElementById('eqCountLabel').textContent = `Showing ${visible === 0 ? 0 : 1} – ${visible} of ${rows.length} items`;
}
</script>