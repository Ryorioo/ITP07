<?php 
  // DONE
  session_start();
  
  if(!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php'); exit;
  }
  
  require_once 'db.php';

  $errors = [];
  $success = false;

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = ($_POST['password'] ?? '');
    $confirm_password = ($_POST['confirm_password'] ?? '');

    // VALIDATION
    if ($full_name === '') $errors[] = 'Full name is required.';
    
    if ($email === '') $errors[] = 'Email is required.';
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';

    if ($username === '') $errors[] = 'Username is required.';
    elseif (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) $errors[] = 'Username must be 3-30 characters (letters, numbers, underscore).';

    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirm_password) $errors[] = 'Passwords do not match';

    if (empty($errors)) {
      $chk = $pdo->prepare("SELECT id FROM users WHERE email=? OR username=? LIMIT 1");
      $chk->execute([$email, $username]);
      if ($chk->fetch()) {
        $errors[] = 'Email or username is already taken';
      } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $ins = $pdo->prepare("INSERT INTO users (full_name, email, username, password) VALUES (?, ?, ?, ?)");
        $ins->execute([$full_name, $email, $username, $hash]);
        header('Location: login.php?registered=1'); exit;
      }
    }
  }
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - DummyJSON</title>
  <link rel="stylesheet" href="styles/main.css">
  <link rel="stylesheet" href="styles/register.css">
</head>
<body>

  <!-- WHOLE PANEL -->
  <div class="auth-layout">
    
    <!-- LEFT PANEL -->
    <div class="auth-left">
      <div class="auth-left-inner">
        <h1>DummyJSON API</h1>
        <p class="auth-left-sub">
          Create your account to start exploring live DummyJSON data such as products, users, carts, and posts.
        </p>
        <div class="auth-divider"></div>
        <div class="auth-left-footer">
          <div>
            <div class="auth-footer-label">Developed by</div>
            <div class="auth-footer-val">DUO CUP</div>
          </div>
          <div>
            <div class="auth-footer-label">Team</div>
            <div class="auth-footer-val">
              Jhon Nelly D. Mercado, IT Student <br>
              Kyle R. Cabrera, IT Student
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT PANEL  -->
    <div class="auth-right">
      <div class="auth-form-box">
        <h2 class="auth-title">Create account</h2>
        <p class="auth-sub">Fill in the details below to get started.</p>

        <?php foreach ($errors as $e): ?>
          <div class="alert alert-error"> <?= htmlspecialchars($e) ?> </div>
        <?php endforeach; ?>

        <form method="POST">
          <div class="form-group">
            <label>Full Name</label>
            <input 
              type="text" 
              name="full_name" 
              placeholder="Kyle Cabrera"
              value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>"
              required
            >
          </div>
          <div class="form-group">
            <label>Email Address</label>
            <input 
              type="email" 
              name="email" 
              placeholder="kyle@email.com"
              value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
              required
            >
          </div>
          <div class="form-group">
            <label>Username</label>
            <input 
              type="text" 
              name="username" 
              placeholder="Kyle"
              value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
              required
            >
          </div>
          <div class="form-group">
            <label>Password</label>
            <input 
              type="password" 
              name="password" 
              placeholder="Min. 8 characters"
              required
            >
          </div>
          <div class="form-group">
            <label>Confirm Password</label>
            <input 
              type="password" 
              name="confirm_password" 
              placeholder="Re-enter password"
              required
            >
          </div>
          <button type="submit" class="form-btn">Create Account</button>
        </form>

        <div class="auth-link-row">
          Already have an account? <a href="login.php">Sign in</a>
        </div>
      </div>
    </div>

  </div>
</body>
</html>