<?php
// admin/settings.php
require '../common/config.php';

// Failsafe: Automatically add upi_qr column to database and create folder
try { $pdo->exec("ALTER TABLE settings ADD COLUMN upi_qr VARCHAR(255) DEFAULT NULL"); } catch (PDOException $e) {}
if (!is_dir('../uploads/qr')) { mkdir('../uploads/qr', 0777, true); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_settings') {
    $app_name = $_POST['app_name'];
    $upi_id = $_POST['upi_id'];
    $support_email = $_POST['support_email'];
    $support_phone = $_POST['support_phone'];
    $terms = $_POST['terms'];

    // Update text settings
    $stmt = $pdo->prepare("UPDATE settings SET app_name = ?, upi_id = ?, support_email = ?, support_phone = ?, terms = ? WHERE id = 1");
    $stmt->execute([$app_name, $upi_id, $support_email, $support_phone, $terms]);

    // Handle QR Image Upload
    if (isset($_FILES['upi_qr']) && $_FILES['upi_qr']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['upi_qr']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
            $qr_name = 'qr_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['upi_qr']['tmp_name'], '../uploads/qr/' . $qr_name)) {
                $pdo->prepare("UPDATE settings SET upi_qr = ? WHERE id = 1")->execute([$qr_name]);
            }
        }
    }
    echo "Success"; exit;
}

$settings = $pdo->query("SELECT * FROM settings LIMIT 1")->fetch();
if(!$settings) {
    $pdo->query("INSERT INTO settings (id) VALUES (1)");
    $settings = $pdo->query("SELECT * FROM settings LIMIT 1")->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Global Settings - AAYAT ACADEMY</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>tailwind.config={theme:{extend:{colors:{primary:'#1E40AF'}}}}</script>
</head>
<body class="bg-gray-50 flex h-[100dvh] overflow-hidden font-sans relative">

<?php include 'common/sidebar.php'; ?>

<div class="flex-1 flex flex-col h-full overflow-hidden w-full relative z-10">
    <header class="bg-white p-4 shadow-sm font-bold text-gray-700 flex items-center gap-4 shrink-0">
        <button class="md:hidden text-2xl text-primary" onclick="toggleAdminSidebar()"><i class="fas fa-bars"></i></button>
        <h1 class="font-black tracking-widest text-gray-800">GLOBAL SETTINGS</h1>
    </header>

    <main class="flex-1 p-4 md:p-6 overflow-y-auto w-full pb-20">
        <div class="max-w-3xl mx-auto bg-white p-4 md:p-6 rounded-2xl shadow-sm border">
            <form id="settingsForm" class="space-y-6">
                <input type="hidden" name="action" value="update_settings">
                
                <h3 class="text-lg font-black border-b pb-2 text-gray-800"><i class="fas fa-cog text-primary"></i> Application Data</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1">App/Website Name</label>
                        <input type="text" name="app_name" value="<?= htmlspecialchars($settings['app_name']) ?>" class="w-full border p-3 rounded-xl outline-none focus:ring-2 focus:ring-primary bg-gray-50" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1">UPI ID</label>
                        <input type="text" name="upi_id" value="<?= htmlspecialchars($settings['upi_id']) ?>" class="w-full border p-3 rounded-xl outline-none focus:ring-2 focus:ring-primary bg-gray-50" required>
                    </div>
                </div>

                <h3 class="text-lg font-black border-b pb-2 text-gray-800 pt-4"><i class="fas fa-qrcode text-primary"></i> UPI QR Code</h3>
                <div class="flex flex-col md:flex-row gap-4 items-start">
                    <?php if(!empty($settings['upi_qr'])): ?>
                        <img src="../uploads/qr/<?= $settings['upi_qr'] ?>" class="w-24 h-24 rounded-lg shadow-sm border object-cover">
                    <?php else: ?>
                        <div class="w-24 h-24 rounded-lg shadow-sm border bg-gray-100 flex items-center justify-center text-gray-400"><i class="fas fa-image fa-2x"></i></div>
                    <?php endif; ?>
                    <div class="flex-1 w-full">
                        <label class="block text-xs font-bold text-gray-500 mb-1">Upload New QR Code (JPG/PNG)</label>
                        <input type="file" name="upi_qr" accept="image/png, image/jpeg" class="w-full border p-2 rounded-xl text-sm bg-gray-50 outline-none">
                    </div>
                </div>

                <h3 class="text-lg font-black border-b pb-2 text-gray-800 pt-4"><i class="fas fa-headset text-primary"></i> Support Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1">Support Email</label>
                        <input type="email" name="support_email" value="<?= htmlspecialchars($settings['support_email']) ?>" class="w-full border p-3 rounded-xl outline-none focus:ring-2 focus:ring-primary bg-gray-50" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1">Support Phone</label>
                        <input type="text" name="support_phone" value="<?= htmlspecialchars($settings['support_phone']) ?>" class="w-full border p-3 rounded-xl outline-none focus:ring-2 focus:ring-primary bg-gray-50" required>
                    </div>
                </div>

                <h3 class="text-lg font-black border-b pb-2 text-gray-800 pt-4"><i class="fas fa-file-contract text-primary"></i> Terms & Policies</h3>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Terms (HTML Supported)</label>
                    <textarea name="terms" rows="6" class="w-full border p-3 rounded-xl outline-none focus:ring-2 focus:ring-primary bg-gray-50"><?= htmlspecialchars($settings['terms']) ?></textarea>
                </div>

                <button type="submit" id="saveBtn" class="w-full md:w-auto bg-primary text-white px-8 py-3 rounded-xl font-bold shadow-md hover:bg-blue-800 transition">Save Settings</button>
            </form>
        </div>
    </main>
</div>

<script>
document.getElementById('settingsForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('saveBtn');
    btn.innerText = 'Saving...';
    
    const formData = new FormData(this);
    fetch('settings.php', { method: 'POST', body: formData })
    .then(res => res.text())
    .then(data => {
        if(data.trim() === 'Success') { window.location.reload(); } 
        else { alert(data); btn.innerText = 'Save Settings'; }
    });
});
</script>
</body></html>
