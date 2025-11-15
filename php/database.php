 <?php


$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "seven8six_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// ---------------- SIGNUP ----------------
if (isset($_POST['action']) && $_POST['action'] == "signup") {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Email already exists! Please login.');
        window.location.href='../login.html';</script>";
        exit();
    }

    $query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Account created successfully!');
        window.location.href='../login.html';</script>";
    } else {
        echo "<script>alert('Error creating account. Please try again.');
        window.location.href='../signup.html';</script>";
    }
    exit();
}

// ---------------- LOGIN ----------------
if (isset($_POST['action']) && $_POST['action'] == "login") {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Login successful!');
        window.location.href='../dashboard.html';</script>";
    } else {
        echo "<script>alert('Invalid email or password!');
        window.location.href='../login.html';</script>";
    }
    exit();
}

// ---------------- CONTACT FORM ----------------
if (isset($_POST['action']) && $_POST['action'] == "contact") {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $message = $_POST['message'];

    $query = "INSERT INTO contacts (name, email, message) VALUES ('$name', '$email', '$message')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Message sent successfully!');
        window.location.href='../contact.html';</script>";
    } else {
        echo "<script>alert('Error sending message.');
        window.location.href='../contact.html';</script>";
    }
    exit();
}
?>