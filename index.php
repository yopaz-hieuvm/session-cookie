<?php
session_start();
$message = '';
$action = $_GET['action'] ?? '';
switch ($action) {
    case 'login':
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        if ($username == 'hieu' && $password == '123456') {
            $_SESSION['user'] = $username;
            if (isset($_POST['remember'])) {
                setcookie(
                    'remember',
                    $username,
                    time() + 3600,
                    '/'
                );
            }
            header('Location: index.php');
            exit;
        } else {
            $message = 'Sai tk hoawc mk';
        }
        break;
    case 'logout':
        session_destroy();
        header('Location: index.php');
        exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>PHP Session & Cookie Demo</title>
</head>
<body>
    <h2>Login</h2>
    <p><?= htmlspecialchars($message) ?></p>
    <form method="post" action="?action=login">
        <input
            type="text"
            name="username"
            placeholder="Username"
            value="<?= htmlspecialchars($_COOKIE['remember'] ?? '') ?>">
        <input
            type="password"
            name="password"
            placeholder="Password">
        <label>
            <input type="checkbox" name="remember">
            Remember
        </label>
        <br>
        <button type="submit">Login</button>
    </form>
    <h3>Session</h3>
    <?php if (isset($_SESSION['user'])) : ?>
        <p>User: <?= htmlspecialchars($_SESSION['user']) ?></p>
    <?php else : ?>
        <p>khong co session.</p>
    <?php endif; ?>
    <h3>Cookie</h3>
    <?php if (isset($_COOKIE['remember'])) : ?>
        <p>remember: <?= htmlspecialchars($_COOKIE['remember']) ?></p>
    <?php else : ?>
        <p>khong co cookie.</p>
    <?php endif; ?>
    <?php if (isset($_SESSION['user'])) : ?>
        <p>
            <a href="?action=logout">Logout</a>
        </p>
    <?php endif; ?>
</body>
</html>