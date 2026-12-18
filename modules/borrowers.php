<?php
$totalBorrowers = (int)$conn->query("SELECT COUNT(*) c FROM borrower")->fetch_assoc()['c'];
$studentCount   = (int)$conn->query("SELECT COUNT(*) c FROM borrower WHERE borrower_type='Student'")->fetch_assoc()['c'];
$staffCount     = (int)$conn->query("SELECT COUNT(*) c FROM borrower WHERE borrower_type='Staff'")->fetch_assoc()['c'];
$studentPct     = $totalBorrowers > 0 ? round(($studentCount / $totalBorrowers) * 100) : 0;
?>

<!-- Registered Borrowers Table -->
<div class="panel-card mb-4">
    <div class="panel-header-navy flex-wrap gap-2">
        <span><i class="bi bi-people-fill me-2"></i>Registered Borrowers</span>
        <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#addBorrowerModal">
            <i class="bi bi-plus-lg me-1"></i> Add Borrower
        </button>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>ID</th><th>Matric/Staff No</th><th>Full Name</th><th>Type</th><th>Email</th><th>Phone</th><th class="text-center">Action</th></tr></thead>
            <tbody>
            <?php
            $res = $conn->query("SELECT * FROM borrower ORDER BY borrower_id ASC");
            $bRowCount = $res->num_rows;
            while ($r = $res->fetch_assoc()):
                $isStaff = ($r['borrower_type'] === 'Staff');
            ?>
                <tr>
                    <td class="text-muted fw-semibold"><?= $r['borrower_id'] ?></td>
                    <td><code class="bg-light px-2 py-1 rounded text-dark"><?= htmlspecialchars($r['matric_staff_no']) ?></code></td>
                    <td class="fw-semibold"><?= htmlspecialchars($r['full_name']) ?></td>
                    <td>
                        <span class="badge-soft" style="<?= $isStaff ? 'background:#ede9fe; color:#6d28d9;' : 'background:#dbeafe; color:#1d4ed8;' ?>">
                            <i class="bi <?= $isStaff ? 'bi-briefcase-fill' : 'bi-mortarboard-fill' ?>"></i>
                            <?= htmlspecialchars($r['borrower_type']) ?>
                        </span>
                    </td>
                    <td class="text-muted"><i class="bi bi-envelope-fill text-primary opacity-75 me-1"></i><?= htmlspecialchars($r['email']) ?></td>
                    <td><i class="bi bi-telephone-fill text-secondary me-1"></i><?= htmlspecialchars($r['phone_no']) ?></td>
                    <td class="text-center text-nowrap">
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1 fw-semibold" data-bs-toggle="modal" data-bs-target="#bView<?= $r['borrower_id'] ?>"><i class="bi bi-eye me-1"></i>View</button>
                        <a href="?tab=loans" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold"><i class="bi bi-pencil-square me-1"></i>Loans</a>
                    </td>
                </tr>
                <div class="modal fade" id="bView<?= $r['borrower_id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow rounded-4">
                            <div class="modal-header text-white" style="background: linear-gradient(90deg, #0f2952, #163b73);">
                                <h6 class="modal-title fw-bold"><i class="bi bi-person-badge me-2"></i><?= htmlspecialchars($r['full_name']) ?></h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4 small">
                                <div class="row g-2">
                                    <div class="col-5 text-muted fw-semibold">Matric / Staff No</div>
                                    <div class="col-7 fw-bold"><code><?= htmlspecialchars($r['matric_staff_no']) ?></code></div>
                                    <div class="col-5 text-muted fw-semibold">Type</div>
                                    <div class="col-7"><?= htmlspecialchars($r['borrower_type']) ?></div>
                                    <div class="col-5 text-muted fw-semibold">Email</div>
                                    <div class="col-7"><?= htmlspecialchars($r['email']) ?></div>
                                    <div class="col-5 text-muted fw-semibold">Phone</div>
                                    <div class="col-7"><?= htmlspecialchars($r['phone_no']) ?></div>
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0">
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
        <span>Showing <?= $bRowCount === 0 ? 0 : 1 ?> – <?= $bRowCount ?> of <?= $bRowCount ?> records</span>
        <span>Page 1</span>
    </div>
</div>

<!-- Bottom Row: Borrower Statistics & Officers List -->
<div class="row g-3">
    <div class="col-lg-5">
        <div class="panel-card">
            <div class="panel-header-navy"><span><i class="bi bi-bar-chart-fill me-2"></i>Borrower Statistics</span></div>
            <div class="p-4 d-flex align-items-center justify-content-between gap-3">
                <div class="donut-wrap">
                    <canvas id="borrowerDonutChart"></canvas>
                    <div class="donut-center">
                        <span class="donut-pct"><?= $studentPct ?>%</span>
                        <span class="donut-sub">Students</span>
                    </div>
                </div>
                <div class="flex-grow-1 small">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span><i class="bi bi-circle-fill text-primary me-2"></i>Students</span>
                        <span class="fw-bold"><?= $studentCount ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                        <span><i class="bi bi-circle-fill me-2" style="color:#7c3aed;"></i>Staff</span>
                        <span class="fw-bold"><?= $staffCount ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center fw-bold">
                        <span><i class="bi bi-people-fill text-dark me-2"></i>Total Borrowers</span>
                        <span class="fs-6"><?= $totalBorrowers ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="panel-card">
            <div class="panel-header-navy"><span><i class="bi bi-shield-check me-2"></i>Officers List</span></div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>ID</th><th>Name</th><th>Department</th><th>Contact Ext</th><th class="text-center">Action</th></tr></thead>
                    <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM officer ORDER BY officer_id ASC");
                    while ($r = $res->fetch_assoc()): ?>
                        <tr>
                            <td class="text-muted fw-semibold"><?= $r['officer_id'] ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($r['officer_name']) ?></td>
                            <td><?= htmlspecialchars($r['department']) ?></td>
                            <td><?= htmlspecialchars($r['contact_ext']) ?></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#oView<?= $r['officer_id'] ?>"><i class="bi bi-eye me-1"></i>View</button>
                            </td>
                        </tr>
                        <div class="modal fade" id="oView<?= $r['officer_id'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <div class="modal-header text-white" style="background: linear-gradient(90deg, #0f2952, #163b73);">
                                        <h6 class="modal-title fw-bold"><i class="bi bi-shield-check me-2"></i><?= htmlspecialchars($r['officer_name']) ?></h6>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4 small">
                                        <div class="row g-2">
                                            <div class="col-5 text-muted fw-semibold">Staff No</div>
                                            <div class="col-7"><code><?= htmlspecialchars($r['staff_no']) ?></code></div>
                                            <div class="col-5 text-muted fw-semibold">Department</div>
                                            <div class="col-7"><?= htmlspecialchars($r['department']) ?></div>
                                            <div class="col-5 text-muted fw-semibold">Contact Ext</div>
                                            <div class="col-7"><?= htmlspecialchars($r['contact_ext']) ?></div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 pt-0">
                                        <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Borrower Modal -->
<div class="modal fade" id="addBorrowerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST">
                <input type="hidden" name="action" value="add_borrower">
                <div class="modal-header text-white" style="background: linear-gradient(90deg, #0f2952, #163b73);">
                    <h6 class="modal-title fw-bold"><i class="bi bi-person-plus-fill me-2"></i>Add New Borrower</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Matric / Staff No</label>
                        <input type="text" name="matric_staff_no" class="form-control rounded-3" placeholder="e.g., 109450 or STF401" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Full Name</label>
                        <input type="text" name="full_name" class="form-control rounded-3" placeholder="e.g., Nur Aisyah" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Borrower Type</label>
                        <select name="borrower_type" class="form-select rounded-3" required>
                            <option value="Student">Student</option>
                            <option value="Staff">Staff</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control rounded-3" placeholder="e.g., aisyah@unimas.my" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Phone No</label>
                        <input type="text" name="phone_no" class="form-control rounded-3" placeholder="e.g., 012-3456789" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Save Borrower</button>
                </div>
            </form>
        </div>
    </div>
</div>
```[cite: 45]