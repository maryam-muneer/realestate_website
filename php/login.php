 <?php
session_start();
include('connect.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        echo "<script>alert('Please enter email and password'); window.location.href='../login.html';</script>";
        exit;
    }

    // Fetch user
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows !== 1) {
        $stmt->close();
        echo "<script>alert('Invalid email or password'); window.location.href='../login.html';</script>";
        exit;
    }

    $stmt->bind_result($id, $username, $hashed);
    $stmt->fetch();

    if (password_verify($password, $hashed)) 
        $_SESSION['user_id'] = $id;
        $_SESSION['username'] = $username;

        $stmt->close();
        header("Location: ../dashboard.php");
        exit;
    } else {
        $stmt->close();
        echo "<script>alert('Invalid email or password'); window.location.href='../login.html';</script>";
        exit;
    }
}
?>