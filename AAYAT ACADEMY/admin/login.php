<?php
// admin/login.php
require '../common/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        echo "Success";
    } else {
        echo "Invalid username or password";
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - AAYAT ACADEMY</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>tailwind.config={theme:{extend:{colors:{primary:'#1E40AF'}}}}</script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-3xl shadow-xl w-full max-w-sm">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-black text-primary tracking-widest">ADMIN PANEL</h1>
        </div>
        
        <form id="adminLoginForm" class="space-y-5">
            <div class="relative">
                <input type="text" name="username" placeholder="Username" class="w-full p-4 pl-12 border rounded-xl bg-gray-50 outline-none focus:ring-2 focus:ring-primary" required>
                <i class="fas fa-user absolute left-4 top-5 text-gray-400"></i>
            </div>
            
            <div class="relative">
                <input type="password" name="password" placeholder="Password" class="w-full p-4 pl-12 border rounded-xl bg-gray-50 outline-none focus:ring-2 focus:ring-primary" required>
                <i class="fas fa-lock absolute left-4 top-5 text-gray-400"></i>
            </div>
            
            <button type="submit" class="w-full bg-primary text-white p-4 rounded-xl font-bold shadow-md hover:bg-blue-800 transition">Secure Login</button>
        </form>
        
        <div id="msg" class="mt-4 text-center font-bold text-red-500 text-sm"></div>
    </div>

    <script>
    document.getElementById('adminLoginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const msgEl = document.getElementById('msg');
        msgEl.innerText = 'Authenticating...';
        
        const formData = new FormData(this);
        fetch('login.php', { method: 'POST', body: formData })
        .then(res => res.text())
        .then(data => {
            if(data.trim() === 'Success') { 
                window.location.href = 'index.php'; 
            } else { 
                msgEl.innerText = data; 
            }
        });
    });
    </script>
</body>
</html>
