<?php
session_start();

$valid_username = "Putra";
$valid_password = "12345";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        header('Location: index.php');
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: #C0C5D5;
        }
        .panel {
            background: #D5D9E6;
            border: 1px solid #b4b7c4;
            border-radius: 12px;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center">

    <div class="panel p-10 w-[380px] text-center">
        <h1 class="text-md font-semibold mb-6">LOGIN</h1>

        <?php if (isset($error)): ?>
        <div class="text-red-600 text-sm mb-4"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" class="space-y-5 text-sm">
            <div class="text-left">
                <label>Username</label>
                <input type="text" name="username"
                    class="w-full border border-gray-400 bg-[#D5D9E6] px-2 py-1 rounded mt-1">
            </div>

            <div class="text-left">
                <label>Password</label>
                <input type="password" name="password"
                    class="w-full border border-gray-400 bg-[#D5D9E6] px-2 py-1 rounded mt-1">
            </div>

            <button class="bg-[#112642] text-white w-full py-2 rounded text-sm">
                Login
            </button>
        </form>
    </div>

</body>
</html>
