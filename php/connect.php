 <?php
$servername = "localhost";
$username = "root";     // Default for XAMPP
$password = "";         
$dbname = "seven8six_db";  

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>