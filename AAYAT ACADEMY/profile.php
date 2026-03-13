<?php
require 'common/config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$user_id = $_SESSION['user_id'];

// Handle AJAX Profile Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    
    // Handle Password Update (Optional)
    $pass_sql = "";
    $params = [$name, $phone];
    if (!empty($_POST['password'])) {
        $pass_sql = ", password = ?";
        $params[] = password_hash($_POST['password'], PASSWORD_DEFAULT);
    }
    
    // Handle Avatar Upload
    $img_sql = "";
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
        $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
        $filename = 'user_' . $user_id . '_' . time() . '.' . $ext;
        $target = 'uploads/profiles/' . $filename;
        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target)) {
            $img_sql = ", profile_image = ?";
            $params[] = $filename;
            $_SESSION['profile_image'] = $filename; // Update session if you use it globally
        }
    }
    
    $params[] = $user_id;
    $stmt = $pdo->prepare("UPDATE users SET name = ?, phone = ? $pass_sql $img_sql WHERE id = ?");
    
    if ($stmt->execute($params)) {
        $_SESSION['user_name'] = $name;
        echo "Success";
    } else {
        echo "Failed to update profile.";
    }
    exit;
}

// Fetch Current User Data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

require 'common/header.php';
?>

<div class="p-4 max-w-md mx-auto pb-24">
    <div class="bg-primary text-white p-6 rounded-2xl shadow-lg text-center relative mb-8 mt-4">
        <h2 class="text-xl font-black tracking-wide">My Profile</h2>
        
        <div class="w-24 h-24 mx-auto rounded-full border-4 border-white bg-gray-200 mt-4 overflow-hidden relative shadow-md">
            <?php if($user['profile_image'] && $user['profile_image'] !== 'default.png'): ?>
                <img src="uploads/profiles/<?= htmlspecialchars($user['profile_image']) ?>" id="preview_img" class="w-full h-full object-cover">
            <?php else: ?>
                <div class="w-full h-full flex items-center justify-center text-primary bg-white"><i class="fas fa-user fa-3x"></i></div>
                <img src="" id="preview_img" class="w-full h-full object-cover absolute top-0 left-0 hidden">
            <?php endif; ?>
        </div>
        <p class="mt-3 font-bold text-lg"><?= htmlspecialchars($user['name']) ?></p>
        <p class="text-sm opacity-80"><?= htmlspecialchars($user['email']) ?></p>
    </div>

    <form id="profileForm" class="bg-white p-6 rounded-2xl shadow-sm border space-y-4">
        <input type="hidden" name="action" value="update_profile">
        
        <div>
            <label class="block text-xs font-bold text-gray-500 mb-1">Change Profile Picture</label>
            <input type="file" name="profile_image" accept="image/*" class="w-full border p-2 rounded-xl text-sm bg-gray-50 outline-none" onchange="previewImage(event)">
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-500 mb-1">Full Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" class="w-full border p-3 rounded-xl outline-none focus:ring-2 focus:ring-primary bg-gray-50" required>
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-500 mb-1">Phone Number</label>
            <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" class="w-full border p-3 rounded-xl outline-none focus:ring-2 focus:ring-primary bg-gray-50" required>
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-500 mb-1">Email Address (Cannot be changed)</label>
            <input type="email" value="<?= htmlspecialchars($user['email']) ?>" class="w-full border p-3 rounded-xl bg-gray-200 text-gray-500 cursor-not-allowed" disabled>
        </div>

        <div class="border-t pt-4 mt-2">
            <label class="block text-xs font-bold text-gray-500 mb-1">New Password (Leave blank to keep current)</label>
            <input type="password" name="password" placeholder="••••••••" class="w-full border p-3 rounded-xl outline-none focus:ring-2 focus:ring-primary bg-gray-50">
        </div>

        <button type="submit" class="w-full bg-primary text-white p-3 rounded-xl font-bold shadow-md hover:bg-blue-800 transition mt-4" id="saveBtn">Save Changes</button>
    </form>
    
    <div class="mt-6 text-center">
        <a href="logout.php" class="text-red-500 font-bold bg-red-50 px-6 py-2 rounded-xl inline-block"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>

<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function() {
        const output = document.getElementById('preview_img');
        output.src = reader.result;
        output.classList.remove('hidden');
    };
    reader.readAsDataURL(event.target.files[0]);
}

document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('saveBtn');
    btn.innerText = 'Saving...';
    
    const formData = new FormData(this);
    fetch('profile.php', { method: 'POST', body: formData })
    .then(res => res.text())
    .then(data => {
        if(data.trim() === 'Success') {
            alert("Profile Updated Successfully!");
            window.location.reload();
        } else {
            alert(data);
            btn.innerText = 'Save Changes';
        }
    });
});
</script>

<?php require 'common/bottom.php'; ?>
