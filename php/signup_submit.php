 <?php
// signup_submit.php
session_start();
include('connect.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $email === '' || $password === '') {
        echo "<script>alert('Please fill all fields'); window.location.href='../signup.html';</script>";
        exit;
    }

    // Check if email already registered
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        echo "<script>alert('Email already registered. Please login.'); window.location.href='../login.html';</script>";
        exit;
    }
    $stmt->close();

    // Hash password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashed);
    if ($stmt->execute()) {
        $stmt->close();
        // Option A: Redirect to login page (recommended)
        echo "<script>alert('Account created successfully! Please login.'); window.location.href='../login.html';</script>";
        exit;
    } else {
        $err = $stmt->error;
        $stmt->close();
        echo "<script>alert('Error creating account: " . addslashes($err) . "'); window.location.href='../signup.html';</script>";
        exit;
    }
}
?>