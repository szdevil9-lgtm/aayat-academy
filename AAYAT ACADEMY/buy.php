<?php
// buy.php
require 'common/config.php';
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$course_id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();
if(!$course) die("Course not found");

// Coupon AJAX Handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == 'apply_coupon') {
    $code = strtoupper($_POST['code']);
    $stmt = $pdo->prepare("SELECT * FROM coupons WHERE code = ? AND expiry_date >= CURDATE() AND used_count < max_uses");
    $stmt->execute([$code]);
    $coupon = $stmt->fetch();
    if($coupon) {
        $discount = ($course['price'] * $coupon['discount_percent']) / 100;
        $new_price = max(0, $course['price'] - $discount);
        // Return coupon_id so we can update it later
        echo json_encode(['status'=>'success', 'new_price'=> $new_price, 'coupon_id' => $coupon['id']]);
    } else {
        echo json_encode(['status'=>'error', 'msg'=>'Invalid, Expired, or Limit Reached']);
    }
    exit;
}

// Payment Submission
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['txn_id'])) {
    $txn_id = $_POST['txn_id'];
    $final_price = $_POST['final_price']; 
    $coupon_id = $_POST['coupon_id'] ?? '';

    $stmt = $pdo->prepare("INSERT INTO orders (user_id, course_id, amount, txn_id) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $course['id'], $final_price, $txn_id]);
    
    // YAHAN COUPON KA USAGE COUNT +1 HOGA
    if (!empty($coupon_id)) {
        $pdo->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE id = ?")->execute([$coupon_id]);
    }

    echo "<script>alert('Order Placed! Waiting for admin approval.'); window.location.href='mycourses.php';</script>";
    exit;
}

require 'common/header.php';
$settings = $pdo->query("SELECT upi_id, upi_qr FROM settings LIMIT 1")->fetch();
?>

<div class="p-4 max-w-lg mx-auto pb-24">
    <div class="bg-white rounded-2xl p-5 shadow-sm border mb-4">
        <h2 class="text-xl font-bold"><?= htmlspecialchars($course['title']) ?></h2>
        <p class="text-3xl font-black text-green-600 mt-2" id="display_price">₹<?= $course['price'] ?></p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm border mb-4">
        <label class="block text-sm font-bold text-gray-700 mb-2">Have a Coupon?</label>
        <div class="flex gap-2">
            <input type="text" id="coupon_code" class="w-full border p-3 rounded-xl outline-none uppercase font-bold text-gray-700" placeholder="ENTER CODE">
            <button onclick="applyCoupon()" class="bg-primary text-white px-4 rounded-xl font-bold shadow-md hover:bg-blue-800 transition">Apply</button>
        </div>
        <p id="coupon_msg" class="text-sm mt-2"></p>
    </div>

    <div class="bg-primary/5 rounded-2xl p-5 border border-primary/20 text-center mb-6">
        <p class="text-sm text-gray-600 font-bold mb-2">Pay via UPI to:</p>
        <p class="text-xl font-black text-primary mb-4 tracking-widest"><?= htmlspecialchars($settings['upi_id']) ?></p>
        
        <?php if(!empty($settings['upi_qr'])): ?>
            <img src="uploads/qr/<?= htmlspecialchars($settings['upi_qr']) ?>" class="mx-auto w-40 h-40 object-cover rounded-xl shadow-md border-2 border-white">
        <?php else: ?>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=upi://pay?pa=<?= urlencode($settings['upi_id']) ?>&am=<?= $course['price'] ?>" class="mx-auto rounded-xl shadow-md border-2 border-white">
        <?php endif; ?>
    </div>

    <form method="POST" class="space-y-4">
        <input type="hidden" name="final_price" id="final_price_input" value="<?= $course['price'] ?>">
        <input type="hidden" name="coupon_id" id="coupon_id_input" value="">
        
        <label class="block text-sm font-bold text-gray-700">Enter UPI Transaction ID</label>
        <input type="text" name="txn_id" class="w-full border p-4 rounded-xl outline-none focus:ring-2 focus:ring-primary bg-white shadow-sm font-mono" required placeholder="e.g. 301234567890">
        <button type="submit" class="w-full bg-primary text-white p-4 rounded-xl font-black text-lg shadow-lg hover:bg-blue-800 transition">Submit Payment</button>
    </form>
</div>

<script>
function applyCoupon() {
    const code = document.getElementById('coupon_code').value;
    if(!code) return;
    const formData = new FormData();
    formData.append('action', 'apply_coupon');
    formData.append('code', code);

    fetch('buy.php?id=<?= $course_id ?>', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        const msgEl = document.getElementById('coupon_msg');
        if(data.status === 'success') {
            document.getElementById('display_price').innerText = '₹' + data.new_price;
            document.getElementById('final_price_input').value = data.new_price;
            document.getElementById('coupon_id_input').value = data.coupon_id; // Store ID to update DB later
            msgEl.innerText = "Coupon Applied Successfully!";
            msgEl.className = "text-sm mt-2 text-green-600 font-bold";
        } else {
            msgEl.innerText = data.msg;
            msgEl.className = "text-sm mt-2 text-red-500 font-bold";
        }
    });
}
</script>
</body></html>
