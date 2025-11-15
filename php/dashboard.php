<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    // Not logged in
    header("Location: login.html");
    exit;
}
$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Dashboard | Seven 8 Six Associates</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <!-- include your navbar here (or use same navbar HTML) -->
  <nav class="navbar">
    <div class="logo-text"><span class="seven">Seven</span> <span class="numbers">8 6</span> <span class="assoc">Associates</span></div>
    <ul class="nav-links">
      <li><a href="index.html">Home</a></li>
      <li><a href="about.html">About</a></li>
      <li><a href="contact.html">Contact</a></li>
      <li><a href="dashboard.php" class="active">Dashboard</a></li>
      <li><a href="Php/logout.php">Logout</a></li>
    </ul>
  </nav>

  <section class="dashboard">
    <div class="dashboard-inner">
      <h2>Welcome, <?php echo $username; ?>!</h2>
      <p>This is your dashboard. You are successfully logged in.</p>
      <!-- your cards/contents -->
    </div>
  </section>
</body>
</html>