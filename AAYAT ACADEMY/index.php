<?php
// index.php
require 'common/config.php';
if(!isset($_SESSION['user_id'])) { header("Location: welcome.php"); exit; }
require 'common/header.php';

// Fetch Banners from Database
$banners = $pdo->query("SELECT * FROM banners ORDER BY id DESC")->fetchAll();

// Fetch Latest 5 courses for the top scroll
$latest_courses = $pdo->query("SELECT * FROM courses ORDER BY id DESC LIMIT 5")->fetchAll();

// Fetch All other courses for the bottom grid
$all_courses = $pdo->query("SELECT * FROM courses ORDER BY id ASC")->fetchAll();
?>

<style>
/* Hide scrollbar for clean UI */
.no-scrollbar::-webkit-scrollbar { display: none; }
.no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<div class="p-4 pb-24">
    <form action="course.php" method="GET" class="relative mb-6 shadow-sm">
        <input type="text" name="search" placeholder="Search for courses, notes, etc..." class="w-full bg-white p-4 pl-12 rounded-2xl outline-none focus:ring-2 focus:ring-primary border border-gray-100 font-bold text-gray-700" required>
        <button type="submit" class="absolute left-4 top-4 w-6 h-6 flex items-center justify-center text-gray-400 hover:text-primary transition"><i class="fas fa-search"></i></button>
    </form>

    <?php if(count($banners) > 0): ?>
        <div id="bannerSlider" class="flex overflow-x-auto gap-4 pb-2 snap-x no-scrollbar mb-6 scroll-smooth">
            <?php foreach($banners as $b): ?>
                <div class="flex-none w-full sm:w-[90%] md:w-[70%] snap-center rounded-2xl overflow-hidden shadow-md">
                    <img src="uploads/banners/<?= htmlspecialchars($b['image']) ?>" class="w-full aspect-[2/1] object-cover">
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="w-full h-40 bg-gradient-to-r from-primary to-blue-500 rounded-2xl mb-8 flex flex-col items-center justify-center text-white shadow-md overflow-hidden relative">
           <h2 class="text-2xl font-black italic tracking-wider">LEARN & GROW</h2>
           <p class="text-sm font-bold opacity-90 mt-1">Best courses at lowest prices</p>
        </div>
    <?php endif; ?>

    <div class="flex justify-between items-end mb-4">
        <h2 class="text-xl font-black text-gray-800">New Arrivals</h2>
    </div>
    <div class="flex overflow-x-auto gap-4 pb-4 snap-x no-scrollbar mb-6">
        <?php foreach($latest_courses as $c): ?>
        <a href="course_detail.php?id=<?= $c['id'] ?>" class="flex-none w-72 bg-white rounded-2xl shadow-sm border border-gray-100 p-3 snap-start block hover:shadow-md transition">
            <div class="w-full aspect-video bg-gray-100 rounded-xl mb-3 overflow-hidden relative">
                <?php if($c['thumbnail']): ?>
                    <img src="uploads/courses/<?= htmlspecialchars($c['thumbnail']) ?>" class="w-full h-full object-cover">
                <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center text-primary/40"><i class="fas fa-play-circle fa-3x"></i></div>
                <?php endif; ?>
                <span class="absolute top-2 right-2 bg-black/80 backdrop-blur-sm text-white text-[10px] px-2 py-1 rounded-md font-bold uppercase tracking-widest shadow-sm">
                    <?= $c['type'] ?>
                </span>
            </div>
            
            <h3 class="font-black text-gray-800 line-clamp-2 text-sm mb-2 leading-snug"><?= htmlspecialchars($c['title']) ?></h3>
            
            <div class="flex justify-between items-center mt-2 pt-2 border-t border-gray-50">
                <div>
                    <?php if($c['price'] == 0): ?>
                        <span class="text-lg font-black text-green-600">FREE</span>
                    <?php else: ?>
                        <span class="text-lg font-black text-green-600">₹<?= $c['price'] ?></span>
                        <?php if($c['mrp'] > $c['price']): ?>
                            <span class="text-xs font-bold line-through text-gray-400 ml-1">₹<?= $c['mrp'] ?></span>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                <div class="bg-primary/10 text-primary w-8 h-8 rounded-full flex items-center justify-center font-bold"><i class="fas fa-arrow-right text-sm"></i></div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>

    <div class="flex justify-between items-end mb-4 border-t pt-6">
        <h2 class="text-xl font-black text-gray-800">Explore All Courses</h2>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
        <?php foreach($all_courses as $c): ?>
            <a href="course_detail.php?id=<?= $c['id'] ?>" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col group transition hover:shadow-lg p-3">
                <div class="w-full aspect-video bg-gray-200 relative overflow-hidden rounded-xl mb-3">
                    <?php if($c['thumbnail']): ?>
                        <img src="uploads/courses/<?= htmlspecialchars($c['thumbnail']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-primary bg-primary/10"><i class="fas fa-book-open fa-2x"></i></div>
                    <?php endif; ?>
                    <span class="absolute top-2 right-2 bg-primary text-white text-[10px] px-2 py-1 rounded shadow font-bold uppercase tracking-wider">
                        <?= $c['type'] ?>
                    </span>
                </div>
                
                <div class="flex-1 flex flex-col">
                    <h3 class="font-black text-gray-800 line-clamp-2 mb-2 leading-tight text-sm"><?= htmlspecialchars($c['title']) ?></h3>
                    
                    <div class="mt-auto pt-3 border-t flex justify-between items-end">
                        <div>
                            <?php if($c['price'] == 0): ?>
                                <span class="text-lg font-black text-green-600">FREE</span>
                            <?php else: ?>
                                <span class="text-lg font-black text-green-600">₹<?= $c['price'] ?></span>
                                <?php if($c['mrp'] > $c['price']): ?>
                                    <span class="text-xs font-bold line-through text-gray-400 block">₹<?= $c['mrp'] ?></span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        <button class="bg-primary/10 text-primary w-9 h-9 rounded-xl font-bold group-hover:bg-primary group-hover:text-white transition"><i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const slider = document.getElementById('bannerSlider');
    
    // Sirf tab slide kare jab 1 se zyada banner ho
    if (slider && slider.children.length > 1) {
        let slideInterval = setInterval(autoScroll, 3000); // 3 seconds per slide

        function autoScroll() {
            // Check if we reached the end
            const maxScrollLeft = slider.scrollWidth - slider.clientWidth;
            if (slider.scrollLeft >= maxScrollLeft - 5) { // 5px buffer
                slider.scrollTo({ left: 0, behavior: 'smooth' }); // Loop back to start
            } else {
                // Scroll by exactly one banner width + gap
                const slideWidth = slider.firstElementChild.clientWidth + 16; // 16px is gap-4
                slider.scrollBy({ left: slideWidth, behavior: 'smooth' });
            }
        }

        // UX: Pause auto-sliding when user touches or hovers (so it doesn't fight them)
        slider.addEventListener('touchstart', () => clearInterval(slideInterval), {passive: true});
        slider.addEventListener('touchend', () => { slideInterval = setInterval(autoScroll, 3000); }, {passive: true});
        
        slider.addEventListener('mouseenter', () => clearInterval(slideInterval));
        slider.addEventListener('mouseleave', () => { slideInterval = setInterval(autoScroll, 3000); });
    }
});
</script>

<?php require 'common/bottom.php'; ?>
