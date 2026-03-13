<?php
// admin/orders.php
require '../common/config.php';

// Handle AJAX Status Update
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_status') {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    if($stmt->execute([$status, $order_id])) { echo "Success"; } else { echo "Error"; }
    exit;
}

$query = "SELECT o.*, u.name as user_name, u.email as user_email, c.title as course_title 
          FROM orders o 
          JOIN users u ON o.user_id = u.id 
          JOIN courses c ON o.course_id = c.id 
          ORDER BY o.id DESC";
$orders = $pdo->query($query)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>All Orders - AAYAT ACADEMY</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>tailwind.config={theme:{extend:{colors:{primary:'#1E40AF'}}}}</script>
</head>
<body class="bg-gray-50 flex h-[100dvh] overflow-hidden font-sans relative">

<?php include 'common/sidebar.php'; ?>

<div class="flex-1 flex flex-col h-full overflow-hidden w-full relative z-10">
    <header class="bg-white p-4 shadow-sm font-bold text-gray-700 flex items-center gap-4 shrink-0">
        <button class="md:hidden text-2xl text-primary" onclick="toggleAdminSidebar()"><i class="fas fa-bars"></i></button>
        <span class="font-black tracking-widest uppercase truncate">Orders History</span>
    </header>

    <main class="flex-1 p-4 md:p-6 overflow-y-auto w-full pb-20">
        <div class="bg-white rounded-2xl shadow-sm border overflow-x-auto w-full">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-gray-50 border-b text-xs text-gray-500 uppercase">
                        <th class="p-4 font-bold">Date</th>
                        <th class="p-4 font-bold">User</th>
                        <th class="p-4 font-bold">Course</th>
                        <th class="p-4 font-bold">Amount & TXN</th>
                        <th class="p-4 font-bold text-center">Status</th>
                        <th class="p-4 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <?php foreach($orders as $o): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-4 text-[10px] font-bold text-gray-500"><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                        <td class="p-4">
                            <div class="font-bold text-gray-800"><?= htmlspecialchars($o['user_name']) ?></div>
                            <div class="text-[10px] text-gray-500 truncate max-w-[120px]"><?= htmlspecialchars($o['user_email']) ?></div>
                        </td>
                        <td class="p-4 font-bold text-primary truncate max-w-[150px]"><?= htmlspecialchars($o['course_title']) ?></td>
                        <td class="p-4">
                            <div class="font-black text-green-600">₹<?= $o['amount'] ?></div>
                            <div class="font-mono text-[10px] bg-gray-100 p-1 rounded mt-1">TXN: <?= htmlspecialchars($o['txn_id']) ?></div>
                        </td>
                        <td class="p-4 text-center">
                            <span id="badge-<?= $o['id'] ?>" class="px-3 py-1 rounded-full text-[10px] font-black uppercase
                                <?= $o['status'] == 'approved' ? 'bg-green-100 text-green-700' : 
                                   ($o['status'] == 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') ?>">
                                <?= $o['status'] ?>
                            </span>
                        </td>
                        <td class="p-4 text-right space-x-2">
                            <button onclick="updateStatus(<?= $o['id'] ?>, 'approved')" class="bg-green-500 text-white w-8 h-8 rounded-lg shadow hover:bg-green-600 transition"><i class="fas fa-check"></i></button>
                            <button onclick="updateStatus(<?= $o['id'] ?>, 'rejected')" class="bg-red-500 text-white w-8 h-8 rounded-lg shadow hover:bg-red-600 transition"><i class="fas fa-times"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(count($orders) === 0): ?>
                    <tr><td colspan="6" class="p-8 text-center text-gray-400 font-bold">No orders found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
<script>
function updateStatus(orderId, status) {
    if(!confirm('Mark this order as ' + status + '?')) return;
    const formData = new FormData();
    formData.append('action', 'update_status');
    formData.append('order_id', orderId);
    formData.append('status', status);
    fetch('orders.php', { method: 'POST', body: formData })
    .then(res => res.text()).then(data => {
        if(data.trim() === 'Success') {
            const badge = document.getElementById('badge-' + orderId);
            badge.innerText = status;
            badge.className = 'px-3 py-1 rounded-full text-[10px] font-black uppercase ' + 
                (status === 'approved' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700');
        } else { alert("Failed to update status."); }
    });
}
</script>
</body></html>
