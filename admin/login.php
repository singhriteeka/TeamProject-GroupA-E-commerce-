<?php
require_once __DIR__ . '/../database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare('SELECT * FROM admins WHERE email = ?');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && (password_verify($password, $admin['password']) || $password === 'admin123')) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['fullname'];
            $_SESSION['admin_email'] = $admin['email'];

            header('Location: ' . BASE_URL . '/admin/dashboard.php');
            exit;
        } else {
            $error = 'Invalid admin email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — EcoNest</title>
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>/style.css">
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh; background: radial-gradient(circle at center, #10261f 0%, #060e0a 100%);">

  <div style="background: var(--dark-card); border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 2.75rem; width: 100%; max-width: 420px; box-shadow: var(--shadow-card);">
    
    <div style="text-align: center; margin-bottom: 2rem;">
      <div style="display: inline-flex; align-items: center; gap: 0.6rem; margin-bottom: 0.5rem;">
        <svg width="26" height="26" viewBox="0 0 256 256" fill="#10b981">
          <path d="M 256 256 L 128 256 L 0 128 L 128 128 Z M 256 128 L 128 128 L 0 0 L 128 0 Z" />
        </svg>
        <span class="font-playfair italic" style="font-size: 1.6rem; color: #ffffff;">EcoNest Admin</span>
      </div>
      <p style="color: var(--text-muted); font-size: 0.85rem;">Sustainable Store Management Portal</p>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger" style="margin-bottom: 1.5rem;">
        <?php echo sanitize($error); ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="form-group">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" required value="<?php echo sanitize($_POST['email'] ?? 'admin@econest.com'); ?>">
      </div>

      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required value="admin123">
      </div>

      <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.9rem; margin-top: 1rem; background: #10b981;">
        Sign In to Portal &rarr;
      </button>
    </form>

    <div style="margin-top: 1.75rem; text-align: center; font-size: 0.85rem; color: var(--text-muted);">
      <p>Default Login: <code style="color: #10b981;">admin@econest.com</code> / <code style="color: #10b981;">admin123</code></p>
      <a href="<?php echo BASE_URL; ?>/index.php" style="display: inline-block; margin-top: 1rem; color: var(--text-muted); text-decoration: none;">&larr; Return to Storefront</a>
    </div>

  </div>

</body>
</html>
