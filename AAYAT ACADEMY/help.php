<?php
require 'common/config.php';
$settings = $pdo->query("SELECT support_email, support_phone FROM settings LIMIT 1")->fetch();
require 'common/header.php';
?>

<div class="p-4 max-w-2xl mx-auto pb-24 mt-6">
    <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-8 text-center relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-2 bg-primary"></div>
        
        <i class="fas fa-headset fa-4x text-primary mb-6 mt-4"></i>
        <h1 class="text-3xl font-black text-gray-800 mb-2">Help & Support</h1>
        <p class="text-gray-500 mb-8 font-bold">Need assistance with a course or payment? Reach out to us.</p>

        <div class="space-y-4 text-left max-w-sm mx-auto">
            <a href="mailto:<?= htmlspecialchars($settings['support_email']) ?>" class="flex items-center gap-4 bg-blue-50 p-4 rounded-2xl hover:bg-blue-100 transition">
                <div class="bg-white text-primary w-12 h-12 rounded-full flex items-center justify-center shadow-sm text-xl"><i class="fas fa-envelope"></i></div>
                <div>
                    <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">Email Us</div>
                    <div class="font-bold text-gray-800"><?= htmlspecialchars($settings['support_email']) ?></div>
                </div>
            </a>

            <a href="tel:<?= htmlspecialchars($settings['support_phone']) ?>" class="flex items-center gap-4 bg-green-50 p-4 rounded-2xl hover:bg-green-100 transition">
                <div class="bg-white text-green-600 w-12 h-12 rounded-full flex items-center justify-center shadow-sm text-xl"><i class="fas fa-phone-alt"></i></div>
                <div>
                    <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">Call / WhatsApp</div>
                    <div class="font-bold text-gray-800"><?= htmlspecialchars($settings['support_phone']) ?></div>
                </div>
            </a>
        </div>
    </div>
</div>

<?php require 'common/bottom.php'; ?>
