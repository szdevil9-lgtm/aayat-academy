<?php
// admin/index.php
require '../common/config.php';

$stats = [
    'users' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'courses' => $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn(),
    'orders' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status='approved'")->fetchColumn(),
    'revenue' => $pdo->query("SELECT SUM(amount) FROM orders WHERE status='approved'")->fetchColumn() ?: 0,
];

// Fetch Data for all categories
$all_revenue = []; $all_orders = []; $all_users = []; $all_courses = []; $all_months = [];
for ($i = 11; $i >= 0; $i--) {
    $m = date('m', strtotime("-$i months"));
    $y = date('Y', strtotime("-$i months"));
    $all_months[] = date('M Y', strtotime("-$i months")); 
    
    $stmt = $pdo->prepare("SELECT SUM(amount) FROM orders WHERE status='approved' AND MONTH(created_at) = ? AND YEAR(created_at) = ?");
    $stmt->execute([$m, $y]); $all_revenue[] = (int)$stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE status='approved' AND MONTH(created_at) = ? AND YEAR(created_at) = ?");
    $stmt->execute([$m, $y]); $all_orders[] = (int)$stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE MONTH(created_at) = ? AND YEAR(created_at) = ?");
    $stmt->execute([$m, $y]); $all_users[] = (int)$stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM courses WHERE MONTH(created_at) = ? AND YEAR(created_at) = ?");
    $stmt->execute([$m, $y]); $all_courses[] = (int)$stmt->fetchColumn();
}

$top_courses = $pdo->query("SELECT c.title, COUNT(o.id) as sales FROM orders o JOIN courses c ON o.course_id = c.id WHERE o.status = 'approved' GROUP BY c.id ORDER BY sales DESC LIMIT 4")->fetchAll();
$max_sales = $top_courses ? $top_courses[0]['sales'] : 1; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Admin Dashboard - AAYAT ACADEMY</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>tailwind.config={theme:{extend:{colors:{primary:'#1E40AF'}}}}</script>
    <style>
        #chartTooltip {
            position: absolute; background: rgba(17, 24, 39, 0.9); color: white;
            padding: 8px 12px; border-radius: 8px; font-size: 12px; pointer-events: none;
            opacity: 0; transition: opacity 0.2s; transform: translate(-50%, -100%);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 50; text-align: center;
        }
        #chartTooltip::after {
            content: ''; position: absolute; top: 100%; left: 50%; margin-left: -5px;
            border-width: 5px; border-style: solid; border-color: rgba(17, 24, 39, 0.9) transparent transparent transparent;
        }
        html, body { height: 100%; overscroll-behavior-y: none; }
        .stat-card { transition: all 0.3s ease; cursor: pointer; }
    </style>
</head>
<body class="bg-gray-50 flex h-[100dvh] overflow-hidden font-sans relative">

<?php include 'common/sidebar.php'; ?>

<div id="chartTooltip">
    <div id="ttMonth" class="font-bold text-gray-400 text-[10px] uppercase mb-1"></div>
    <div id="ttValue" class="font-black text-white text-lg"></div>
</div>

<div class="flex-1 flex flex-col h-full overflow-hidden w-full relative z-10">
    <header class="bg-white p-4 shadow-sm flex justify-between items-center shrink-0">
        <div class="flex items-center gap-4">
            <button class="md:hidden text-2xl text-primary" onclick="toggleAdminSidebar()"><i class="fas fa-bars"></i></button>
            <h1 class="font-black tracking-widest text-gray-800 hidden md:block">DASHBOARD</h1>
        </div>
        <div class="w-10 h-10 bg-primary rounded-full text-white flex items-center justify-center font-bold shadow-md"><i class="fas fa-user-shield"></i></div>
    </header>

    <main class="flex-1 p-4 md:p-6 overflow-y-auto w-full pb-20">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 mb-6">
            <div id="card-users" onclick="switchDataType('users')" class="stat-card bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                <div id="title-users" class="text-gray-400 text-[10px] md:text-xs font-bold uppercase tracking-wider mb-1"><i id="icon-users" class="fas fa-users text-blue-500 mr-1"></i> Students</div>
                <div id="val-users" class="text-2xl md:text-3xl font-black text-gray-800"><?= $stats['users'] ?></div>
            </div>
            <div id="card-courses" onclick="switchDataType('courses')" class="stat-card bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                <div id="title-courses" class="text-gray-400 text-[10px] md:text-xs font-bold uppercase tracking-wider mb-1"><i id="icon-courses" class="fas fa-book-open text-purple-500 mr-1"></i> Courses</div>
                <div id="val-courses" class="text-2xl md:text-3xl font-black text-gray-800"><?= $stats['courses'] ?></div>
            </div>
            <div id="card-orders" onclick="switchDataType('orders')" class="stat-card bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                <div id="title-orders" class="text-gray-400 text-[10px] md:text-xs font-bold uppercase tracking-wider mb-1"><i id="icon-orders" class="fas fa-shopping-cart text-green-500 mr-1"></i> Orders</div>
                <div id="val-orders" class="text-2xl md:text-3xl font-black text-gray-800"><?= $stats['orders'] ?></div>
            </div>
            <div id="card-revenue" onclick="switchDataType('revenue')" class="stat-card active bg-primary p-4 rounded-2xl shadow-md border border-blue-800 text-white">
                <div id="title-revenue" class="text-white/70 text-[10px] md:text-xs font-bold uppercase tracking-wider mb-1"><i id="icon-revenue" class="fas fa-rupee-sign mr-1"></i> Revenue</div>
                <div id="val-revenue" class="text-2xl md:text-3xl font-black text-white">₹<?= number_format($stats['revenue']) ?></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white p-4 md:p-6 rounded-2xl shadow-sm border border-gray-100 lg:col-span-2">
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h2 id="chartTitle" class="text-base md:text-lg font-black text-gray-800">Revenue Analytics</h2>
                    <div class="flex bg-gray-100 p-1 rounded-lg gap-1">
                        <button onclick="updateChartTimeline(6)" id="btn6" class="px-3 py-1.5 text-xs font-bold rounded-md bg-white text-primary shadow-sm transition">6 Months</button>
                        <button onclick="updateChartTimeline(12)" id="btn12" class="px-3 py-1.5 text-xs font-bold rounded-md text-gray-500 hover:text-gray-800 transition">1 Year</button>
                    </div>
                </div>
                <div class="w-full h-64 relative">
                    <canvas id="mainChart" class="w-full h-full cursor-crosshair"></canvas>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white p-4 md:p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-base md:text-lg font-black text-gray-800 mb-6">Top Selling Courses</h2>
                    <div class="space-y-5">
                        <?php foreach($top_courses as $index => $tc): ?>
                            <?php 
                                $percent = round(($tc['sales'] / $max_sales) * 100); 
                                $colors = ['bg-primary', 'bg-blue-400', 'bg-indigo-500', 'bg-blue-300'];
                                $color = $colors[$index % 4];
                            ?>
                            <div>
                                <div class="flex justify-between text-xs font-bold mb-2">
                                    <span class="text-gray-700 truncate w-3/4"><?= htmlspecialchars($tc['title']) ?></span>
                                    <span class="text-gray-900"><?= $percent ?>%</span>
                                </div>
                                <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                    <div class="<?= $color ?> h-full rounded-full" style="width: <?= $percent ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <?php if(count($top_courses) === 0): ?>
                            <p class="text-xs text-gray-400 font-bold text-center">No sales data yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
const chartDatasets = {
    'revenue': { data: <?= json_encode($all_revenue) ?>, title: 'Revenue Analytics', prefix: '₹' },
    'users': { data: <?= json_encode($all_users) ?>, title: 'Student Registrations (Bar Chart)', prefix: '' },
    'courses': { data: <?= json_encode($all_courses) ?>, title: 'Courses Added (Step Chart)', prefix: '' },
    'orders': { data: <?= json_encode($all_orders) ?>, title: 'Orders Placed (Line Graph)', prefix: '' }
};

const fullLabels = <?= json_encode($all_months) ?>;
let currentDataType = 'revenue';
let currentTimeline = 6;

const canvas = document.getElementById('mainChart');
const ctx = canvas.getContext('2d');
const tooltip = document.getElementById('chartTooltip');
let currentPoints = []; 

// Advanced Card Highlighting Logic
function switchDataType(type) {
    currentDataType = type;
    document.getElementById('chartTitle').innerText = chartDatasets[type].title;
    
    ['users', 'courses', 'orders', 'revenue'].forEach(c => {
        let card = document.getElementById('card-' + c);
        let title = document.getElementById('title-' + c);
        let val = document.getElementById('val-' + c);
        let icon = document.getElementById('icon-' + c);
        
        if (c === type) {
            // Make Active Card Full Blue
            card.className = 'stat-card active bg-primary p-4 rounded-2xl shadow-md border border-blue-800 text-white';
            title.className = 'text-white/70 text-[10px] md:text-xs font-bold uppercase tracking-wider mb-1';
            val.className = 'text-2xl md:text-3xl font-black text-white';
            icon.className = icon.className.replace(/text-\w+-\d+/, ''); // Remove specific color
        } else {
            // Reset Inactive Cards to White
            card.className = 'stat-card bg-white p-4 rounded-2xl shadow-sm border border-gray-100';
            title.className = 'text-gray-400 text-[10px] md:text-xs font-bold uppercase tracking-wider mb-1';
            val.className = 'text-2xl md:text-3xl font-black text-gray-800';
            if(c==='users') icon.className = 'fas fa-users text-blue-500 mr-1';
            if(c==='courses') icon.className = 'fas fa-book-open text-purple-500 mr-1';
            if(c==='orders') icon.className = 'fas fa-shopping-cart text-green-500 mr-1';
            if(c==='revenue') icon.className = 'fas fa-rupee-sign text-gray-400 mr-1';
        }
    });

    drawChart();
}

function updateChartTimeline(months) {
    currentTimeline = months;
    document.getElementById('btn6').className = months === 6 ? 'px-3 py-1.5 text-xs font-bold rounded-md bg-white text-primary shadow-sm transition' : 'px-3 py-1.5 text-xs font-bold rounded-md text-gray-500 hover:text-gray-800 transition';
    document.getElementById('btn12').className = months === 12 ? 'px-3 py-1.5 text-xs font-bold rounded-md bg-white text-primary shadow-sm transition' : 'px-3 py-1.5 text-xs font-bold rounded-md text-gray-500 hover:text-gray-800 transition';
    drawChart();
}

function drawChart() {
    const dataSlice = chartDatasets[currentDataType].data.slice(-currentTimeline);
    const labelsSlice = fullLabels.slice(-currentTimeline);
    
    // Fallback if no data
    const chartData = Math.max(...dataSlice) === 0 ? Array(currentTimeline).fill(0).map((_,i) => (i%2==0?5:2)) : dataSlice;
    const maxVal = Math.max(...chartData) * 1.3 || 10;

    const dpr = window.devicePixelRatio || 1;
    const rect = canvas.parentElement.getBoundingClientRect();
    
    canvas.width = rect.width * dpr;
    canvas.height = rect.height * dpr;
    canvas.style.width = `${rect.width}px`;
    canvas.style.height = `${rect.height}px`;
    ctx.scale(dpr, dpr);

    const width = rect.width;
    const height = rect.height;
    const paddingX = 40;
    const paddingY = 30;

    ctx.clearRect(0, 0, width, height);
    currentPoints = [];

    // Grid
    ctx.strokeStyle = '#f3f4f6';
    ctx.lineWidth = 1;
    ctx.beginPath();
    for(let i = 0; i <= 4; i++) {
        let y = paddingY + (height - paddingY * 2) * (i / 4);
        ctx.moveTo(paddingX, y); ctx.lineTo(width - 10, y);
    }
    ctx.stroke();

    // Coordinates
    const stepX = (width - paddingX - 10) / (chartData.length - 1);
    for(let i = 0; i < chartData.length; i++) {
        let x = paddingX + (i * stepX);
        let y = height - paddingY - ((chartData[i] / maxVal) * (height - paddingY * 2));
        currentPoints.push({ x: x, y: y, value: dataSlice[i], label: labelsSlice[i] });
        
        ctx.fillStyle = '#9ca3af'; ctx.font = 'bold 10px sans-serif'; ctx.textAlign = 'center';
        let displayText = currentTimeline === 12 ? labelsSlice[i].split(' ')[0] : labelsSlice[i];
        ctx.fillText(displayText, x, height - 5);
    }

    // DRAW DIFFERENT CHARTS BASED ON SELECTION
    if (currentDataType === 'users') {
        // Bar Chart
        const barWidth = Math.min(40, (width - paddingX - 10) / chartData.length * 0.5);
        ctx.fillStyle = '#1E40AF';
        for(let p of currentPoints) {
            let h = (height - paddingY) - p.y;
            ctx.beginPath();
            ctx.rect(p.x - barWidth/2, p.y, barWidth, h);
            ctx.fill();
        }
    } else if (currentDataType === 'courses') {
        // Stepped Line Chart
        ctx.beginPath(); ctx.moveTo(currentPoints[0].x, currentPoints[0].y);
        for(let i=1; i<currentPoints.length; i++) {
            ctx.lineTo(currentPoints[i].x, currentPoints[i-1].y);
            ctx.lineTo(currentPoints[i].x, currentPoints[i].y);
        }
        ctx.strokeStyle = '#8b5cf6'; ctx.lineWidth = 3; ctx.stroke();
        
        ctx.fillStyle = '#ffffff'; ctx.strokeStyle = '#8b5cf6';
        for(let p of currentPoints) {
            ctx.beginPath(); ctx.arc(p.x, p.y, 4, 0, Math.PI * 2);
            ctx.fill(); ctx.stroke();
        }
    } else if (currentDataType === 'orders') {
        // Straight Line Area Chart (Green)
        const grad = ctx.createLinearGradient(0,0,0,height);
        grad.addColorStop(0, 'rgba(16, 185, 129, 0.4)'); 
        grad.addColorStop(1, 'rgba(16, 185, 129, 0.0)');
        
        ctx.beginPath(); ctx.moveTo(currentPoints[0].x, height - paddingY);
        for(let p of currentPoints) ctx.lineTo(p.x, p.y);
        ctx.lineTo(currentPoints[currentPoints.length-1].x, height - paddingY);
        ctx.fillStyle = grad; ctx.fill();

        ctx.beginPath(); ctx.moveTo(currentPoints[0].x, currentPoints[0].y);
        for(let p of currentPoints) ctx.lineTo(p.x, p.y);
        ctx.strokeStyle = '#10b981'; ctx.lineWidth = 3; ctx.stroke();

        ctx.fillStyle = '#ffffff'; ctx.strokeStyle = '#10b981';
        for(let p of currentPoints) {
            ctx.beginPath(); ctx.arc(p.x, p.y, 4, 0, Math.PI * 2);
            ctx.fill(); ctx.stroke();
        }
    } else {
        // Default Revenue (Smooth Area Chart - Blue)
        const grad = ctx.createLinearGradient(0, 0, 0, height);
        grad.addColorStop(0, 'rgba(30, 64, 175, 0.4)'); 
        grad.addColorStop(1, 'rgba(30, 64, 175, 0.0)');

        ctx.beginPath(); ctx.moveTo(currentPoints[0].x, height - paddingY);
        for(let i = 0; i < currentPoints.length; i++) {
            if(i === 0) ctx.lineTo(currentPoints[i].x, currentPoints[i].y);
            else {
                let xc = (currentPoints[i - 1].x + currentPoints[i].x) / 2;
                let yc = (currentPoints[i - 1].y + currentPoints[i].y) / 2;
                ctx.quadraticCurveTo(currentPoints[i - 1].x, currentPoints[i - 1].y, xc, yc);
                if(i === currentPoints.length - 1) ctx.lineTo(currentPoints[i].x, currentPoints[i].y);
            }
        }
        ctx.lineTo(currentPoints[currentPoints.length - 1].x, height - paddingY);
        ctx.fillStyle = grad; ctx.fill();

        ctx.beginPath(); ctx.moveTo(currentPoints[0].x, currentPoints[0].y);
        for(let i = 1; i < currentPoints.length; i++) {
            let xc = (currentPoints[i - 1].x + currentPoints[i].x) / 2;
            let yc = (currentPoints[i - 1].y + currentPoints[i].y) / 2;
            ctx.quadraticCurveTo(currentPoints[i - 1].x, currentPoints[i - 1].y, xc, yc);
            if(i === currentPoints.length - 1) ctx.lineTo(currentPoints[i].x, currentPoints[i].y);
        }
        ctx.strokeStyle = '#1E40AF'; ctx.lineWidth = 3; ctx.stroke();

        ctx.fillStyle = '#ffffff'; ctx.strokeStyle = '#1E40AF';
        for(let p of currentPoints) {
            ctx.beginPath(); ctx.arc(p.x, p.y, 4, 0, Math.PI * 2);
            ctx.fill(); ctx.stroke();
        }
    }
}

canvas.addEventListener('mousemove', function(e) {
    const rect = canvas.getBoundingClientRect();
    const mouseX = e.clientX - rect.left;
    const mouseY = e.clientY - rect.top;
    
    let hovered = null;
    for(let p of currentPoints) {
        if(Math.hypot(p.x - mouseX, p.y - mouseY) < 20) { hovered = p; break; }
    }

    if(hovered) {
        document.getElementById('ttMonth').innerText = hovered.label;
        const prefix = chartDatasets[currentDataType].prefix;
        document.getElementById('ttValue').innerText = prefix + hovered.value;
        tooltip.style.left = (rect.left + hovered.x) + 'px';
        tooltip.style.top = (rect.top + hovered.y - 15) + 'px';
        tooltip.style.opacity = '1';
    } else {
        tooltip.style.opacity = '0';
    }
});
canvas.addEventListener('mouseleave', () => tooltip.style.opacity = '0');

window.addEventListener('resize', drawChart);
drawChart(); 
</script>
</body></html>
