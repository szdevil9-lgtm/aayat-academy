<?php
// login.php
require 'common/config.php';

// Agar user pehle se login hai toh sidha home page par bhej do
if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// AJAX Handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    // SIGNUP LOGIC
    if ($action === 'register') {
        $name = $_POST['name']; 
        $email = $_POST['email']; 
        $phone = $_POST['phone']; 
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if($check->rowCount() > 0) { echo "Email already exists!"; exit; }
        
        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
        if($stmt->execute([$name, $email, $phone, $pass])) { 
            echo "Success"; 
        } else { 
            echo "Error creating account"; 
        }
        exit;
    }
    
    // LOGIN LOGIC
    if ($action === 'login') {
        $email = $_POST['email']; 
        $pass = $_POST['password'];
        
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($pass, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            echo "Success";
        } else {
            echo "Invalid email or password";
        }
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login - AAYAT ACADEMY</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: { colors: { primary: '#1E40AF', secondary: '#ffffff' } }
            }
        }
        
        // Anti-Piracy Measures
        document.addEventListener('contextmenu', event => event.preventDefault());
        document.addEventListener('selectstart', event => event.preventDefault());
        document.addEventListener('keydown', (e) => {
            if (e.ctrlKey && (e.key === 'u' || e.key === 's' || e.key === 'p')) e.preventDefault();
        });
    </script>
    <style>
        body { -webkit-user-select: none; user-select: none; touch-action: pan-y; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased flex items-center justify-center min-h-screen relative">
    
    <div class="absolute top-0 left-0 w-full h-1/3 bg-primary rounded-b-[3rem] -z-10 shadow-lg"></div>

    <div class="w-full max-w-sm px-4">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-black text-white tracking-widest drop-shadow-md">AAYAT ACADEMY</h1>
        </div>

        <div class="max-w-md mx-auto p-6 bg-white rounded-3xl shadow-xl">
            <div class="flex mb-6 border-b border-gray-100">
                <button id="tab-login" class="flex-1 pb-3 font-bold text-primary border-b-2 border-primary transition" onclick="switchTab('login')">Login</button>
                <button id="tab-signup" class="flex-1 pb-3 font-bold text-gray-400 transition" onclick="switchTab('signup')">Sign Up</button>
            </div>

            <form id="loginForm" class="space-y-4">
                <input type="hidden" name="action" value="login">
                <div class="relative">
                    <input type="email" name="email" placeholder="Email Address" class="w-full p-4 pl-12 border rounded-xl focus:ring-2 focus:ring-primary outline-none bg-gray-50/50 font-bold text-gray-700" required>
                    <i class="fas fa-envelope absolute left-4 top-5 text-gray-400"></i>
                </div>
                <div class="relative">
                    <input type="password" name="password" placeholder="Password" class="w-full p-4 pl-12 border rounded-xl focus:ring-2 focus:ring-primary outline-none bg-gray-50/50 font-bold text-gray-700" required>
                    <i class="fas fa-lock absolute left-4 top-5 text-gray-400"></i>
                </div>
                <button type="submit" class="w-full bg-primary text-white p-4 rounded-xl font-bold shadow-md hover:bg-blue-800 transition transform hover:-translate-y-0.5 active:scale-95">Secure Login</button>
            </form>

            <form id="signupForm" class="space-y-4 hidden">
                <input type="hidden" name="action" value="register">
                <div class="relative">
                    <input type="text" name="name" placeholder="Full Name" class="w-full p-4 pl-12 border rounded-xl outline-none focus:ring-2 focus:ring-primary bg-gray-50/50 font-bold text-gray-700" required>
                    <i class="fas fa-user absolute left-4 top-5 text-gray-400"></i>
                </div>
                <div class="relative">
                    <input type="email" name="email" placeholder="Email Address" class="w-full p-4 pl-12 border rounded-xl outline-none focus:ring-2 focus:ring-primary bg-gray-50/50 font-bold text-gray-700" required>
                    <i class="fas fa-envelope absolute left-4 top-5 text-gray-400"></i>
                </div>
                <div class="relative">
                    <input type="tel" name="phone" placeholder="Phone Number" class="w-full p-4 pl-12 border rounded-xl outline-none focus:ring-2 focus:ring-primary bg-gray-50/50 font-bold text-gray-700" required>
                    <i class="fas fa-phone absolute left-4 top-5 text-gray-400"></i>
                </div>
                <div class="relative">
                    <input type="password" name="password" placeholder="Password" class="w-full p-4 pl-12 border rounded-xl outline-none focus:ring-2 focus:ring-primary bg-gray-50/50 font-bold text-gray-700" required>
                    <i class="fas fa-lock absolute left-4 top-5 text-gray-400"></i>
                </div>
                <button type="submit" class="w-full bg-primary text-white p-4 rounded-xl font-bold shadow-md hover:bg-blue-800 transition transform hover:-translate-y-0.5 active:scale-95">Create Account</button>
            </form>
            
            <div id="msg" class="mt-4 text-center text-sm font-bold"></div>
        </div>
    </div>

<script>
function switchTab(tab) {
    document.getElementById('loginForm').classList.toggle('hidden', tab !== 'login');
    document.getElementById('signupForm').classList.toggle('hidden', tab !== 'signup');
    
    document.getElementById('tab-login').className = tab === 'login' ? 'flex-1 pb-3 font-bold text-primary border-b-2 border-primary transition' : 'flex-1 pb-3 font-bold text-gray-400 transition';
    document.getElementById('tab-signup').className = tab === 'signup' ? 'flex-1 pb-3 font-bold text-primary border-b-2 border-primary transition' : 'flex-1 pb-3 font-bold text-gray-400 transition';
    
    // Naya tab kholne par message clear kar do
    document.getElementById('msg').innerText = '';
    document.getElementById('msg').className = 'mt-4 text-center text-sm font-bold';
}

// Handle Login
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    fetch('login.php', { method: 'POST', body: new FormData(this) })
    .then(res => res.text())
    .then(data => {
        if(data.trim() === 'Success') { 
            window.location.href = 'index.php'; 
        } else { 
            const msgEl = document.getElementById('msg');
            msgEl.innerText = data; 
            msgEl.className = 'mt-4 text-center text-sm font-bold text-red-500';
        }
    });
});

// Handle Signup
document.getElementById('signupForm').addEventListener('submit', function(e) {
    e.preventDefault();
    fetch('login.php', { method: 'POST', body: new FormData(this) })
    .then(res => res.text())
    .then(data => {
        const msgEl = document.getElementById('msg');
        if(data.trim() === 'Success') { 
            // Success message in green
            msgEl.innerText = "Account Created Successfully! Please Login.";
            msgEl.className = 'mt-4 text-center text-sm font-black text-green-600 bg-green-50 p-2 rounded-lg border border-green-200';
            
            // Form clear karke login tab me bhej do
            this.reset();
            switchTab('login');
            
            // Note: Message will stay on login tab so user knows it was successful
            const loginMsgEl = document.getElementById('msg');
            loginMsgEl.innerText = "Account Created Successfully! Please Login.";
            loginMsgEl.className = 'mt-4 text-center text-sm font-black text-green-600 bg-green-50 p-2 rounded-lg border border-green-200';
            
        } else { 
            // Error message in red
            msgEl.innerText = data; 
            msgEl.className = 'mt-4 text-center text-sm font-bold text-red-500';
        }
    });
});
</script>
</body></html>
