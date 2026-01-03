<?php
session_start();

$servername = "localhost";  // or 127.0.0.1
$username = "root";         // your MySQL username
$password = "";             // your MySQL password (if any)
$dbname = "ccoffeshop";     // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $customer_id = trim($_POST['customer_id']);
    $customer_name = trim($_POST['customer_name']);
    $contact_number = trim($_POST['contact_number']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    // Validate inputs
    if (empty($customer_id) || empty($customer_name) || empty($contact_number) ||
        empty($username) || empty($email) || empty($password) || empty($password2)) {
        $errors[] = "Please fill in all fields.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if ($password !== $password2) {
        $errors[] = "Passwords do not match.";
    }

    if (!preg_match("/^[0-9]{10}$/", $contact_number)) {
        $errors[] = "Contact number must be 10 digits.";
    }

    // Check duplicates
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=? OR customer_id=?");
        $stmt->bind_param("sss", $username, $email, $customer_id);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "Username, email, or customer ID already exists.";
        }
        $stmt->close();
    }

    // Save to DB
    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (customer_id, customer_name, contact_number, username, email, password_hash) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssss", $customer_id, $customer_name, $contact_number, $username, $email, $password_hash);

        if ($stmt->execute()) {
            $_SESSION['user'] = [
                'username' => $username,
                'customer_name' => $customer_name,
                'email' => $email
            ];
            header("Location: index.php");
            exit;
        } else {
            $errors[] = "Registration failed: " . $conn->error;
        }
        $stmt->close();
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Register - Nethu Brew</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:Inter, system-ui, Arial; background:#f7f3f0; margin:0; padding:40px;}
    .card{max-width:520px;margin:30px auto;background:#fff;padding:22px;border-radius:10px;box-shadow:0 6px 24px rgba(0,0,0,0.08)}
    h1{margin:0 0 12px;font-family:Merriweather,serif;color:#5c3c28}
    input{width:100%;padding:10px;margin:8px 0;border:1px solid #ddd;border-radius:6px}
    button{background:#5c3c28;color:#fff;padding:10px 14px;border:none;border-radius:6px;cursor:pointer}
    .errors{background:#ffeaea;color:#7a1f1f;padding:10px;border-radius:6px;margin-bottom:12px}
    .small{font-size:13px;color:#666}
    a{color:#5c3c28;text-decoration:none}
  </style>
</head>
<body>
  <div class="card">
    <h1>Create an Account</h1>

    <?php if (!empty($errors)): ?>
      <div class="errors">
        <ul style="margin:0 0 0 18px;padding:0;">
          <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="">
      <label>Customer ID</label>
      <input type="text" name="customer_id" required>

      <label>Customer Name</label>
      <input type="text" name="customer_name" required>

      <label>Contact Number</label>
      <input type="text" name="contact_number" required placeholder="07XXXXXXXX">

      <label>Username</label>
      <input type="text" name="username" required>

      <label>Email</label>
      <input type="email" name="email" required>

      <label>Password</label>
      <input type="password" name="password" required>

      <label>Confirm Password</label>
      <input type="password" name="password2" required>

      <button type="submit">Register</button>
    </form>

    <div class="small" style="margin-top:10px;">
      Already have an account? <a href="login.php">Login</a>
    </div>
  </div>
</body>
</html>
