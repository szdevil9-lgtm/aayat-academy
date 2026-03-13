<?php
// admin/users.php
require '../common/config.php';
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Manage Users - AAYAT ACADEMY</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>tailwind.config={theme:{extend:{colors:{primary:'#1E40AF'}}}}</script>
</head>
<body class="bg-gray-50 flex h-[100dvh] overflow-hidden font-sans relative">

<?php include 'common/sidebar.php'; ?>

<div class="flex-1 flex flex-col h-full overflow-hidden w-full relative z-10">
    <header class="bg-white p-4 shadow-sm font-bold text-gray-700 flex items-center gap-4 shrink-0">
        <button class="md:hidden text-2xl text-primary" onclick="toggleAdminSidebar()"><i class="fas fa-bars"></i></button>
        <span class="font-black tracking-widest uppercase truncate">Registered Students</span>
    </header>

    <main class="flex-1 p-4 md:p-6 overflow-y-auto w-full pb-20">
        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
            <div class="p-4 border-b bg-gray-50 font-black text-gray-700">Total Users: <?= count($users) ?></div>
            <div class="overflow-x-auto p-4">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-xs text-gray-500 uppercase border-b">
                            <th class="p-3 font-bold">Profile</th>
                            <th class="p-3 font-bold">Name</th>
                            <th class="p-3 font-bold">Contact Details</th>
                            <th class="p-3 font-bold">Joined On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $u): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">
                                <?php if($u['profile_image'] && $u['profile_image'] !== 'default.png'): ?>
                                    <img src="../uploads/profiles/<?= htmlspecialchars($u['profile_image']) ?>" class="w-10 h-10 rounded-full object-cover shadow-sm border">
                                <?php else: ?>
                                    <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold shadow-sm"><i class="fas fa-user"></i></div>
                                <?php endif; ?>
                            </td>
                            <td class="p-3 font-bold text-gray-800"><?= htmlspecialchars($u['name']) ?></td>
                            <td class="p-3">
                                <div class="text-[10px] md:text-sm font-bold text-primary truncate max-w-[150px]"><?= htmlspecialchars($u['email']) ?></div>
                                <div class="text-[10px] md:text-xs text-gray-500 mt-1"><i class="fas fa-phone fa-flip-horizontal mr-1"></i> <?= htmlspecialchars($u['phone']) ?></div>
                            </td>
                            <td class="p-3 text-[10px] md:text-sm text-gray-600 font-bold">
                                <?= date('d M Y', strtotime($u['created_at'])) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(count($users) === 0): ?>
                            <tr><td colspan="4" class="p-6 text-center text-gray-400 font-bold">No registered users yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body></html>
