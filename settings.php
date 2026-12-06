<?php
require_once __DIR__ . '/includes/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
        $error = 'Complete all password fields.';
    } elseif (strlen($newPassword) < 8) {
        $error = 'The new password must be at least 8 characters.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'The new password and confirmation do not match.';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE user_id = :id');
            $stmt->execute([':id' => (int)$_SESSION['user_id']]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
                $error = 'The current password is incorrect.';
            } elseif (password_verify($newPassword, $user['password_hash'])) {
                $error = 'Choose a new password different from your current password.';
            } else {
                $stmt = $pdo->prepare('UPDATE users SET password_hash = :password_hash WHERE user_id = :id');
                $stmt->execute([
                    ':password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
                    ':id' => (int)$_SESSION['user_id'],
                ]);
                flash('success', 'Your password has been updated.');
                redirect('settings.php');
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'Your password could not be updated. Please try again.';
        }
    }
}

$pageTitle = 'Settings';
$active = 'settings';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
  <div>
    <h1>Settings</h1>
    <p>Update your administrator password.</p>
  </div>
</div>

<div class="panel">
  <div class="panel-head"><h2>Change password</h2></div>
  <div class="panel-pad">
    <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" novalidate>
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label" for="current_password">Current password</label>
        <div class="password-field">
          <input class="form-control" type="password" id="current_password" name="current_password" autocomplete="current-password" required>
          <button class="password-toggle" type="button" aria-label="Show current password" aria-pressed="false" title="Show password">
            <svg class="password-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
            <svg class="password-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden><path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.5 0 10 7 10 7a14.7 14.7 0 0 1-3.1 3.9"/><path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7a10.7 10.7 0 0 0 4-.8"/></svg>
          </button>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="new_password">New password</label>
        <div class="password-field">
          <input class="form-control" type="password" id="new_password" name="new_password" autocomplete="new-password" minlength="8" required>
          <button class="password-toggle" type="button" aria-label="Show new password" aria-pressed="false" title="Show password">
            <svg class="password-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
            <svg class="password-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden><path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.5 0 10 7 10 7a14.7 14.7 0 0 1-3.1 3.9"/><path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7a10.7 10.7 0 0 0 4-.8"/></svg>
          </button>
        </div>
        <small class="text-muted">Use at least 8 characters.</small>
      </div>
      <div class="mb-3">
        <label class="form-label" for="confirm_password">Confirm new password</label>
        <div class="password-field">
          <input class="form-control" type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" minlength="8" required>
          <button class="password-toggle" type="button" aria-label="Show password confirmation" aria-pressed="false" title="Show password">
            <svg class="password-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
            <svg class="password-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden><path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.5 0 10 7 10 7a14.7 14.7 0 0 1-3.1 3.9"/><path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7a10.7 10.7 0 0 0 4-.8"/></svg>
          </button>
        </div>
      </div>
      <div class="form-actions">
        <button class="btn btn-primary" type="submit">Update password</button>
      </div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
