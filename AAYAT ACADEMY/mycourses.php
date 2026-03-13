<?php
require 'common/config.php';
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

// Fetch user's enrolled courses directly through a secure join
$stmt = $pdo->prepare("
    SELECT o.status, o.created_at, c.id as course_id, c.title, c.thumbnail, c.type 
    FROM orders o 
    JOIN courses c ON o.course_id = c.id 
    WHERE o.user_id = ? 
    ORDER BY o.id DESC
");
$stmt->execute([$_SESSION['user_id']]);
$enrollments = $stmt->fetchAll();

require 'common/header.php';
?>

<div class="p-4 max-w-4xl mx-auto pb-24">
    <h2 class="text-2xl font-black text-gray-800 mb-6 border-b pb-2"><i class="fas fa-graduation-cap text-primary"></i> My Learning</h2>

    <?php if(count($enrollments) === 0): ?>
        <div class="text-center py-12 bg-white rounded-2xl shadow-sm border">
            <i class="fas fa-book-open fa-3x text-gray-300 mb-4"></i>
            <h3 class="text-lg font-bold text-gray-600">You haven't enrolled in any courses yet.</h3>
            <a href="index.php" class="inline-block mt-4 bg-primary text-white px-6 py-2 rounded-xl font-bold shadow-md">Browse Courses</a>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach($enrollments as $course): ?>
            <div class="bg-white rounded-2xl shadow-sm border overflow-hidden flex flex-col relative">
                
                <div class="w-full aspect-video bg-gray-200 relative">
                    <?php if($course['thumbnail']): ?>
                        <img src="uploads/courses/<?= htmlspecialchars($course['thumbnail']) ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-primary bg-primary/10"><i class="fas fa-play fa-2x"></i></div>
                    <?php endif; ?>
                    
                    <span class="absolute top-2 right-2 bg-black/70 backdrop-blur-sm text-white text-xs px-2 py-1 rounded font-bold uppercase">
                        <?= $course['type'] ?>
                    </span>
                </div>

                <div class="p-4 flex-1 flex flex-col">
                    <h3 class="font-black text-gray-800 line-clamp-2 mb-3"><?= htmlspecialchars($course['title']) ?></h3>
                    
                    <div class="mb-4">
                        <?php if($course['status'] === 'approved'): ?>
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold"><i class="fas fa-check-circle"></i> Access Granted</span>
                        <?php elseif($course['status'] === 'pending'): ?>
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold"><i class="fas fa-clock"></i> Verification Pending</span>
                        <?php else: ?>
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold"><i class="fas fa-times-circle"></i> Payment Rejected</span>
                        <?php endif; ?>
                    </div>

                    <div class="mt-auto">
                        <?php if($course['status'] === 'approved'): ?>
                            <a href="watch.php?id=<?= $course['course_id'] ?>" class="block w-full text-center bg-primary text-white py-3 rounded-xl font-bold shadow hover:bg-blue-800 transition">
                                Continue Learning <i class="fas fa-arrow-right ml-1 text-sm"></i>
                            </a>
                        <?php else: ?>
                            <button class="w-full text-center bg-gray-100 text-gray-400 py-3 rounded-xl font-bold cursor-not-allowed" disabled>Locked</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php 
// Include bottom navigation logic if required
// require 'common/bottom.php'; 
?>
</body></html>
