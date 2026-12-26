<?php
session_start();

$users = require __DIR__ . '/data/users.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $valid = false;

    foreach ($users as $user) {

        if ($username === $user['username'] &&
            password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user'] = [
                'username' => $user['username'],
                'name' => $user['name']
            ];

            $_SESSION['last_activity'] = time();

            $valid = true;
            break;
        }
    }

    if ($valid) {
        header('Location: index.php');
        exit;
    }

    $error = 'Invalid username or password.';
}

$pageTitle = 'Login';

require __DIR__ . '/includes/header.php';
?>

<div class="card shadow-sm mx-auto" style="max-width: 450px;">
    <div class="card-body">

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Username</label>

                <input type="text"
                       name="username"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>

                <input type="password"
                       name="password"
                       class="form-control"
                       required>
            </div>

            <button type="submit"
                    class="btn btn-primary w-100">
                Login
            </button>

        </form>
    </div>
</div>

<?php
require __DIR__ . '/includes/footer.php';
?>