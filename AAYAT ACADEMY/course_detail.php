<?php
require 'common/config.php';
$course_id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

if(!$course) die("Course not found");

// Check enrollment status if logged in
$enrollment = null;
if(isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT status FROM orders WHERE user_id = ? AND course_id = ?");
    $stmt->execute([$_SESSION['user_id'], $course_id]);
    $enrollment = $stmt->fetch();
}

require 'common/header.php';
?>

<div class="p-4 max-w-2xl mx-auto pb-24">
    <div class="w-full aspect-video bg-gray-200 rounded-2xl overflow-hidden shadow-md relative mb-6">
        <?php if($course['thumbnail']): ?>
            <img src="uploads/courses/<?= htmlspecialchars($course['thumbnail']) ?>" class="w-full h-full object-cover">
        <?php else: ?>
            <div class="w-full h-full flex items-center justify-center text-primary"><i class="fas fa-play-circle fa-4x"></i></div>
        <?php endif; ?>
        <span class="absolute top-3 right-3 bg-white text-primary font-bold px-3 py-1 rounded-lg shadow-lg text-sm uppercase">
            <?= htmlspecialchars($course['type']) ?> COURSE
        </span>
    </div>

    <h1 class="text-2xl font-black text-gray-800 mb-2"><?= htmlspecialchars($course['title']) ?></h1>
    
    <div class="flex items-center gap-3 mb-6 border-b pb-4">
        <span class="text-3xl font-black text-green-600">₹<?= $course['price'] ?></span>
        <span class="text-lg line-through text-gray-400">₹<?= $course['mrp'] ?></span>
        <?php 
            $discount = round((($course['mrp'] - $course['price']) / $course['mrp']) * 100);
            if($discount > 0) echo "<span class='bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold'>{$discount}% OFF</span>";
        ?>
    </div>

    <h3 class="text-lg font-bold text-gray-800 mb-2">About this Course</h3>
    <div class="text-gray-600 text-sm leading-relaxed whitespace-pre-line mb-8">
        <?= htmlspecialchars($course['description']) ?>
    </div>
</div>

<div class="fixed bottom-0 left-0 w-full bg-white p-4 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)] flex justify-center z-40 md:relative md:bg-transparent md:shadow-none md:p-0 md:mt-6 md:max-w-2xl md:mx-auto">
    <?php if(!$enrollment): ?>
        <?php if($course['price'] == 0): ?>
            <button class="w-full bg-primary text-white p-4 rounded-xl font-bold shadow-lg text-lg">Enroll for Free</button>
        <?php else: ?>
            <a href="buy.php?id=<?= $course['id'] ?>" class="w-full bg-primary text-white p-4 rounded-xl font-bold shadow-lg text-lg text-center block">Buy Course Now</a>
        <?php endif; ?>
    <?php else: ?>
        <?php if($enrollment['status'] === 'approved'): ?>
            <a href="watch.php?id=<?= $course['id'] ?>" class="w-full bg-green-600 text-white p-4 rounded-xl font-bold shadow-lg text-lg text-center block">Start Course</a>
        <?php elseif($enrollment['status'] === 'pending'): ?>
            <button class="w-full bg-yellow-500 text-white p-4 rounded-xl font-bold shadow-lg text-lg cursor-not-allowed" disabled>Approval Pending</button>
        <?php else: ?>
            <button class="w-full bg-red-500 text-white p-4 rounded-xl font-bold shadow-lg text-lg cursor-not-allowed" disabled>Payment Rejected</button>
        <?php endif; ?>
    <?php endif; ?>
</div>

</body></html>
