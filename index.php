<?php
session_start();

// Redirect ke login jika belum login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Inisialisasi data kontak jika belum ada
if (!isset($_SESSION['contacts'])) {
    $_SESSION['contacts'] = [];
}

$contacts = $_SESSION['contacts'];
$success_message = $_GET['success'] ?? '';

// Jika hapus kontak
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if (isset($_SESSION['contacts'][$id])) {
        unset($_SESSION['contacts'][$id]);
        $_SESSION['contacts'] = array_values($_SESSION['contacts']);
        header('Location: index.php?success=Kontak berhasil dihapus');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kontak</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: #C0C5D5; /* Luna Mist */
        }

        .panel {
            background: #D5D9E6; 
            border-radius: 8px;
            border: 1px solid #b4b7c4;
        }
    </style>
</head>

<body class="min-h-screen p-4">
    <div class="max-w-5xl mx-auto">

        <!-- Header -->
        <div class="panel p-5 flex justify-between items-center mb-6">
            <h1 class="text-xl font-semibold">Manajemet Kontak</h1>

            <div class="flex items-center space-x-4">
                <span class="text-gray-700"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="logout.php"
                   class="bg-[#112642] text-white px-4 py-1 rounded text-sm hover:bg-[#0d1b33]">
                    Logout
                </a>
            </div>
        </div>

        <!-- Tombol Tambah -->
        <div class="flex justify-end mb-4">
            <a href="add_contact.php"
               class="bg-[#112642] text-white px-4 py-1 rounded text-sm hover:bg-[#0c1a33]">
                + Kontak
            </a>
        </div>

        <!-- Panel Tabel -->
        <div class="panel p-6">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-400">
                        <th class="py-2 text-left">No</th>
                        <th class="py-2 text-left">Nama</th>
                        <th class="py-2 text-left">Telepon</th>
                        <th class="py-2 text-left">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($contacts as $i => $c): ?>
                    <tr class="border-b border-gray-300">
                        <td class="py-2"><?php echo $i+1; ?></td>
                        <td class="py-2"><?php echo htmlspecialchars($c['name']); ?></td>
                        <td class="py-2"><?php echo htmlspecialchars($c['phone']); ?></td>
                        <td class="py-2">
                            <a href="index.php?delete=<?php echo $i; ?>"
                               onclick="return confirm('Hapus kontak ini?');"
                               class="bg-red-500 text-white px-3 py-1 rounded text-xs">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <?php if (empty($contacts)): ?>
                    <tr><td colspan="4" class="text-center py-4 text-gray-600">Belum ada data</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>
