<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>AAYAT ACADEMY</title>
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
<body class="bg-gray-50 text-gray-800 font-sans antialiased pb-20 md:pb-0">
    <header class="bg-primary text-white p-4 flex justify-between items-center shadow-md sticky top-0 z-50">
        <button class="text-2xl" id="mainSidebarToggle"><i class="fas fa-bars"></i></button>
        <h1 class="text-xl font-bold tracking-widest">AAYAT ACADEMY</h1>
        <a href="profile.php" class="w-9 h-9 rounded-full bg-white text-primary flex items-center justify-center shadow">
            <i class="fas fa-user"></i>
        </a>
    </header>

    <div id="mobileMenu" class="fixed inset-0 bg-primary/95 text-white z-[100] transform transition-transform duration-300 ease-in-out translate-x-full md:hidden">
        <div class="p-6">
            <div class="flex justify-between items-center mb-10 pb-4 border-b border-white/20">
                <h2 class="text-2xl font-black tracking-widest">MENU</h2>
                <button class="text-2xl text-white/70" id="closeMobileMenu"><i class="fas fa-times"></i></button>
            </div>
            
            <nav class="space-y-6 font-bold text-lg">
                <a href="index.php" class="block hover:text-white/80"><i class="fas fa-home w-8"></i> Home</a>
                <a href="course.php" class="block hover:text-white/80"><i class="fas fa-book w-8"></i> Courses</a>
                <a href="mycourses.php" class="block hover:text-white/80"><i class="fas fa-graduation-cap w-8"></i> My Learning</a>
                <a href="profile.php" class="block hover:text-white/80"><i class="fas fa-user-circle w-8"></i> My Profile</a>
                <a href="help.php" class="block hover:text-white/80"><i class="fas fa-headset w-8"></i> Help & Support</a>
                <a href="terms.php" class="block hover:text-white/80"><i class="fas fa-file-contract w-8"></i> Terms & Conditions</a>
            </nav>
            
            <div class="mt-16 pt-6 border-t border-white/20 text-center">
                <a href="logout.php" class="inline-block bg-white text-primary font-black px-6 py-2 rounded-xl shadow-lg"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>

<script>
    // JS to toggle Mobile Menu
    const toggleBtn = document.getElementById('mainSidebarToggle');
    const closeBtn = document.getElementById('closeMobileMenu');
    const mobileMenu = document.getElementById('mobileMenu');

    function toggleMenu() {
        mobileMenu.classList.toggle('translate-x-full');
    }

    if (toggleBtn) toggleBtn.addEventListener('click', toggleMenu);
    if (closeBtn) closeBtn.addEventListener('click', toggleMenu);
</script>
