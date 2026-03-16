<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user's orders
$stmt = $pdo->prepare("SELECT o.*, b.title as book_title, b.price as book_price 
                     FROM orders o 
                     JOIN books b ON o.book_id = b.id 
                     WHERE o.user_id = ? 
                     ORDER BY o.order_timestamp DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing History | Global Publisher Portal</title>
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
<body class="bg-elegant text-slate-200 min-h-screen">

    <nav class="border-b border-slate-800 bg-elegant/90 backdrop-blur-xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <a href="index.php" class="text-2xl font-bold text-white tracking-tight serif">GLOBAL <span class="text-gold">PUBLISHER</span></a>
                <div class="hidden md:flex items-center space-x-8 text-xs uppercase tracking-widest font-bold">
                    <a href="dashboard.php" class="hover:text-gold transition-colors">Dashboard</a>
                    <a href="index.php" class="hover:text-gold transition-colors">Home</a>
                    <a href="logout.php" class="bg-slate-800 px-4 py-2 rounded-full hover:bg-slate-700 transition-all">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-16">
        <header class="mb-12">
            <h1 class="text-4xl font-bold text-white serif mb-2">Billing History</h1>
            <p class="text-slate-500 tracking-widest uppercase text-[10px] font-bold">Review your past acquisitions and payments</p>
        </header>

        <div class="bg-card rounded-[2rem] border border-slate-800 overflow-hidden shadow-2xl">
            <?php if (empty($orders)): ?>
                <div class="p-20 text-center">
                    <p class="text-slate-500 italic">No transaction history found.</p>
                </div>
            <?php else: ?>
                <table class="w-full text-left">
                    <thead class="bg-slate-950/50 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">
                        <tr>
                            <th class="p-8">Date</th>
                            <th class="p-8">Transaction ID</th>
                            <th class="p-8">Work</th>
                            <th class="p-8 text-right">Amount</th>
                            <th class="p-8 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        <?php foreach ($orders as $order): ?>
                            <tr class="group hover:bg-slate-800/30 transition-colors">
                                <td class="p-8 text-sm text-slate-400">
                                    <?php echo date('M j, Y', strtotime($order['order_timestamp'])); ?>
                                </td>
                                <td class="p-8 font-mono text-[10px] text-slate-500">
                                    #TXN-<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?>
                                </td>
                                <td class="p-8">
                                    <div class="font-bold text-white serif"><?php echo h($order['book_title']); ?></div>
                                    <div class="text-[9px] text-slate-600 uppercase tracking-tighter mt-1"><?php echo h($order['payment_method']); ?></div>
                                </td>
                                <td class="p-8 text-right font-bold text-gold serif">
                                    $<?php echo number_format($order['total_amount'], 2); ?>
                                </td>
                                <td class="p-8 text-right">
                                    <span class="px-3 py-1 rounded-full text-[9px] font-bold uppercase tracking-widest border 
                                        <?php 
                                            echo $order['status'] === 'Paid' ? 'border-emerald-500/30 text-emerald-500 bg-emerald-500/5' : 
                                                ($order['status'] === 'Shipped' ? 'border-blue-500/30 text-blue-500 bg-blue-500/5' : 
                                                'border-gold/30 text-gold bg-gold/5'); 
                                        ?>">
                                        <?php echo h($order['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>
