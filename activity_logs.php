<?php
session_start();
require_once "dbConfig.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$logs = $pdo->query("
    SELECT * FROM activity_logs
    ORDER BY created_at DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Activity Logs</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="font-body bg-pink-50 text-gray-800">

    <nav class="bg-white/80 backdrop-blur-md p-4 flex justify-between shadow-md">
        <img src="img/logo.png" class="h-10">
        <div class="space-x-6">
            <a href="inventory.php" class="text-pink-700">Inventory</a>
            <a href="activity_logs.php" class="text-pink-700 font-semibold">Activity Logs</a>
            <a href="logout.php" class="text-pink-500">Log Out</a>
        </div>
    </nav>
    <section class="max-w-7xl mx-auto px-6 py-10">
            <div>
                <h1 class="text-2xl font-bold text-pink-700 mb-6">Activity Logs</h1>
            <table class="w-full bg-white shadow rounded-xl overflow-hidden">
                <thead class="bg-pink-100">
                    <tr>
                        <th class="p-2">User</th>
                        <th class="p-2">Action</th>
                        <th class="p-2">Type</th>
                        <th class="p-2">Description</th>
                        <th class="p-2">Date</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($logs as $log): ?>
                    <tr class="border-b">
                        <td class="p-2"><?= $log['username'] ?></td>
                        <td class="p-2"><?= $log['action'] ?></td>
                        <td class="p-2"><?= $log['entity_type'] ?></td>
                        <td class="p-2"><?= $log['description'] ?></td>
                        <td class="p-2"><?= $log['created_at'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>



</body>
</html>