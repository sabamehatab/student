<?php
ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['samesite' => 'Lax']);
session_start();
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/icons.php';
require_once __DIR__ . '/config/db.php';

if (!empty($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Enter your username and password.';
    } else {
        $stmt = $pdo->prepare('SELECT user_id, full_name, password_hash FROM users WHERE username = :u');
        $stmt->execute([':u' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            redirect('dashboard.php');
        }
        $error = 'Incorrect username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign in · Student Information System</title>
<link rel="icon" href="<?= e(url('assets/images/logo.jpg')) ?>" type="image/jpeg">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<main class="login-wrap">
  <section class="login-campus" aria-label="Campus">
    <img src="<?= e(url('assets/images/campus.jpg')) ?>" alt="Kishkinda University campus">
    <div class="login-campus-caption">
      <h2>Student Information System</h2>
      <p>Everything you need to support student success.</p>
    </div>
  </section>
  <section class="login-panel">
    <form class="login-card" method="post" novalidate>
      <?= csrf_field() ?>
      <img class="login-logo" src="<?= e(url('assets/images/logo.jpg')) ?>" alt="Student Information System logo">
      <h1>Welcome back</h1>
      <p>Sign in to the Student Information System.</p>

      <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

      <div class="mb-3">
        <label class="form-label" for="username">Username</label>
        <input class="form-control" id="username" name="username" value="<?= e($username) ?>" autocomplete="username" autofocus>
      </div>
      <div class="mb-4">
        <label class="form-label" for="password">Password</label>
        <input class="form-control" type="password" id="password" name="password" autocomplete="current-password">
      </div>
      <button class="btn btn-primary w-100 justify-content-center" type="submit">Sign in</button>
    </form>
  </section>
</main>
</body>
</html>
