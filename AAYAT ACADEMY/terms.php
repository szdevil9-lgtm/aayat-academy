<?php
require 'common/config.php';
$settings = $pdo->query("SELECT terms FROM settings LIMIT 1")->fetch();
require 'common/header.php';
?>

<div class="p-4 max-w-4xl mx-auto pb-24 mt-4">
    <h1 class="text-3xl font-black text-gray-800 mb-6 border-b pb-4"><i class="fas fa-file-contract text-primary mr-2"></i> Terms & Policies</h1>
    
    <div class="bg-white p-6 md:p-10 rounded-3xl shadow-sm border text-gray-700 leading-relaxed space-y-4">
        <?php if(!empty($settings['terms'])): ?>
            <?= nl2br($settings['terms']) ?>
        <?php else: ?>
            <p class="text-center font-bold text-gray-400 py-10">No terms and policies have been updated yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php require 'common/bottom.php'; ?>
