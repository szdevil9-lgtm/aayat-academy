<?php
// admin/video.php
require '../common/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_video') {
    $chapter_id = $_POST['chapter_id']; $title = $_POST['title'];

    if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['video_file']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['mp4', 'webm', 'ogg'])) { echo "Error: Only MP4/WEBM/OGG."; exit; }
        
        $file_name = uniqid('vid_') . '.' . $ext;
        if(move_uploaded_file($_FILES['video_file']['tmp_name'], '../uploads/videos/' . $file_name)) {
            $pdo->prepare("INSERT INTO videos (chapter_id, title, file) VALUES (?, ?, ?)")->execute([$chapter_id, $title, $file_name]);
            echo "Success"; exit;
        }
    }
    echo "Error uploading. Check size limits."; exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $vid = $pdo->prepare("SELECT file FROM videos WHERE id = ?"); $vid->execute([$id]); $res = $vid->fetch();
    if($res && file_exists('../uploads/videos/' . $res['file'])) unlink('../uploads/videos/' . $res['file']);
    $pdo->prepare("DELETE FROM videos WHERE id = ?")->execute([$id]);
    header("Location: video.php"); exit;
}

$chapters = $pdo->query("SELECT ch.id, ch.title as chapter_title, c.title as course_title FROM chapters ch JOIN courses c ON ch.course_id = c.id ORDER BY c.title ASC")->fetchAll();
$videos = $pdo->query("SELECT v.*, ch.title as chapter_title, c.title as course_title FROM videos v JOIN chapters ch ON v.chapter_id = ch.id JOIN courses c ON ch.course_id = c.id ORDER BY v.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Manage Videos - AAYAT ACADEMY</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>tailwind.config={theme:{extend:{colors:{primary:'#1E40AF'}}}}</script>
</head>
<body class="bg-gray-50 flex h-[100dvh] overflow-hidden font-sans relative">

<?php include 'common/sidebar.php'; ?>

<div class="flex-1 flex flex-col h-full overflow-hidden w-full relative z-10">
    <header class="bg-white p-4 shadow-sm font-bold text-gray-700 flex items-center gap-4 shrink-0">
        <button class="md:hidden text-2xl text-primary" onclick="toggleAdminSidebar()"><i class="fas fa-bars"></i></button>
        <span class="font-black tracking-widest uppercase truncate">Video Lessons</span>
    </header>

    <main class="flex-1 p-4 md:p-6 overflow-y-auto w-full pb-20 flex flex-col lg:flex-row gap-6">
        <div class="w-full lg:w-1/3 bg-white p-6 rounded-2xl shadow-sm border h-fit shrink-0">
            <h2 class="text-lg font-black text-gray-800 mb-4"><i class="fas fa-video text-primary"></i> Upload Video</h2>
            <form id="videoForm" class="space-y-4">
                <input type="hidden" name="action" value="add_video">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Select Chapter</label>
                    <select name="chapter_id" class="w-full border p-3 rounded-xl outline-none focus:ring-2 focus:ring-primary bg-gray-50 truncate" required>
                        <option value="">-- Choose Chapter --</option>
                        <?php foreach($chapters as $ch): ?>
                            <option value="<?= $ch['id'] ?>"><?= htmlspecialchars($ch['course_title']) ?> &rarr; <?= htmlspecialchars($ch['chapter_title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Lesson Title</label>
                    <input type="text" name="title" class="w-full border p-3 rounded-xl outline-none focus:ring-2 focus:ring-primary bg-gray-50" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Video (.mp4)</label>
                    <input type="file" name="video_file" accept="video/mp4,video/webm,video/ogg" class="w-full border p-2 rounded-xl text-sm bg-gray-50" required>
                </div>
                <button type="submit" id="uploadBtn" class="w-full bg-primary text-white p-3 rounded-xl font-bold shadow-md">Upload Video</button>
            </form>
        </div>

        <div class="w-full lg:w-2/3 bg-white rounded-2xl shadow-sm border overflow-hidden flex flex-col">
            <div class="p-4 border-b bg-gray-50 font-black text-gray-700">Uploaded Videos</div>
            <div class="overflow-x-auto p-4">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-xs text-gray-500 uppercase border-b">
                            <th class="p-3 font-bold">Lesson</th>
                            <th class="p-3 font-bold">Location</th>
                            <th class="p-3 font-bold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($videos as $v): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3 font-bold text-gray-800 truncate max-w-[150px]"><i class="fas fa-play-circle text-primary mr-2"></i><?= htmlspecialchars($v['title']) ?></td>
                            <td class="p-3">
                                <div class="text-[10px] font-bold text-primary truncate max-w-[150px]"><?= htmlspecialchars($v['course_title']) ?></div>
                                <div class="text-xs text-gray-500 truncate max-w-[150px]"><?= htmlspecialchars($v['chapter_title']) ?></div>
                            </td>
                            <td class="p-3 text-right">
                                <a href="video.php?delete=<?= $v['id'] ?>" onclick="return confirm('Delete?')" class="bg-red-100 text-red-600 px-3 py-2 rounded-lg font-bold text-sm"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<script>
document.getElementById('videoForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('uploadBtn'); btn.innerText = 'Uploading...'; btn.disabled = true;
    fetch('video.php', { method: 'POST', body: new FormData(this) })
    .then(res => res.text()).then(data => {
        if(data.trim() === 'Success') window.location.reload(); 
        else { alert(data); btn.innerText = 'Upload Video'; btn.disabled = false; }
    });
});
</script>
</body></html>
