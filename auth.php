<?php
/* ============================================================
   includes/auth.php  —  Register & Login backend
   Called via fetch() from login.php JavaScript
   ============================================================ */
header('Content-Type: application/json');

include 'db.php'; // reuses your existing DB connection

$action = $_POST['action'] ?? '';

/* ════════════════════════════════
   REGISTER
   ════════════════════════════════ */
if ($action === 'register') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$name || !$email || !$password) {
        echo json_encode(['success' => false, 'message' => 'All fields are required.']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
        exit;
    }

    if (strlen($password) < 8) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters.']);
        exit;
    }

    // Check if email already exists
    $check = mysqli_prepare($conn, "SELECT userID FROM users WHERE email = ?");
    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {
        echo json_encode(['success' => false, 'message' => 'That email is already registered.']);
        exit;
    }

    // Hash password and insert
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt   = mysqli_prepare($conn, "INSERT INTO users (fullName, email, password) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashed);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Account created! You can now sign in.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Registration failed. Please try again.']);
    }
    exit;
}

/* ════════════════════════════════
   LOGIN
   ════════════════════════════════ */
if ($action === 'login') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        echo json_encode(['success' => false, 'message' => 'Please enter your email and password.']);
        exit;
    }

    $stmt = mysqli_prepare($conn, "SELECT userID, fullName, password FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $userID, $fullName, $hash);
    mysqli_stmt_fetch($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0 && password_verify($password, $hash)) {
        session_start();
        $_SESSION['userID']   = $userID;
        $_SESSION['fullName'] = $fullName;
        echo json_encode(['success' => true, 'message' => 'Signed in successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Incorrect email or password.']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request.']);
