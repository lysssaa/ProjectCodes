<form method="POST" id="newLoanForm">
    <input type="hidden" name="action" value="new_loan">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="panel-card">
                <div class="panel-header-navy">
                    <span><i class="bi bi-plus-circle-fill me-2"></i>Create New Multi-Item Loan</span>
                </div>
                <div class="p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark"><i class="bi bi-people-fill text-primary me-1"></i> Borrower</label>
                            <select name="borrower_id" class="form-select rounded-3" required>
                                <?php
                                $res =$conn->query("SELECT borrower_id, full_name, borrower_type FROM borrower ORDER BY borrower_id");
                                while ($b =$res->fetch_assoc()): ?>
                                    <option value="<?= $b['borrower_id'] ?>"><?= htmlspecialchars($b['full_name']) ?> (<?=$b['borrower_type'] ?>)</option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-dark"><i class="bi bi-person-badge-fill text-primary me-1"></i> Duty Officer</label>
                            <select name="officer_id" class="form-select rounded-3" required>
                                <?php
                                $res =$conn->query("SELECT officer_id, officer_name, department FROM officer ORDER BY officer_id");
                                while ($o =$res->fetch_assoc()): ?>
                                    <option value="<?= $o['officer_id'] ?>"><?= htmlspecialchars($o['officer_name']) ?> - <?= htmlspecialchars($o['department']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-dark mb-2"><i class="bi bi-display text-primary me-1"></i> Select Available Equipment</label>
                        <?php
                        $res =$conn->query("SELECT e.equipment_id, e.serial_no, e.model, et.type_name, et.standard_loan_days FROM equipment e JOIN equipmenttype et ON e.type_id = et.type_id WHERE e.availability_status = 'Available' ORDER BY e.equipment_id ASC");
                        if ($res->num_rows === 0): ?>
                            <div class="alert alert-warning rounded-3 mb-0">No equipment is currently available for loan.</div>
                        <?php else: while ($eq =$res->fetch_assoc()):
                            $tLower = strtolower($eq['type_name']);
                            $icon = strpos($tLower, 'proj') !== false ? 'bi-projector' : (strpos($tLower, 'cam') !== false ? 'bi-camera' : (strpos($tLower, 'aud') !== false ? 'bi-mic' : 'bi-box-seam'));
                        ?>
                            <label class="equip-check-card d-flex align-items-center justify-content-between w-100" for="eq<?= $eq['equipment_id'] ?>">
                                <div class="d-flex align-items-center gap-3">
                                    <input class="form-check-input mt-0 eq-checkbox" type="checkbox" name="equipment_ids[]" value="<?= $eq['equipment_id'] ?>" id="eq<?= $eq['equipment_id'] ?>" data-days="<?= (int)$eq['standard_loan_days'] ?>" onchange="updateLoanSummary()">
                                    <div class="rounded-3 bg-light border d-flex align-items-center justify-content-center" style="width:44px; height:44px; font-size:1.3rem; color:#0f2952;">
                                        <i class="bi <?= $icon ?>"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($eq['model']) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($eq['type_name']) ?> &bull; <code><?= htmlspecialchars($eq['serial_no']) ?></code></small>
                                    </div>
                                </div>
                                <span class="badge-soft badge-soft-green"><i class="bi bi-circle-fill" style="font-size:0.4rem;"></i><?= $eq['standard_loan_days'] ?> days loan</span>
                            </label>
                        <?php endwhile; endif; ?>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small text-dark"><i class="bi bi-chat-left-text text-primary me-1"></i> Remarks (Optional)</label>
                        <input type="text" name="remarks" class="form-control rounded-3" placeholder="e.g., Faculty seminar presentation">
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <button type="reset" class="btn btn-outline-secondary rounded-pill px-4" onclick="setTimeout(updateLoanSummary, 50)"><i class="bi bi-arrow-counterclockwise me-1"></i> Reset</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold"><i class="bi bi-send-fill me-1"></i> Submit Loan</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="panel-card mb-3" style="height:auto;">
                <div class="p-3 border-bottom d-flex align-items-center gap-2 bg-light">
                    <span class="badge bg-primary rounded-circle p-2"><i class="bi bi-info-lg"></i></span>
                    <h6 class="fw-bold mb-0 text-dark">Loan Summary</h6>
                </div>
                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <span class="text-muted small fw-semibold"><i class="bi bi-box-seam me-2"></i>Items Selected</span>
                        <span class="fs-5 fw-bold text-primary" id="summaryCount">0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <span class="text-muted small fw-semibold"><i class="bi bi-calendar-event me-2"></i>Earliest Due Date</span>
                        <div class="text-end">
                            <div class="fw-bold text-dark small" id="summaryDue">-</div>
                            <small class="text-muted" id="summaryDays"></small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small fw-semibold"><i class="bi bi-shield-check me-2"></i>Initial Status</span>
                        <span class="badge-soft badge-soft-blue">On Loan</span>
                    </div>
                </div>
            </div>

            <div class="panel-card" style="height:auto; background: linear-gradient(135deg, #f0f7ff 0%, #e0eeff 100%); border-color:#bfdbfe;">
                <div class="p-4">
                    <h6 class="fw-bold mb-3" style="color:#0f2952;"><i class="bi bi-megaphone-fill text-primary me-2"></i>Important Notes</h6>
                    <ul class="list-unstyled small text-secondary mb-0 d-flex flex-column gap-2">
                        <li class="d-flex gap-2"><i class="bi bi-check-circle-fill text-success flex-shrink-0 mt-1"></i><span>Ensure all selected equipment are available before submission.</span></li>
                        <li class="d-flex gap-2"><i class="bi bi-check-circle-fill text-success flex-shrink-0 mt-1"></i><span>Items within the same loan can be returned separately.</span></li>
                        <li class="d-flex gap-2"><i class="bi bi-check-circle-fill text-success flex-shrink-0 mt-1"></i><span>Late return may incur penalties (RM 2.00/day).</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
function updateLoanSummary() {
    const checked = document.querySelectorAll('.eq-checkbox:checked');
    document.getElementById('summaryCount').textContent = checked.length;
    if (checked.length === 0) {
        document.getElementById('summaryDue').textContent = '-';
        document.getElementById('summaryDays').textContent = '';
        return;
    }
    let minDays = Infinity;
    checked.forEach(cb => {
        const d = parseInt(cb.getAttribute('data-days'), 10);
        if (d < minDays) minDays = d;
    });
    const due = new Date();
    due.setDate(due.getDate() + minDays);
    document.getElementById('summaryDue').textContent = due.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
    document.getElementById('summaryDays').textContent = `(${minDays} days)`;
}
</script>