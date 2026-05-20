<?php 
  // DONE
  session_start();
  
  if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php'); exit;
  }
  
  require_once 'db.php';

  $error = '';

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($login === '' || $password === '') {
      $error = 'Please fill in all fields';
    } else {
      $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR username = ? LIMIT 1");
      $stmt->execute([$login, $login]);
      $user = $stmt->fetch();

      if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        header('Location: dashboard.php'); exit;
      } else {
        $error = 'Invalid username/email or password.';
      }
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In - DummyJSON</title>
  <link rel="stylesheet" href="styles/main.css">
  <link rel="stylesheet" href="styles/login.css">
</head>
<body>
  
  <!-- WHOLE PANEL -->
  <div class="auth-layout">
    
    <!-- LEFT PANEL -->
    <div class="auth-left">
      <div class="auth-left-inner">
        <h1>DummyJSON</h1>
        <p class="auth-left-sub">
          A PHP app that integrates real-time data <br>
          from the DummyJSON Api
        </p>
        <div class="auth-divider"></div>
        <div class="auth-left-footer">
          <div>
            <div class="auth-footer-label">Developed by</div>
            <div class="auth-footer-val">DUP CUP</div>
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

    <!-- RIGHT PANEL -->
    <div class="auth-right">
      <div class="auth-form-box">
        <h2 class="auth-title">Welcome back</h2>
        <p class="auth-sub">Please enter your details to sign in.</p>
        
        <?php if($error): ?> 
          <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?> 

        <?php if (!empty($_GET['registered'])): ?>
          <div class="alert alert-success">Account created! You can now sign in.</div>
        <?php endif; ?>
        
        <form method="POST" >
          <div class="form-group">
            <label for="login">Username or Email</label>
            <input 
              type="text" 
              name="login" 
              id="login" 
              placeholder="kyle@gmail.com"
              required
            > 
          </div>
            <div class="form-group">
            <label for="password">Password</label>
            <input 
              type="password" 
              name="password" 
              id="password" 
              placeholder="••••••••"
              required
            >
          </div>
          <button type="submit" class="form-btn">Sign in</button>
        </form>

        <div class="auth-link-row">
          Don't have an account? <a href="register.php">Register here</a>
        </div>

      </div>
    </div>

  </div>

</body>
</html>