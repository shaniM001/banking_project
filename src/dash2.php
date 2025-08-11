<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fund transfer logic same as before
$transfer_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['transfer'])) {
    $sender_acc_no = $_POST['sender_acc_no'] ?? '';
    $receiver_acc_no = $_POST['receiver_acc_no'] ?? '';
    $amount = floatval($_POST['amount'] ?? 0);
    $description = $_POST['description'] ?? 'Fund Transfer';
    $type = 'Transfer';

    if ($sender_acc_no == '' || $receiver_acc_no == '' || $amount <= 0) {
        $transfer_message = "Please fill all fields correctly.";
        $message_type = "error";
    } else {
        try {
            $pdo->beginTransaction();

            $stmtBal = $pdo->prepare("SELECT balance FROM account WHERE acc_id = ? AND user_id = ?");
            $stmtBal->execute([$sender_acc_no, $user_id]);
            $senderBalance = $stmtBal->fetchColumn();

            if ($senderBalance === false) {
                throw new Exception("Sender account not found or you don't own this account.");
            }
            if ($senderBalance < $amount) {
                throw new Exception("Insufficient balance.");
            }

            $stmtInsert = $pdo->prepare("INSERT INTO transaction (sender_acc_no, receiver_acc_no, amount, type, description, trans_date) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmtInsert->execute([$sender_acc_no, $receiver_acc_no, $amount, $type, $description]);

            $stmtUpdateSender = $pdo->prepare("UPDATE account SET balance = balance - ? WHERE acc_id = ?");
            $stmtUpdateSender->execute([$amount, $sender_acc_no]);

            $stmtUpdateReceiver = $pdo->prepare("UPDATE account SET balance = balance + ? WHERE acc_id = ?");
            $stmtUpdateReceiver->execute([$amount, $receiver_acc_no]);

            $pdo->commit();

            $transfer_message = "Transfer successful!";
            $message_type = "success";
        } catch (Exception $e) {
            $pdo->rollBack();
            $transfer_message = "Transfer failed: " . $e->getMessage();
            $message_type = "error";
        }
    }
}

$stmtUser = $pdo->prepare("SELECT f_name FROM user WHERE user_id = ?");
$stmtUser->execute([$user_id]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);
$user_name = $user ? $user['f_name'] : "User";

$stmtAcc = $pdo->prepare("SELECT acc_id, type, balance, opened_date FROM account WHERE user_id = ?");
$stmtAcc->execute([$user_id]);
$accounts = $stmtAcc->fetchAll(PDO::FETCH_ASSOC);

$account_ids = array_column($accounts, 'acc_id');
$transactions = [];
if (count($account_ids) > 0) {
    $placeholders = implode(',', array_fill(0, count($account_ids), '?'));
    $sql = "SELECT * FROM transaction WHERE sender_acc_no IN ($placeholders) OR receiver_acc_no IN ($placeholders) ORDER BY trans_date DESC LIMIT 10";
    $stmtTrans = $pdo->prepare($sql);
    $stmtTrans->execute(array_merge($account_ids, $account_ids));
    $transactions = $stmtTrans->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>SanasaBank Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen font-sans">

<div class="max-w-6xl mx-auto p-6">

  <header class="mb-8 flex justify-between items-center">
    <h1 class="text-3xl font-bold text-blue-700">Welcome, <?=htmlspecialchars($user_name)?></h1>
    <a href="logout.php" class="text-red-600 hover:underline font-semibold">Logout</a>
  </header>

  <section class="mb-10">
    <h2 class="text-xl font-semibold mb-4 text-gray-700">Your Accounts</h2>
    <?php if (empty($accounts)): ?>
      <p class="text-gray-500">No accounts found.</p>
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($accounts as $acc): ?>
          <div class="bg-white rounded-lg shadow p-5">
            <p class="text-sm text-gray-500">Account ID</p>
            <p class="text-lg font-medium text-blue-700 mb-2"><?=htmlspecialchars($acc['acc_id'])?></p>

            <p class="text-sm text-gray-500">Type</p>
            <p class="text-md mb-2"><?=htmlspecialchars($acc['type'])?></p>

            <p class="text-sm text-gray-500">Balance</p>
            <p class="text-xl font-semibold text-green-600">Rs. <?=number_format($acc['balance'], 2)?></p>

            <p class="text-sm text-gray-400 mt-3">Opened: <?=htmlspecialchars($acc['opened_date'])?></p>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <section class="mb-12">
    <h2 class="text-xl font-semibold mb-4 text-gray-700">Make a Transfer</h2>
    <form method="post" class="bg-white p-6 rounded-lg shadow max-w-md">
      <input type="hidden" name="transfer" value="1">
      <?php if ($transfer_message): ?>
        <div class="<?= $message_type === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?> p-3 mb-4 rounded">
          <?=htmlspecialchars($transfer_message)?>
        </div>
      <?php endif; ?>

      <label for="sender_acc_no" class="block mb-1 font-semibold text-gray-600">From Account:</label>
      <select id="sender_acc_no" name="sender_acc_no" required class="w-full p-2 border border-gray-300 rounded mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <option value="">Select Account</option>
        <?php foreach ($accounts as $acc): ?>
          <option value="<?=htmlspecialchars($acc['acc_id'])?>">
            <?=htmlspecialchars($acc['acc_id'] . " (" . $acc['type'] . ") - Rs. " . number_format($acc['balance'], 2))?>
          </option>
        <?php endforeach; ?>
      </select>

      <label for="receiver_acc_no" class="block mb-1 font-semibold text-gray-600">To Account Number:</label>
      <input type="text" id="receiver_acc_no" name="receiver_acc_no" placeholder="Receiver Account Number" required
        class="w-full p-2 border border-gray-300 rounded mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400" />

      <label for="amount" class="block mb-1 font-semibold text-gray-600">Amount (Rs.):</label>
      <input type="number" id="amount" name="amount" min="1" step="0.01" placeholder="Amount" required
        class="w-full p-2 border border-gray-300 rounded mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400" />

      <label for="description" class="block mb-1 font-semibold text-gray-600">Description:</label>
      <textarea id="description" name="description" rows="2" placeholder="Transfer description (optional)"
        class="w-full p-2 border border-gray-300 rounded mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400"></textarea>

      <button type="submit" class="w-full bg-blue-600 text-white p-3 rounded hover:bg-blue-700 transition">
        Transfer
      </button>
    </form>
  </section>

  <section>
    <h2 class="text-xl font-semibold mb-4 text-gray-700">Recent Transactions</h2>
    <?php if (empty($transactions)): ?>
      <p class="text-gray-500">No recent transactions.</p>
    <?php else: ?>
      <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full text-left text-gray-700 border-collapse">
          <thead class="bg-gray-200">
            <tr>
              <th class="p-3 border border-gray-300">Date</th>
              <th class="p-3 border border-gray-300">Description</th>
              <th class="p-3 border border-gray-300">Amount (Rs.)</th>
              <th class="p-3 border border-gray-300">Type</th>
              <th class="p-3 border border-gray-300">Sender Acc</th>
              <th class="p-3 border border-gray-300">Receiver Acc</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($transactions as $tx): ?>
              <tr class="border-t border-gray-300 hover:bg-gray-50">
                <td class="p-3 border border-gray-300"><?=htmlspecialchars($tx['trans_date'])?></td>
                <td class="p-3 border border-gray-300"><?=htmlspecialchars($tx['description'])?></td>
                <td class="p-3 border border-gray-300"><?=number_format($tx['amount'], 2)?></td>
                <td class="p-3 border border-gray-300"><?=htmlspecialchars($tx['type'])?></td>
                <td class="p-3 border border-gray-300"><?=htmlspecialchars($tx['sender_acc_no'])?></td>
                <td class="p-3 border border-gray-300"><?=htmlspecialchars($tx['receiver_acc_no'])?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

</div>

</body>
</html>
