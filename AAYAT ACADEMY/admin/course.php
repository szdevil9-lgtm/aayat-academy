<?php
// admin/course.php
require '../common/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_course') {
    $title = $_POST['title']; $type = $_POST['type'];
    $mrp = $_POST['mrp']; $price = $_POST['price']; $description = $_POST['description'];
    
    $thumbnail = '';
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === 0) {
        $ext = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
        $thumbnail = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['thumbnail']['tmp_name'], '../uploads/courses/' . $thumbnail);
    }

    $stmt = $pdo->prepare("INSERT INTO courses (title, type, mrp, price, description, thumbnail) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$title, $type, $mrp, $price, $description, $thumbnail])) echo "Success"; else echo "Error adding course";
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM courses WHERE id = ?")->execute([$id]);
    header("Location: course.php"); exit;
}

$courses = $pdo->query("SELECT * FROM courses ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Manage Courses - AAYAT ACADEMY</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>tailwind.config={theme:{extend:{colors:{primary:'#1E40AF'}}}}</script>
    <style>
        /* Mobile Scroll Fix */
        html, body { height: 100%; overscroll-behavior-y: none; }
    </style>
</head>
<body class="bg-gray-50 flex h-[100dvh] overflow-hidden font-sans relative">

<?php include 'common/sidebar.php'; ?>

<div class="flex-1 flex flex-col h-full overflow-hidden w-full relative z-10">
    <header class="bg-white p-4 shadow-sm font-bold text-gray-700 flex items-center gap-4 shrink-0">
        <button class="md:hidden text-2xl text-primary" onclick="toggleAdminSidebar()"><i class="fas fa-bars"></i></button>
        <span class="font-black tracking-widest uppercase">Course Management</span>
    </header>

    <main class="flex-1 p-4 md:p-6 overflow-y-auto w-full pb-20 flex flex-col lg:flex-row gap-6">
        
        <div class="w-full lg:w-1/3 bg-white p-6 rounded-2xl shadow-sm border h-fit shrink-0">
            <h2 class="text-lg font-black text-gray-800 mb-4"><i class="fas fa-plus-circle text-primary"></i> Add Course</h2>
            <form id="courseForm" class="space-y-4">
                <input type="hidden" name="action" value="add_course">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Course Title</label>
                    <input type="text" name="title" class="w-full border p-3 rounded-xl outline-none focus:ring-2 focus:ring-primary bg-gray-50" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1">Type</label>
                        <select name="type" class="w-full border p-3 rounded-xl outline-none bg-gray-50">
                            <option value="video">Video Course</option>
                            <option value="pdf">PDF Course</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1">Thumbnail</label>
                        <input type="file" name="thumbnail" accept="image/*" class="w-full border p-2 rounded-xl text-sm bg-gray-50" required>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1">MRP (₹)</label>
                        <input type="number" name="mrp" class="w-full border p-3 rounded-xl outline-none bg-gray-50" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-1">Price (₹)</label>
                        <input type="number" name="price" class="w-full border p-3 rounded-xl outline-none bg-gray-50" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Description</label>
                    <textarea name="description" rows="3" class="w-full border p-3 rounded-xl outline-none bg-gray-50" required></textarea>
                </div>
                <button type="submit" class="w-full bg-primary text-white p-3 rounded-xl font-bold shadow-md hover:bg-blue-800 transition">Save Course</button>
            </form>
        </div>

        <div class="w-full lg:w-2/3 bg-white rounded-2xl shadow-sm border overflow-hidden flex flex-col h-fit shrink-0">
            <div class="p-4 border-b bg-gray-50 font-black text-gray-700">Existing Courses</div>
            <div class="overflow-x-auto p-4">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="text-xs text-gray-500 uppercase border-b">
                            <th class="p-3 font-bold">Details</th>
                            <th class="p-3 font-bold">Price</th>
                            <th class="p-3 font-bold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($courses as $c): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">
                                <div class="font-bold text-gray-800"><?= htmlspecialchars($c['title']) ?></div>
                                <span class="bg-gray-200 text-gray-700 px-2 py-0.5 rounded text-[10px] font-bold uppercase"><?= $c['type'] ?></span>
                            </td>
                            <td class="p-3">
                                <div class="font-black text-green-600">₹<?= $c['price'] ?></div>
                                <div class="text-[10px] line-through text-gray-400">₹<?= $c['mrp'] ?></div>
                            </td>
                            <td class="p-3 text-right">
                                <a href="course.php?delete=<?= $c['id'] ?>" onclick="return confirm('Delete this course?')" class="bg-red-100 text-red-600 px-3 py-2 rounded-lg font-bold text-sm"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(count($courses) === 0): ?>
                            <tr><td colspan="3" class="p-6 text-center text-gray-400 font-bold">No courses created yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<script>
document.getElementById('courseForm').addEventListener('submit', function(e) {
    e.preventDefault();
    fetch('course.php', { method: 'POST', body: new FormData(this) })
    .then(res => res.text()).then(data => {
        if(data.trim() === 'Success') window.location.reload(); else alert(data);
    });
});
</script>
</body></html>
