<div class="fixed bottom-0 left-0 w-full bg-white border-t border-gray-200 shadow-[0_-4px_10px_-2px_rgba(0,0,0,0.05)] z-50 md:hidden">
    <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
    
    <div class="flex justify-around items-center">
        <a href="index.php" class="flex flex-col items-center p-3 flex-1 <?= ($current_page == 'index.php') ? 'text-primary' : 'text-gray-400' ?>">
            <i class="fas fa-home text-xl mb-1"></i>
            <span class="text-[10px] font-bold">Home</span>
        </a>
        
        <a href="course.php" class="flex flex-col items-center p-3 flex-1 <?= ($current_page == 'course.php') ? 'text-primary' : 'text-gray-400' ?>">
            <i class="fas fa-search text-xl mb-1"></i>
            <span class="text-[10px] font-bold">Explore</span>
        </a>
        
        <a href="mycourses.php" class="flex flex-col items-center p-3 flex-1 <?= ($current_page == 'mycourses.php') ? 'text-primary' : 'text-gray-400' ?>">
            <i class="fas fa-book-open text-xl mb-1"></i>
            <span class="text-[10px] font-bold">My Learning</span>
        </a>
        
        <a href="profile.php" class="flex flex-col items-center p-3 flex-1 <?= ($current_page == 'profile.php') ? 'text-primary' : 'text-gray-400' ?>">
            <i class="fas fa-user text-xl mb-1"></i>
            <span class="text-[10px] font-bold">Profile</span>
        </a>
    </div>
</div>
</body>
</html>
