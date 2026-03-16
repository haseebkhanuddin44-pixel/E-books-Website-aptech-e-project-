<?php
require_once '../config.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$stmt = $pdo->query("SELECT o.*, u.name as user_name, b.title as book_title 
                     FROM orders o 
                     JOIN users u ON o.user_id = u.id 
                     JOIN books b ON o.book_id = b.id 
                     ORDER BY o.order_timestamp DESC");
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders | Admin Portal</title>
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
            <a href="index.php" class="flex items-center gap-3 text-slate-400 hover:text-white px-4 py-3 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Overview
            </a>
            <a href="manage_books.php" class="flex items-center gap-3 text-slate-400 hover:text-white px-4 py-3 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                Library
            </a>
            <a href="manage_orders.php" class="flex items-center gap-3 text-gold bg-gold/5 px-4 py-3 rounded-xl font-bold text-xs uppercase tracking-widest border border-gold/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                Orders
            </a>
            <a href="manage_users.php" class="flex items-center gap-3 text-slate-400 hover:text-white px-4 py-3 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Members
            </a>
        </nav>
    </aside>

    <main class="flex-1 p-8 lg:p-12 overflow-y-auto">
        <header class="mb-12">
            <h1 class="text-4xl font-bold text-white serif mb-2">Order Fulfillment</h1>
            <p class="text-slate-500 tracking-widest uppercase text-[10px] font-bold">Monitor and update acquisition statuses</p>
        </header>

        <div class="bg-card rounded-[2rem] border border-slate-800 overflow-hidden shadow-2xl">
            <table class="w-full text-left">
                <thead class="bg-slate-950/50 text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                    <tr>
                        <th class="p-6">Date</th>
                        <th class="p-6">Member</th>
                        <th class="p-6">Literary Work</th>
                        <th class="p-6">Status</th>
                        <th class="p-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    <?php foreach ($orders as $order): ?>
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="p-6 text-sm text-slate-400">
                                <?php echo date('M j, Y', strtotime($order['order_timestamp'])); ?>
                            </td>
                            <td class="p-6 text-white font-bold text-sm">
                                <?php echo h($order['user_name']); ?>
                            </td>
                            <td class="p-6">
                                <div class="text-slate-300 font-medium"><?php echo h($order['book_title']); ?></div>
                                <div class="text-[9px] text-slate-600 uppercase tracking-tighter"><?php echo h($order['payment_method']); ?></div>
                            </td>
                            <td class="p-6">
                                <span class="px-3 py-1 rounded-full text-[9px] font-bold uppercase tracking-widest border 
                                    <?php 
                                        echo $order['status'] === 'Paid' ? 'border-emerald-500/30 text-emerald-500 bg-emerald-500/5' : 
                                            ($order['status'] === 'Shipped' ? 'border-blue-500/30 text-blue-500 bg-blue-500/5' : 
                                            'border-gold/30 text-gold bg-gold/5'); 
                                    ?>">
                                    <?php echo h($order['status']); ?>
                                </span>
                            </td>
                            <td class="p-6 text-right">
                                <form action="update_status.php" method="POST" class="inline-flex gap-2">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <select name="status" onchange="this.form.submit()" class="bg-slate-950 border border-slate-800 rounded-lg px-2 py-1 text-[10px] font-bold uppercase tracking-widest text-slate-400 outline-none focus:ring-1 focus:ring-gold transition-all">
                                        <option value="Pending" <?php echo $order['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="Paid" <?php echo $order['status'] === 'Paid' ? 'selected' : ''; ?>>Paid</option>
                                        <option value="Shipped" <?php echo $order['status'] === 'Shipped' ? 'selected' : ''; ?>>Shipped</option>
                                        <option value="Delivered" <?php echo $order['status'] === 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
