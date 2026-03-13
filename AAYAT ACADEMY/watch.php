<?php
require 'common/config.php';
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$course_id = $_GET['id'] ?? 0;

// 1. Verify Ownership & Approval
$stmt = $pdo->prepare("SELECT status FROM orders WHERE user_id = ? AND course_id = ? AND status = 'approved'");
$stmt->execute([$_SESSION['user_id'], $course_id]);
if($stmt->rowCount() === 0) {
    die("<div style='padding:20px; text-align:center; font-family:sans-serif;'><h2>Access Denied</h2><p>You must purchase this course and have an approved order to view it.</p><a href='index.php'>Go Back</a></div>");
}

// 2. Fetch Chapters & Content
$chapters = $pdo->prepare("SELECT * FROM chapters WHERE course_id = ?");
$chapters->execute([$course_id]);
$chapter_list = $chapters->fetchAll();

$media_file = '';
$media_type = '';

if(isset($_GET['vid'])) {
    $stmt = $pdo->prepare("SELECT file FROM videos WHERE id = ?");
    $stmt->execute([$_GET['vid']]);
    $media_file = 'uploads/videos/' . $stmt->fetchColumn();
    $media_type = 'video';
} elseif (isset($_GET['pdf'])) {
    $stmt = $pdo->prepare("SELECT file FROM pdfs WHERE id = ?");
    $stmt->execute([$_GET['pdf']]);
    $media_file = 'uploads/pdfs/' . $stmt->fetchColumn();
    $media_type = 'pdf';
}

require 'common/header.php';
?>
<style>
    .no-select { user-select: none; -webkit-user-select: none; }
    video::-webkit-media-controls-enclosure { overflow:hidden; }
    video::-webkit-media-controls-panel { width: calc(100% + 30px); } /* hide download button in chromium */
</style>

<div class="flex flex-col md:flex-row h-[calc(100vh-64px)] overflow-hidden bg-gray-900 text-white no-select">
    
    <div class="flex-1 bg-black flex flex-col relative" id="player-container">
        <?php if($media_type === 'video' && file_exists($media_file)): ?>
            <video src="<?= $media_file ?>" controls controlsList="nodownload" disablePictureInPicture class="w-full h-full outline-none" id="course-player"></video>
            <div class="absolute top-4 right-4 opacity-30 text-xs font-bold pointer-events-none"><?= $_SESSION['user_name'] ?></div>
        <?php elseif($media_type === 'pdf' && file_exists($media_file)): ?>
            <iframe src="<?= $media_file ?>#toolbar=0&navpanes=0" class="w-full h-full border-none"></iframe>
            <div class="absolute inset-0 z-10 pointer-events-none" style="background: transparent;"></div> <?php else: ?>
            <div class="flex-1 flex items-center justify-center flex-col text-gray-500">
                <i class="fas fa-play-circle fa-4x mb-4"></i>
                <p>Select a lesson from the menu to start</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="w-full md:w-80 bg-gray-800 border-l border-gray-700 flex flex-col h-64 md:h-full z-20 shadow-2xl overflow-y-auto">
        <div class="p-4 bg-gray-900 border-b border-gray-700 font-bold text-lg sticky top-0 z-10">
            Course Content
        </div>
        
        <div class="p-2 space-y-2">
            <?php foreach($chapter_list as $chap): ?>
                <div class="bg-gray-700 rounded-lg overflow-hidden">
                    <button class="w-full p-3 text-left font-bold text-sm flex justify-between items-center outline-none" onclick="this.nextElementSibling.classList.toggle('hidden')">
                        <?= htmlspecialchars($chap['title']) ?>
                        <i class="fas fa-chevron-down text-xs"></i>
                    </button>
                    <div class="hidden bg-gray-800 border-t border-gray-600">
                        <?php 
                            $vids = $pdo->prepare("SELECT * FROM videos WHERE chapter_id = ?");
                            $vids->execute([$chap['id']]);
                            foreach($vids->fetchAll() as $vid): 
                        ?>
                            <a href="watch.php?id=<?= $course_id ?>&vid=<?= $vid['id'] ?>" class="block p-3 pl-6 text-sm hover:bg-primary/50 border-b border-gray-700/50 flex items-center gap-3 <?= (isset($_GET['vid']) && $_GET['vid'] == $vid['id']) ? 'bg-primary/50 text-white font-bold' : 'text-gray-300' ?>">
                                <i class="fas fa-play-circle text-primary text-xs"></i> <?= htmlspecialchars($vid['title']) ?>
                            </a>
                        <?php endforeach; ?>
                        
                        <?php 
                            $pdfs = $pdo->prepare("SELECT * FROM pdfs WHERE chapter_id = ?");
                            $pdfs->execute([$chap['id']]);
                            foreach($pdfs->fetchAll() as $pdf): 
                        ?>
                            <a href="watch.php?id=<?= $course_id ?>&pdf=<?= $pdf['id'] ?>" class="block p-3 pl-6 text-sm hover:bg-red-500/50 border-b border-gray-700/50 flex items-center gap-3 <?= (isset($_GET['pdf']) && $_GET['pdf'] == $pdf['id']) ? 'bg-red-500/50 text-white font-bold' : 'text-gray-300' ?>">
                                <i class="fas fa-file-pdf text-red-400 text-xs"></i> <?= htmlspecialchars($pdf['title']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
    // Advanced Right-Click and Key-binding protection
    document.addEventListener('contextmenu', event => event.preventDefault());
    window.addEventListener('keydown', function(e) {
        if(e.ctrlKey && (e.key === 's' || e.key === 'p' || e.key === 'u')) e.preventDefault();
        if(e.key === 'F12') e.preventDefault();
    });
</script>
</body></html>
