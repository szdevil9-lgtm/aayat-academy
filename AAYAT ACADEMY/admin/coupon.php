<?php
// admin/coupon.php
require '../common/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_coupon') {
    $code = strtoupper($_POST['code']);
    $discount = $_POST['discount_percent'];
    $max_uses = $_POST['max_uses'];
    $expiry = $_POST['expiry_date'];
    
    $stmt = $pdo->prepare("SELECT id FROM coupons WHERE code = ?");
    $stmt->execute([$code]);
    if ($stmt->rowCount() > 0) { echo "Error: Code exists."; exit; }

    $stmt = $pdo->prepare("INSERT INTO coupons (code, discount_percent, max_uses, expiry_date) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$code, $discount, $max_uses, $expiry])) echo "Success"; else echo "Database Error.";
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM coupons WHERE id = ?")->execute([$id]);
    header("Location: coupon.php"); exit;
}

$coupons = $pdo->query("SELECT * FROM coupons ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Manage Coupons - AAYAT ACADEMY</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>tailwind.config={theme:{extend:{colors:{primary:'#1E40AF'}}}}</script>
</head>
<body class="bg-gray-50 flex h-[100dvh] overflow-hidden font-sans relative">

<?php include 'common/sidebar.php'; ?>

<div class="flex-1 flex flex-col h-full overflow-hidden w-full relative z-10">
    <header class="bg-white p-4 shadow-sm font-bold text-gray-700 flex items-center gap-4 shrink-0">
        <button class="md:hidden text-2xl text-primary" onclick="toggleAdminSidebar()"><i class="fas fa-bars"></i></button>
        <span class="font-black tracking-widest uppercase truncate">Promo Coupons</span>
    </header>

    <main class="flex-1 p-4 md:p-6 overflow-y-auto w-full pb-20 flex flex-col lg:flex-row gap-6">
        <div class="w-full lg:w-1/3 bg-white p-6 rounded-2xl shadow-sm border h-fit shrink-0">
            <h2 class="text-lg font-black text-gray-800 mb-4"><i class="fas fa-ticket-alt text-primary"></i> Create Coupon</h2>
            <form id="couponForm" class="space-y-4">
                <input type="hidden" name="action" value="add_coupon">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Coupon Code</label>
                    <input type="text" name="code" class="w-full border p-3 rounded-xl outline-none focus:ring-2 focus:ring-primary bg-gray-50 uppercase font-bold text-gray-700" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1">Discount (%)</label>
                        <input type="number" name="discount_percent" min="1" max="100" class="w-full border p-3 rounded-xl outline-none bg-gray-50" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1">Max Uses</label>
                        <input type="number" name="max_uses" min="1" class="w-full border p-3 rounded-xl outline-none bg-gray-50" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Expiry Date</label>
                    <input type="date" name="expiry_date" class="w-full border p-3 rounded-xl outline-none bg-gray-50" required>
                </div>
                <button type="submit" class="w-full bg-primary text-white p-3 rounded-xl font-bold shadow-md hover:bg-blue-800 transition">Generate Coupon</button>
            </form>
        </div>

        <div class="w-full lg:w-2/3 bg-white rounded-2xl shadow-sm border overflow-hidden flex flex-col h-fit shrink-0">
            <div class="p-4 border-b bg-gray-50 font-black text-gray-700">Active Coupons</div>
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-xs text-gray-500 uppercase border-b bg-gray-50/50">
                            <th class="p-4 font-bold">Code</th>
                            <th class="p-4 font-bold">Discount</th>
                            <th class="p-4 font-bold">Usage</th>
                            <th class="p-4 font-bold text-right">Status & Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($coupons as $c): ?>
                        <?php 
                            // Check if coupon is expired by date OR max uses reached
                            $is_expired_date = (strtotime($c['expiry_date']) < strtotime('today')); 
                            $is_fully_used = ($c['used_count'] >= $c['max_uses']);
                            $is_inactive = $is_expired_date || $is_fully_used;
                        ?>
                        <tr class="border-b hover:bg-gray-50 <?= $is_inactive ? 'opacity-60 bg-gray-50' : '' ?>">
                            <td class="p-4">
                                <span class="bg-gray-100 border border-gray-300 font-mono text-gray-800 px-3 py-1 rounded-lg font-black tracking-widest"><?= htmlspecialchars($c['code']) ?></span>
                            </td>
                            <td class="p-4 font-black text-green-600"><?= $c['discount_percent'] ?>% OFF</td>
                            <td class="p-4 text-[10px] md:text-sm font-bold <?= $is_fully_used ? 'text-red-500' : 'text-gray-600' ?>">
                                <?= $c['used_count'] ?> / <?= $c['max_uses'] ?>
                            </td>
                            <td class="p-4 text-right flex items-center justify-end gap-3">
                                <?php if($is_fully_used): ?>
                                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-[10px] font-black uppercase tracking-widest">Limit Reached</span>
                                <?php elseif($is_expired_date): ?>
                                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-[10px] font-black uppercase tracking-widest">Expired</span>
                                <?php else: ?>
                                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-[10px] font-black uppercase tracking-widest">Active</span>
                                <?php endif; ?>
                                
                                <a href="coupon.php?delete=<?= $c['id'] ?>" onclick="return confirm('Delete this coupon?')" class="bg-red-100 text-red-600 px-3 py-2 rounded-lg font-bold text-sm hover:bg-red-600 hover:text-white transition shadow-sm"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(count($coupons) === 0): ?>
                            <tr><td colspan="4" class="p-8 text-center text-gray-400 font-bold">No coupons generated yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script>
document.getElementById('couponForm').addEventListener('submit', function(e) {
    e.preventDefault();
    fetch('coupon.php', { method: 'POST', body: new FormData(this) })
    .then(res => res.text()).then(data => {
        if(data.trim() === 'Success') window.location.reload(); else alert(data);
    });
});
</script>
</body></html>
