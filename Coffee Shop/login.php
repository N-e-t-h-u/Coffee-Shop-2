<?php
// login.php
session_start();

// If already logged in, redirect to index
if (!empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

// Handle POST
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        // Missing fields — redirect to registration (per request)
        header('Location: register.php');
        exit;
    }

    $usersFile = __DIR__ . '/users.json';
    if (!file_exists($usersFile)) {
        // No users file yet — redirect to register
        header('Location: register.php');
        exit;
    }

    $raw = file_get_contents($usersFile);
    $users = json_decode($raw, true) ?: [];

    // find user by username or email
    $found = null;
    foreach ($users as $u) {
        if (strcasecmp($u['username'], $username) === 0 || strcasecmp($u['email'], $username) === 0) {
            $found = $u;
            break;
        }
    }

    if ($found && password_verify($password, $found['password_hash'])) {
        // success
        $_SESSION['user'] = [
            'username' => $found['username'],
            'email' => $found['email']
        ];
        header('Location: index.php'); // change to your homepage/dashboard
        exit;
    } else {
        // Credentials incorrect -> redirect to registration page as requested
        header('Location: register.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Login - Nethu Brew</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:Inter,system-ui,Arial; background:#f7f3f0; margin:0; padding:40px;}
    .card{max-width:420px;margin:40px auto;background:#fff;padding:24px;border-radius:10px;box-shadow:0 6px 24px rgba(0,0,0,0.08)}
    h1{margin:0 0 14px;font-family:Merriweather,serif;color:#5c3c28}
    input{width:100%;padding:10px;margin:8px 0;border:1px solid #ddd;border-radius:6px}
    button{background:#5c3c28;color:#fff;padding:10px 14px;border:none;border-radius:6px;cursor:pointer}
    .hint{margin-top:12px;font-size:14px;color:#666}
    .small{font-size:13px;color:#666}
    a{color:#5c3c28;text-decoration:none}
  </style>
</head>
<body>
  <div class="card">
    <h1>Login</h1>
    <form method="post" action="login.php" autocomplete="off">
      <label class="small">Username or Email</label>
      <input type="text" name="username" required placeholder="username or email">
      <label class="small">Password</label>
      <input type="password" name="password" required placeholder="password">
      <div style="margin-top:14px;">
        <button type="submit">Log in</button>
      </div>
    </form>

    <div class="hint">
      If you don't have an account you'll be redirected to register automatically. Or <a href="register.php">click here to register</a>.
    </div>
  </div>
</body>
</html>
