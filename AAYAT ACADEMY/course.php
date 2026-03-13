<?php
// course.php
require 'common/config.php';
require 'common/header.php';

// Filtering & Search Logic
$type_filter = $_GET['type'] ?? '';
$sort_filter = $_GET['sort'] ?? 'latest';
$search_query = $_GET['search'] ?? '';

$query = "SELECT * FROM courses WHERE 1=1 ";
$params = [];

// Apply Search Filter
if (!empty($search_query)) {
    $query .= "AND title LIKE ? ";
    $params[] = "%" . $search_query . "%";
}

// Apply Type Filter
if ($type_filter === 'video' || $type_filter === 'pdf') {
    $query .= "AND type = ? ";
    $params[] = $type_filter;
}

// Apply Sorting
if ($sort_filter === 'price_low') {
    $query .= "ORDER BY price ASC";
} elseif ($sort_filter === 'price_high') {
    $query .= "ORDER BY price DESC";
} else {
    $query .= "ORDER BY id DESC"; // Latest
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$courses = $stmt->fetchAll();
?>

<div class="p-4 max-w-6xl mx-auto pb-24">
    <h2 class="text-2xl font-black text-gray-800 mb-4">
        <?= !empty($search_query) ? "Results for '" . htmlspecialchars($search_query) . "'" : "Explore Courses" ?>
    </h2>

    <form method="GET" class="mb-6" id="filterForm">
        
        <div class="relative shadow-sm mb-4">
            <input type="text" name="search" value="<?= htmlspecialchars($search_query) ?>" placeholder="Search courses, notes..." class="w-full bg-white p-4 pl-12 rounded-2xl outline-none focus:ring-2 focus:ring-primary border border-gray-100 font-bold text-gray-700">
            <button type="submit" class="absolute left-4 top-4 w-6 h-6 flex items-center justify-center text-gray-400 hover:text-primary transition"><i class="fas fa-search"></i></button>
        </div>

        <div class="flex flex-wrap gap-2">
            <select name="type" class="bg-white border p-3 rounded-xl shadow-sm outline-none font-bold text-sm" onchange="document.getElementById('filterForm').submit()">
                <option value="">All Categories</option>
                <option value="video" <?= $type_filter === 'video' ? 'selected' : '' ?>>Video Courses</option>
                <option value="pdf" <?= $type_filter === 'pdf' ? 'selected' : '' ?>>PDF Notes</option>
            </select>

            <select name="sort" class="bg-white border p-3 rounded-xl shadow-sm outline-none font-bold text-sm" onchange="document.getElementById('filterForm').submit()">
                <option value="latest" <?= $sort_filter === 'latest' ? 'selected' : '' ?>>Latest Uploads</option>
                <option value="price_low" <?= $sort_filter === 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
                <option value="price_high" <?= $sort_filter === 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
            </select>
            
            <?php if(!empty($search_query) || !empty($type_filter) || $sort_filter !== 'latest'): ?>
                <a href="course.php" class="bg-red-50 text-red-500 font-bold p-3 rounded-xl shadow-sm text-sm flex items-center"><i class="fas fa-times mr-1"></i> Clear</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
        <?php foreach($courses as $c): ?>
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

        <?php if(count($courses) === 0): ?>
            <div class="col-span-full py-12 text-center text-gray-400 bg-white rounded-3xl border border-gray-100 shadow-sm">
                <i class="fas fa-search fa-3x mb-3 opacity-50"></i>
                <h3 class="font-black text-lg text-gray-600">No courses found</h3>
                <p class="font-bold text-sm mt-1">Try searching with a different keyword.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require 'common/bottom.php'; ?>
