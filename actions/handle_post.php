<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    // 1. Create Multi-Item Loan
    if ($_POST['action'] === 'new_loan') {
        $b_id = (int)$_POST['borrower_id'];
        $o_id = (int)$_POST['officer_id'];
        $remarks = trim($_POST['remarks'] ?? '') ?: null;
        $eq_ids = $_POST['equipment_ids'] ?? [];

        if (empty($eq_ids)) {
            $msg = "Please select at least one available equipment item.";
            $msgType = "danger";
        } else {
            $conn->begin_transaction();
            try {
                $stmt = $conn->prepare("INSERT INTO loan (borrower_id, officer_id, loan_date, remarks) VALUES (?, ?, NOW(), ?)");
                $stmt->bind_param("iis", $b_id, $o_id, $remarks);
                $stmt->execute();
                $new_loan_id = $conn->insert_id;

                foreach ($eq_ids as $eq_id) {
                    $eq_id = (int)$eq_id;
                    $q = $conn->prepare("SELECT e.availability_status, et.standard_loan_days FROM equipment e JOIN equipmenttype et ON e.type_id = et.type_id WHERE e.equipment_id = ? FOR UPDATE");
                    $q->bind_param("i", $eq_id);
                    $q->execute();
                    $eq = $q->get_result()->fetch_assoc();

                    if (!$eq || $eq['availability_status'] !== 'Available') {
                        throw new Exception("Equipment ID $eq_id is not available.");
                    }

                    $due = date('Y-m-d', strtotime("+{$eq['standard_loan_days']} days"));
                    $ins = $conn->prepare("INSERT INTO loanitem (loan_id, equipment_id, due_date, return_date, return_condition) VALUES (?, ?, ?, NULL, NULL)");
                    $ins->bind_param("iis", $new_loan_id, $eq_id, $due);
                    $ins->execute();

                    $upd = $conn->prepare("UPDATE equipment SET availability_status = 'On Loan' WHERE equipment_id = ?");
                    $upd->bind_param("i", $eq_id);
                    $upd->execute();
                }
                $conn->commit();
                $msg = "Multi-item loan (#$new_loan_id) created successfully!";
            } catch (Exception $e) {
                $conn->rollback();
                $msg = "Transaction rolled back: " . $e->getMessage();
                $msgType = "danger";
            }
        }
    }

    // 2. Partial / Individual Return
    if ($_POST['action'] === 'return_item') {
        $li_id = (int)$_POST['loan_item_id'];
        $cond  = $_POST['return_condition'];
        $new_status = ($cond === 'Damaged') ? 'Maintenance' : 'Available';

        $conn->begin_transaction();
        try {
            $q = $conn->prepare("SELECT equipment_id, return_date FROM loanitem WHERE loan_item_id = ? FOR UPDATE");
            $q->bind_param("i", $li_id);
            $q->execute();
            $item = $q->get_result()->fetch_assoc();

            if (!$item || $item['return_date'] !== null) {
                throw new Exception("Item not found or already returned.");
            }

            $u1 = $conn->prepare("UPDATE loanitem SET return_date = NOW(), return_condition = ? WHERE loan_item_id = ?");
            $u1->bind_param("si", $cond, $li_id);
            $u1->execute();

            $u2 = $conn->prepare("UPDATE equipment SET availability_status = ?, current_condition = ? WHERE equipment_id = ?");
            $u2->bind_param("ssi", $new_status, $cond, $item['equipment_id']);
            $u2->execute();

            $conn->commit();
            $msg = "Item returned successfully! Condition: $cond | Status: $new_status";
        } catch (Exception $e) {
            $conn->rollback();
            $msg = "Error: " . $e->getMessage();
            $msgType = "danger";
        }
    }

    // 3. Add New Borrower
    if ($_POST['action'] === 'add_borrower') {
        $matric = trim($_POST['matric_staff_no']);
        $name   = trim($_POST['full_name']);
        $type   = $_POST['borrower_type'];
        $email  = trim($_POST['email']);
        $phone  = trim($_POST['phone_no']);

        $stmt = $conn->prepare("INSERT INTO borrower (matric_staff_no, full_name, borrower_type, email, phone_no) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $matric, $name, $type, $email, $phone);
        if ($stmt->execute()) {
            $msg = "New borrower ($name) added successfully!";
        } else {
            $msg = "Error adding borrower: " . $conn->error;
            $msgType = "danger";
        }
    }
}