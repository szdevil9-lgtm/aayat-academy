<?php
// welcome.php
session_start();
// Agar user pehle se login hai, toh sidha home page par bhej do
if(isset($_SESSION['user_id'])) { 
    header("Location: index.php"); 
    exit; 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Welcome - AAYAT ACADEMY</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>tailwind.config={theme:{extend:{colors:{primary:'#1E40AF'}}}}</script>
    <style>
        body { -webkit-user-select: none; user-select: none; touch-action: pan-y; }
        /* Fade-in Animation */
        .fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        @keyframes fadeInUp {
            to { opacity: 1; transform: translateY(0); }
        }
        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; }
    </style>
</head>
<body class="bg-white flex flex-col h-[100dvh] overflow-hidden font-sans">
    
    <div class="absolute top-0 left-0 w-full h-64 bg-gradient-to-br from-primary/10 to-transparent -z-10 rounded-b-[100px]"></div>

    <div class="flex-1 flex flex-col items-center justify-center p-6 text-center z-10 mt-10">
        
        <div class="w-32 h-32 bg-primary/10 rounded-[2rem] flex items-center justify-center mb-8 shadow-inner fade-in-up shadow-lg">
            <i class="fas fa-graduation-cap text-6xl text-primary transform -rotate-12"></i>
        </div>
        
        <h1 class="text-4xl font-black text-gray-800 tracking-tight mb-3 fade-in-up delay-100">
            AAYAT <span class="text-primary">ACADEMY</span>
        </h1>
        
        <p class="text-gray-500 font-bold text-sm max-w-[250px] leading-relaxed fade-in-up delay-200 mx-auto">
            Learn from the best, anytime, anywhere. Unlock your potential today!
        </p>
    </div>

    <div class="p-6 bg-white rounded-t-[2.5rem] shadow-[0_-10px_40px_rgba(0,0,0,0.06)] border-t border-gray-50 fade-in-up delay-300 z-20 pb-10">
        <div class="space-y-4 max-w-sm mx-auto">
            <a href="login.php" class="block w-full bg-primary text-white text-center p-4 rounded-2xl font-black text-lg shadow-lg shadow-primary/30 hover:bg-blue-800 transition transform hover:-translate-y-1 active:scale-95">
                Let's Get Started <i class="fas fa-arrow-right ml-2"></i>
            </a>
            
            <a href="login.php" class="block w-full text-primary bg-primary/5 text-center p-4 rounded-2xl font-bold text-sm hover:bg-primary/10 transition">
                I already have an account
            </a>
        </div>
        <p class="text-center text-[10px] font-bold text-gray-400 mt-6 uppercase tracking-widest">
            By continuing, you agree to our Terms
        </p>
    </div>

</body>
</html>
