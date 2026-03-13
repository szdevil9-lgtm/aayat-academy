<?php
// admin/banner.php
require '../common/config.php';

$pdo->exec("CREATE TABLE IF NOT EXISTS banners (id INT AUTO_INCREMENT PRIMARY KEY, image VARCHAR(255))");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_banner') {
    if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['banner_image']['name'], PATHINFO_EXTENSION));
        $filename = uniqid('banner_') . '.' . $ext;
        $target = '../uploads/banners/' . $filename;
        
        if(move_uploaded_file($_FILES['banner_image']['tmp_name'], $target)) {
            $pdo->prepare("INSERT INTO banners (image) VALUES (?)")->execute([$filename]);
            echo "Success"; exit;
        }
    }
    echo "Error uploading image."; exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("SELECT image FROM banners WHERE id = ?");
    $stmt->execute([$id]);
    $banner = $stmt->fetch();
    if($banner && file_exists('../uploads/banners/' . $banner['image'])) {
        unlink('../uploads/banners/' . $banner['image']);
    }
    $pdo->prepare("DELETE FROM banners WHERE id = ?")->execute([$id]);
    header("Location: banner.php"); exit;
}

$banners = $pdo->query("SELECT * FROM banners ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Manage Banners - AAYAT ACADEMY</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>tailwind.config={theme:{extend:{colors:{primary:'#1E40AF'}}}}</script>
    <style>
        html, body { height: 100%; overscroll-behavior-y: none; }
    </style>
</head>
<body class="bg-gray-50 flex h-[100dvh] overflow-hidden font-sans relative">

<?php include 'common/sidebar.php'; ?>

<div class="flex-1 flex flex-col h-full overflow-hidden w-full relative z-10">
    <header class="bg-white p-4 shadow-sm font-bold text-gray-700 flex items-center gap-4 shrink-0">
        <button class="md:hidden text-2xl text-primary" onclick="toggleAdminSidebar()"><i class="fas fa-bars"></i></button>
        <span class="font-black tracking-widest uppercase">App Banners</span>
    </header>

    <main class="flex-1 p-4 md:p-6 overflow-y-auto w-full pb-20 flex flex-col lg:flex-row gap-6">
        
        <div class="w-full lg:w-1/3 bg-white p-6 rounded-2xl shadow-sm border h-fit shrink-0">
            <h2 class="text-lg font-black text-gray-800 mb-4"><i class="fas fa-image text-primary"></i> Upload Banner</h2>
            <form id="bannerForm" class="space-y-4">
                <input type="hidden" name="action" value="add_banner">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Select Image (Ratio 2:1 Recommended)</label>
                    <input type="file" name="banner_image" accept="image/*" class="w-full border p-2 rounded-xl text-sm bg-gray-50" required>
                </div>
                <button type="submit" id="uploadBtn" class="w-full bg-primary text-white p-3 rounded-xl font-bold shadow-md hover:bg-blue-800 transition">Upload Banner</button>
            </form>
        </div>

        <div class="w-full lg:w-2/3 bg-white rounded-2xl shadow-sm border overflow-hidden h-fit shrink-0">
            <div class="p-4 border-b bg-gray-50 font-black text-gray-700">Active Banners</div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4">
                <?php foreach($banners as $b): ?>
                <div class="relative rounded-xl overflow-hidden shadow-sm border group">
                    <img src="../uploads/banners/<?= htmlspecialchars($b['image']) ?>" class="w-full h-32 object-cover">
                    <a href="banner.php?delete=<?= $b['id'] ?>" onclick="return confirm('Delete this banner?')" class="absolute top-2 right-2 bg-red-600 text-white w-8 h-8 flex items-center justify-center rounded-lg shadow-lg opacity-100 md:opacity-0 group-hover:opacity-100 transition"><i class="fas fa-trash"></i></a>
                </div>
                <?php endforeach; ?>
                <?php if(count($banners) === 0): ?>
                    <div class="col-span-full py-8 text-center text-gray-400 font-bold">No banners uploaded.</div>
                <?php endif; ?>
            </div>
        </div>

    </main>
</div>

<script>
document.getElementById('bannerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('uploadBtn');
    btn.innerText = 'Uploading...'; btn.disabled = true;
    const formData = new FormData(this);
    fetch('banner.php', { method: 'POST', body: formData })
    .then(res => res.text())
    .then(data => {
        if(data.trim() === 'Success') window.location.reload();
        else { alert(data); btn.innerText = 'Upload Banner'; btn.disabled = false; }
    });
});
</script>
</body></html>
