<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $sender_acc_no = $_POST['sender_acc_no'] ?? '';
    $receiver_acc_no = $_POST['receiver_acc_no'] ?? '';
    $amount = floatval($_POST['amount'] ?? 0);
    $description = $_POST['description'] ?? 'Fund Transfer';
    $type = 'Transfer';

    if (empty($sender_acc_no) || empty($receiver_acc_no) || $amount <= 0) {
        die("Invalid input data.");
    }

    try {
        $pdo->beginTransaction();

        // 1. Check sender balance
        $stmtBal = $pdo->prepare("SELECT balance FROM account WHERE acc_id = ?");
        $stmtBal->execute([$sender_acc_no]);
        $senderBalance = $stmtBal->fetchColumn();

        if ($senderBalance === false) {
            throw new Exception("Sender account not found.");
        }
        if ($senderBalance < $amount) {
            throw new Exception("Insufficient balance.");
        }

        // 2. Insert transaction
        $stmtInsert = $pdo->prepare("INSERT INTO transaction (sender_acc_no, receiver_acc_no, amount, type, description, trans_date) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmtInsert->execute([$sender_acc_no, $receiver_acc_no, $amount, $type, $description]);

        // 3. Update sender balance
        $stmtUpdateSender = $pdo->prepare("UPDATE account SET balance = balance - ? WHERE acc_id = ?");
        $stmtUpdateSender->execute([$amount, $sender_acc_no]);

        // 4. Update receiver balance
        $stmtUpdateReceiver = $pdo->prepare("UPDATE account SET balance = balance + ? WHERE acc_id = ?");
        $stmtUpdateReceiver->execute([$amount, $receiver_acc_no]);

        $pdo->commit();

        echo "Transfer successful!";
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Transfer failed: " . $e->getMessage();
    }
} else {
    echo "Invalid request method.";
}
?>
