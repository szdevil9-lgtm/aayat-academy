<div id="mobileSidebarOverlay" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden" onclick="toggleAdminSidebar()"></div>

<div id="adminSidebar" class="w-64 bg-white shadow-xl h-full flex flex-col fixed inset-y-0 left-0 z-50 transform -translate-x-full transition-transform duration-300 md:relative md:translate-x-0">
    <div class="p-6 bg-primary text-white font-black text-xl text-center tracking-widest flex justify-between items-center">
        <span>AAYAT ADMIN</span>
        <button class="md:hidden text-white text-2xl" onclick="toggleAdminSidebar()"><i class="fas fa-times"></i></button>
    </div>
    <nav class="flex-1 p-4 space-y-2 overflow-y-auto text-sm font-bold text-gray-600">
        <a href="index.php" class="block p-3 rounded-xl hover:bg-primary/10 hover:text-primary transition-colors"><i class="fas fa-home w-6"></i> Dashboard</a>
        <a href="banner.php" class="block p-3 rounded-xl hover:bg-primary/10 hover:text-primary transition-colors"><i class="fas fa-image w-6"></i> Banners</a>
        <a href="course.php" class="block p-3 rounded-xl hover:bg-primary/10 hover:text-primary transition-colors"><i class="fas fa-book-open w-6"></i> Courses</a>
        <a href="chapter.php" class="block p-3 rounded-xl hover:bg-primary/10 hover:text-primary transition-colors"><i class="fas fa-list w-6"></i> Chapters</a>
        <a href="pdf.php" class="block p-3 rounded-xl hover:bg-primary/10 hover:text-primary transition-colors"><i class="fas fa-file-pdf w-6"></i> PDFs</a>
        <a href="video.php" class="block p-3 rounded-xl hover:bg-primary/10 hover:text-primary transition-colors"><i class="fas fa-video w-6"></i> Videos</a>
        <a href="payments.php" class="block p-3 rounded-xl hover:bg-primary/10 hover:text-primary transition-colors"><i class="fas fa-rupee-sign w-6"></i> Payments</a>
        <a href="orders.php" class="block p-3 rounded-xl hover:bg-primary/10 hover:text-primary transition-colors"><i class="fas fa-shopping-cart w-6"></i> Orders</a>
        <a href="users.php" class="block p-3 rounded-xl hover:bg-primary/10 hover:text-primary transition-colors"><i class="fas fa-users w-6"></i> Users</a>
        <a href="coupon.php" class="block p-3 rounded-xl hover:bg-primary/10 hover:text-primary transition-colors"><i class="fas fa-ticket-alt w-6"></i> Coupons</a>
        <a href="settings.php" class="block p-3 rounded-xl hover:bg-primary/10 hover:text-primary transition-colors"><i class="fas fa-cog w-6"></i> Settings</a>
    </nav>
    <div class="p-4 border-t">
        <a href="logout.php" class="block text-center bg-red-50 text-red-600 font-bold p-3 rounded-xl hover:bg-red-100"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>

<script>
    function toggleAdminSidebar() {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('mobileSidebarOverlay');
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
</script>
