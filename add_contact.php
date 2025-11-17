<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if (!isset($_SESSION['contacts'])) {
    $_SESSION['contacts'] = [];
}

$errors = [];
$name = '';
$phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '') $errors['name'] = "Nama wajib";
    if ($phone === '') $errors['phone'] = "Telepon wajib";

    if (!$errors) {
        $_SESSION['contacts'][] = [
            'name' => $name,
            'phone' => $phone
        ];
        header("Location: index.php?success=Kontak berhasil ditambahkan");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kontak</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: #C0C5D5;
        }
        .panel {
            background: #D5D9E6;
            border-radius: 8px;
            border: 1px solid #b4b7c4;
        }
    </style>
</head>

<body class="p-4">
    <div class="max-w-3xl mx-auto">

        <!-- Header -->
        <div class="panel p-5 flex justify-between items-center mb-6">
            <h1 class="text-xl font-semibold">Manajemet Kontak</h1>
            <a href="logout.php"
               class="bg-red-500 px-4 py-1 text-white rounded text-sm">
                Logout
            </a>
        </div>

        <!-- Form -->
        <div class="panel p-6">
            <h2 class="text-lg font-semibold mb-4">Tambah Kontak</h2>

            <form method="POST" class="space-y-5 text-sm">

                <div>
                    <label>Nama</label>
                    <input type="text" name="name"
                           value="<?php echo htmlspecialchars($name); ?>"
                           class="w-full px-2 py-1 border border-black rounded bg-[#D5D9E6]">
                </div>

                <div>
                    <label>No Telepon</label>
                    <input type="text" name="phone"
                           value="<?php echo htmlspecialchars($phone); ?>"
                           class="w-full px-2 py-1 border border-black rounded bg-[#D5D9E6]">
                </div>

                <div class="flex justify-between">
                    <button class="bg-[#112642] text-white px-5 py-2 rounded">
                        Simpan
                    </button>

                    <a href="index.php" class="text-gray-700">Batal</a>
                </div>

            </form>
        </div>

    </div>
</body>
</html>
