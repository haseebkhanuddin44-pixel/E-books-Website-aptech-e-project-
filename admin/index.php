<?php
require_once '../config.php';

// Secure Admin Check
if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Fetch basic analytics
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status = 'Paid'")->fetchColumn() ?: 0;
$total_books = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();

// Fetch recent orders
$stmt = $pdo->query("SELECT o.*, u.name as user_name, b.title as book_title 
                     FROM orders o 
                     JOIN users u ON o.user_id = u.id 
                     JOIN books b ON o.book_id = b.id 
                     ORDER BY o.order_timestamp DESC LIMIT 5");
$recent_orders = $stmt->fetchAll();

// Fetch low stock books
$stmt = $pdo->query("SELECT * FROM books WHERE stock_count < 10 AND type != 'PDF' ORDER BY stock_count ASC");
$low_stock = $stmt->fetchAll();

// Fetch latest backup status
$backup_status = $pdo->query("SELECT * FROM backup_log ORDER BY backup_date DESC LIMIT 1")->fetch();
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Global Publisher Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .serif { font-family: 'Playfair Display', serif; }
        .bg-elegant { background-color: #020617; }
        .text-gold { color: #facc15; }
        .bg-card { background-color: #0f172a; }
    </style>
</head>
<body class="bg-elegant text-slate-200 min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 border-r border-slate-800 bg-elegant sticky top-0 h-screen hidden lg:flex flex-col">
        <div class="p-8 border-b border-slate-800">
            <a href="../index.php" class="text-xl font-bold text-white tracking-tight serif uppercase">Global <span class="text-gold">Admin</span></a>
        </div>
        <nav class="flex-1 p-6 space-y-4">
            <a href="index.php" class="flex items-center gap-3 text-gold bg-gold/5 px-4 py-3 rounded-xl font-bold text-xs uppercase tracking-widest border border-gold/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Overview
            </a>
            <a href="manage_books.php" class="flex items-center gap-3 text-slate-400 hover:text-white px-4 py-3 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                Library
            </a>
            <a href="manage_orders.php" class="flex items-center gap-3 text-slate-400 hover:text-white px-4 py-3 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                Orders
            </a>
            <a href="manage_users.php" class="flex items-center gap-3 text-slate-400 hover:text-white px-4 py-3 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Members
            </a>
        </nav>
        <div class="p-6 border-t border-slate-800">
            <a href="../logout.php" class="block text-center bg-slate-800 py-3 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-slate-700 transition-all">Exit Admin</a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 lg:p-12 overflow-y-auto">
        <header class="mb-12 flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-bold text-white serif mb-2">Portal Intelligence</h1>
                <p class="text-slate-500 tracking-widest uppercase text-[10px] font-bold">Real-time metrics and portal status</p>
            </div>
            <div class="text-right">
                <div class="text-gold font-bold text-xl serif"><?php echo date('H:i'); ?></div>
                <div class="text-[10px] text-slate-500 uppercase tracking-widest font-bold"><?php echo date('M j, Y'); ?></div>
            </div>
        </header>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <div class="bg-card p-8 rounded-[2rem] border border-slate-800 shadow-xl">
                <div class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mb-4">Total Revenue</div>
                <div class="text-3xl font-bold text-white serif">$<?php echo number_format($total_revenue, 2); ?></div>
            </div>
            <div class="bg-card p-8 rounded-[2rem] border border-slate-800 shadow-xl">
                <div class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mb-4">Acquisitions</div>
                <div class="text-3xl font-bold text-white serif"><?php echo $total_orders; ?></div>
            </div>
            <div class="bg-card p-8 rounded-[2rem] border border-slate-800 shadow-xl">
                <div class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mb-4">Member Base</div>
                <div class="text-3xl font-bold text-white serif"><?php echo $total_users; ?></div>
            </div>
            <div class="bg-card p-8 rounded-[2rem] border border-slate-800 shadow-xl">
                <div class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mb-4">Library Size</div>
                <div class="text-3xl font-bold text-white serif"><?php echo $total_books; ?></div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-12 mb-12">
            <!-- Recent Activity -->
            <section>
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-2xl font-bold text-white serif">Recent Acquisitions</h2>
                    <a href="manage_orders.php" class="text-[10px] font-bold text-gold uppercase tracking-widest border-b border-gold/20 hover:border-gold transition-all pb-1">View All</a>
                </div>
                <div class="bg-card rounded-[2rem] border border-slate-800 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-slate-950/50 text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                            <tr>
                                <th class="p-6">Member</th>
                                <th class="p-6">Literary Work</th>
                                <th class="p-6 text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            <?php foreach ($recent_orders as $order): ?>
                                <tr class="hover:bg-slate-800/30 transition-colors">
                                    <td class="p-6">
                                        <div class="text-white font-bold text-sm"><?php echo h($order['user_name']); ?></div>
                                        <div class="text-[9px] text-slate-500 font-mono uppercase"><?php echo date('M j, H:i', strtotime($order['order_timestamp'])); ?></div>
                                    </td>
                                    <td class="p-6">
                                        <div class="text-slate-300 text-sm truncate max-w-[200px]"><?php echo h($order['book_title']); ?></div>
                                    </td>
                                    <td class="p-6 text-right font-bold text-gold serif">$<?php echo number_format($order['total_amount'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Inventory Alerts -->
            <section>
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-2xl font-bold text-white serif">Inventory Alerts</h2>
                    <span class="bg-red-500/10 text-red-500 px-3 py-1 rounded-full text-[9px] font-bold uppercase tracking-widest border border-red-500/20"><?php echo count($low_stock); ?> Low Stock</span>
                </div>
                <div class="bg-card p-8 rounded-[2rem] border border-slate-800">
                    <?php if (empty($low_stock)): ?>
                        <p class="text-slate-500 italic text-center py-8">All physical collections are well stocked.</p>
                    <?php else: ?>
                        <div class="space-y-6">
                            <?php foreach ($low_stock as $item): ?>
                                <div class="flex justify-between items-center p-4 bg-slate-950/50 rounded-2xl border border-slate-800/50">
                                    <div>
                                        <div class="text-white font-bold text-sm serif"><?php echo h($item['title']); ?></div>
                                        <div class="text-[9px] text-slate-500 uppercase tracking-widest">Type: <?php echo h($item['type']); ?></div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-lg font-bold <?php echo $item['stock_count'] <= 3 ? 'text-red-500' : 'text-gold'; ?> serif"><?php echo $item['stock_count']; ?></div>
                                        <div class="text-[9px] text-slate-600 uppercase tracking-widest font-bold">In Stock</div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>

        <!-- System Health -->
        <section>
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold text-white serif">System Integrity</h2>
                <span class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">Data Protection Active</span>
            </div>
            <div class="bg-card p-8 rounded-[2rem] border border-slate-800">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-6">
                        <div class="w-12 h-12 rounded-2xl bg-slate-950 flex items-center justify-center border border-slate-800">
                            <svg class="w-6 h-6 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                        </div>
                        <div>
                            <div class="text-white font-bold text-sm uppercase tracking-wider mb-1">Database Backup Status</div>
                            <div class="text-xs text-slate-500">
                                <?php if ($backup_status): ?>
                                    Last backup: <span class="text-slate-300"><?php echo date('M j, Y H:i', strtotime($backup_status['backup_date'])); ?></span> 
                                    (<?php echo h($backup_status['status']); ?>)
                                <?php else: ?>
                                    No backup history found.
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php if ($backup_status && $backup_status['status'] === 'Success'): ?>
                        <span class="px-4 py-2 bg-emerald-500/10 text-emerald-500 text-[10px] font-bold rounded-xl border border-emerald-500/20 uppercase tracking-widest">Secure</span>
                    <?php else: ?>
                        <span class="px-4 py-2 bg-red-500/10 text-red-500 text-[10px] font-bold rounded-xl border border-red-500/20 uppercase tracking-widest">Action Required</span>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

</body>
</html>

