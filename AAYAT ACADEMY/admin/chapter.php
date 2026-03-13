<?php
// admin/chapter.php
require '../common/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_chapter') {
    $course_id = $_POST['course_id'];
    $title = $_POST['title'];
    
    $stmt = $pdo->prepare("INSERT INTO chapters (course_id, title) VALUES (?, ?)");
    if ($stmt->execute([$course_id, $title])) echo "Success"; else echo "Error adding chapter";
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM chapters WHERE id = ?")->execute([$id]);
    header("Location: chapter.php"); exit;
}

$courses = $pdo->query("SELECT id, title FROM courses ORDER BY id DESC")->fetchAll();
$chapters = $pdo->query("SELECT ch.*, c.title as course_title FROM chapters ch JOIN courses c ON ch.course_id = c.id ORDER BY ch.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Manage Chapters - AAYAT ACADEMY</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>tailwind.config={theme:{extend:{colors:{primary:'#1E40AF'}}}}</script>
</head>
<body class="bg-gray-50 flex h-[100dvh] overflow-hidden font-sans relative">

<?php include 'common/sidebar.php'; ?>

<div class="flex-1 flex flex-col h-full overflow-hidden w-full relative z-10">
    <header class="bg-white p-4 shadow-sm font-bold text-gray-700 flex items-center gap-4 shrink-0">
        <button class="md:hidden text-2xl text-primary" onclick="toggleAdminSidebar()"><i class="fas fa-bars"></i></button>
        <span class="font-black tracking-widest uppercase truncate">Chapter Org.</span>
    </header>

    <main class="flex-1 p-4 md:p-6 overflow-y-auto w-full pb-20 flex flex-col lg:flex-row gap-6">
        <div class="w-full lg:w-1/3 bg-white p-6 rounded-2xl shadow-sm border h-fit shrink-0">
            <h2 class="text-lg font-black text-gray-800 mb-4"><i class="fas fa-folder-plus text-primary"></i> New Chapter</h2>
            <form id="chapterForm" class="space-y-4">
                <input type="hidden" name="action" value="add_chapter">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Select Course</label>
                    <select name="course_id" class="w-full border p-3 rounded-xl outline-none focus:ring-2 focus:ring-primary bg-gray-50 font-bold text-gray-700" required>
                        <option value="">-- Choose Course --</option>
                        <?php foreach($courses as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Chapter Title</label>
                    <input type="text" name="title" placeholder="e.g. Chapter 1: Intro" class="w-full border p-3 rounded-xl outline-none focus:ring-2 focus:ring-primary bg-gray-50" required>
                </div>
                <button type="submit" class="w-full bg-primary text-white p-3 rounded-xl font-bold shadow-md hover:bg-blue-800 transition">Save Chapter</button>
            </form>
        </div>

        <div class="w-full lg:w-2/3 bg-white rounded-2xl shadow-sm border overflow-hidden flex flex-col">
            <div class="p-4 border-b bg-gray-50 font-black text-gray-700">Existing Chapters</div>
            <div class="overflow-x-auto p-4">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-xs text-gray-500 uppercase border-b">
                            <th class="p-3 font-bold">Chapter Name</th>
                            <th class="p-3 font-bold">Course</th>
                            <th class="p-3 font-bold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($chapters as $ch): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3 font-bold text-gray-800"><i class="fas fa-folder text-yellow-500 mr-2"></i><?= htmlspecialchars($ch['title']) ?></td>
                            <td class="p-3 text-[10px] text-gray-600 font-bold truncate max-w-[150px]"><?= htmlspecialchars($ch['course_title']) ?></td>
                            <td class="p-3 text-right">
                                <a href="chapter.php?delete=<?= $ch['id'] ?>" onclick="return confirm('Delete this chapter?')" class="bg-red-100 text-red-600 px-3 py-2 rounded-lg font-bold text-sm hover:bg-red-500 hover:text-white transition"><i class="fas fa-trash"></i></a>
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
document.getElementById('chapterForm').addEventListener('submit', function(e) {
    e.preventDefault();
    fetch('chapter.php', { method: 'POST', body: new FormData(this) })
    .then(res => res.text()).then(data => {
        if(data.trim() === 'Success') window.location.reload(); else alert(data);
    });
});
</script>
</body></html>
