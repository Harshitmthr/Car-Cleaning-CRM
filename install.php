<?php
// install.php - Basic installation script
session_start();

if (file_exists(__DIR__ . '/config.php') || file_exists(__DIR__ . '/install.lock')) {
    die("Installation is already complete. If you need to reinstall, please delete config.php and install.lock.");
}

$errors = [];
$success = false;

// Basic System Checks
$php_version = phpversion();
$required_extensions = ['pdo_mysql', 'mbstring', 'gd', 'zip', 'openssl', 'curl', 'fileinfo'];
$missing_extensions = [];

foreach ($required_extensions as $ext) {
    if (!extension_loaded($ext)) {
        $missing_extensions[] = $ext;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($missing_extensions)) {
    $db_host = $_POST['db_host'] ?? '';
    $db_name = $_POST['db_name'] ?? '';
    $db_user = $_POST['db_user'] ?? '';
    $db_pass = $_POST['db_pass'] ?? '';

    $admin_name = $_POST['admin_name'] ?? '';
    $admin_email = $_POST['admin_email'] ?? '';
    $admin_mobile = $_POST['admin_mobile'] ?? '';
    $admin_pass = $_POST['admin_pass'] ?? '';

    try {
        // Test connection
        $pdo = new PDO("mysql:host=$db_host;charset=utf8mb4", $db_user, $db_pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

        // Create DB if it doesn't exist
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$db_name`");

        // Import schema
        $sql = file_get_contents(__DIR__ . '/database.sql');
        if ($sql !== false) {
             $pdo->exec($sql);
        } else {
             throw new Exception("Could not read database.sql file.");
        }

        // Create default admin user (Role ID 1 is Admin based on database.sql)
        $hashed_password = password_hash($admin_pass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (role_id, name, email, mobile, password, force_password_change) VALUES (1, ?, ?, ?, ?, 1)");
        $stmt->execute([$admin_name, $admin_email, $admin_mobile, $hashed_password]);

        // Create directories
        $dirs = ['uploads', 'backups', 'logs', 'cache', 'updates'];
        foreach ($dirs as $dir) {
            $path = __DIR__ . '/' . $dir;
            if (!is_dir($path)) {
                mkdir($path, 0755, true);
            }
        }

        // Generate config.php securely escaping user inputs to prevent injection
        $db_host_esc = var_export($db_host, true);
        $db_name_esc = var_export($db_name, true);
        $db_user_esc = var_export($db_user, true);
        $db_pass_esc = var_export($db_pass, true);

        $config_content = "<?php\n\n";
        $config_content .= "// Auto-generated configuration file\n";
        $config_content .= "define('DB_HOST', $db_host_esc);\n";
        $config_content .= "define('DB_NAME', $db_name_esc);\n";
        $config_content .= "define('DB_USER', $db_user_esc);\n";
        $config_content .= "define('DB_PASS', $db_pass_esc);\n";
        $config_content .= "define('ENV', 'production');\n";

        file_put_contents(__DIR__ . '/config.php', $config_content);

        // Prevent fatal errors when the active script renames itself under some CGI/LiteSpeed configs.
        // We will lock the installer by writing a lock file instead, and config.php existence is the primary lock anyway.
        file_put_contents(__DIR__ . '/install.lock', 'Installed on ' . date('Y-m-d H:i:s'));

        $success = true;

    } catch (Exception $e) {
        $errors[] = "Installation failed: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM Installation Wizard</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f4f7f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); width: 100%; max-width: 500px; }
        h2 { margin-top: 0; color: #333; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: .5rem; font-weight: 500; color: #555; }
        input { width: 100%; padding: .75rem; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { background: #0066cc; color: white; padding: .75rem 1.5rem; border: none; border-radius: 6px; cursor: pointer; width: 100%; font-size: 1rem; }
        button:hover { background: #0052a3; }
        .alert { padding: 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #f87171; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #4ade80; }
    </style>
</head>
<body>
    <div class="card">
        <h2>System Installation</h2>

        <?php if (!empty($missing_extensions)): ?>
            <div class="alert alert-danger">
                Missing required PHP extensions: <?php echo implode(', ', $missing_extensions); ?>
            </div>
        <?php elseif ($success): ?>
            <div class="alert alert-success">
                Installation successful! The installer has been locked.
                <br><br>
                <a href="<?php echo BASE_URL ?: './'; ?>/login">Go to Login</a>
            </div>
        <?php else: ?>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error) echo "<div>$error</div>"; ?>
                </div>
            <?php endif; ?>
            <form method="POST">
                <h3>Database Config</h3>
                <div class="form-group">
                    <label>Database Host</label>
                    <input type="text" name="db_host" value="localhost" required>
                </div>
                <div class="form-group">
                    <label>Database Name</label>
                    <input type="text" name="db_name" required>
                </div>
                <div class="form-group">
                    <label>Database User</label>
                    <input type="text" name="db_user" required>
                </div>
                <div class="form-group">
                    <label>Database Password</label>
                    <input type="password" name="db_pass">
                </div>

                <h3>Admin User Setup</h3>
                <div class="form-group">
                    <label>Admin Name</label>
                    <input type="text" name="admin_name" required>
                </div>
                <div class="form-group">
                    <label>Admin Email</label>
                    <input type="email" name="admin_email" required>
                </div>
                <div class="form-group">
                    <label>Admin Mobile</label>
                    <input type="text" name="admin_mobile" required>
                </div>
                <div class="form-group">
                    <label>Admin Password</label>
                    <input type="password" name="admin_pass" required>
                </div>

                <button type="submit">Install System</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
