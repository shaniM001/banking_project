<?php
include 'db.php'; // PDO connection ($pdo) 

function generateAccID($pdo) {
    do {
        $num = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $acc_id = "SAN" . $num;

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM account WHERE acc_id = ?");
        $stmt->execute([$acc_id]);
        $count = $stmt->fetchColumn();

    } while ($count > 0);

    return $acc_id;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Basic validation same as before...

    $required = ['fname', 'lname', 'email', 'password', 'confirm_password', 'contact', 'role'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            die("Error: '$field' is required.");
        }
    }

    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $contact = trim($_POST['contact']);
    $role = trim($_POST['role']);

    if ($password !== $confirm_password) {
        die("Passwords do not match.");
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $address = isset($_POST['address']) ? trim($_POST['address']) : null;
    $nic = isset($_POST['nic']) ? trim($_POST['nic']) : null;
    $gender = isset($_POST['gender']) ? trim($_POST['gender']) : null;

    $dob = null;
    if (!empty($_POST['dob_year']) && !empty($_POST['dob_month']) && !empty($_POST['dob_day'])) {
        $dob = $_POST['dob_year'] . '-' . $_POST['dob_month'] . '-' . $_POST['dob_day'];
    }

    $has_account = isset($_POST['has_account']) ? trim($_POST['has_account']) : null;
    $existing_acc_no = isset($_POST['existing_acc_no']) ? trim($_POST['existing_acc_no']) : null;

    try {
        // Insert user
        $stmt = $pdo->prepare("INSERT INTO `user` (f_name, l_name, email, contact_no, password, role) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$fname, $lname, $email, $contact, $hashed_password, $role]);
        
        $user_id = $pdo->lastInsertId();

        // Insert profile
        $stmt_profile = $pdo->prepare("INSERT INTO user_profiles (user_id, address, nic, gender, dob, contact, has_account, existing_acc_no) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt_profile->execute([$user_id, $address, $nic, $gender, $dob, $contact, $has_account, $existing_acc_no]);

        // Generate unique account ID
        $acc_id = generateAccID($pdo);

        // Get today's date for open_date
        $today = date('Y-m-d');

        // Insert into account table with open_date
        $stmt_acc = $pdo->prepare("INSERT INTO account (acc_id, user_id, balance, opened_date) VALUES (?, ?, 0, ?)");
        $stmt_acc->execute([$acc_id, $user_id, $today]);

        
        echo "Registration successful! Your Account ID is: <strong>" . $acc_id . "</strong>. You can now <a href='login.html'>login</a>.";

    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
?>
