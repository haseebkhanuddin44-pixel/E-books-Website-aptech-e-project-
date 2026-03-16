<?php
require_once '../config.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM books ORDER BY title ASC");
$books = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Library | Admin Portal</title>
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

    <!-- Sidebar (Same as index.php) -->
    <aside class="w-64 border-r border-slate-800 bg-elegant sticky top-0 h-screen hidden lg:flex flex-col">
        <div class="p-8 border-b border-slate-800">
            <a href="../index.php" class="text-xl font-bold text-white tracking-tight serif uppercase">Global <span class="text-gold">Admin</span></a>
        </div>
        <nav class="flex-1 p-6 space-y-4">
            <a href="index.php" class="flex items-center gap-3 text-slate-400 hover:text-white px-4 py-3 rounded-xl font-bold text-xs uppercase tracking-widest transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Overview
            </a>
            <a href="manage_books.php" class="flex items-center gap-3 text-gold bg-gold/5 px-4 py-3 rounded-xl font-bold text-xs uppercase tracking-widest border border-gold/20">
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
    </aside>

    <main class="flex-1 p-8 lg:p-12 overflow-y-auto">
        <header class="mb-12 flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-bold text-white serif mb-2">Library Management</h1>
                <p class="text-slate-500 tracking-widest uppercase text-[10px] font-bold">Manage collections, prices, and stock</p>
            </div>
            <a href="edit_book.php" class="bg-gold text-slate-950 px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-widest hover:scale-105 transition-all shadow-lg shadow-gold/10">Add New Work</a>
        </header>

        <div class="bg-card rounded-[2rem] border border-slate-800 overflow-hidden shadow-2xl">
            <table class="w-full text-left">
                <thead class="bg-slate-950/50 text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                    <tr>
                        <th class="p-6">Cover</th>
                        <th class="p-6">Literary Work</th>
                        <th class="p-6">Category</th>
                        <th class="p-6">Price</th>
                        <th class="p-6">Stock</th>
                        <th class="p-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    <?php foreach ($books as $book): ?>
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="p-6">
                                <img src="<?php echo h($book['cover_image']); ?>" class="w-12 h-16 object-cover rounded-lg grayscale hover:grayscale-0 transition-all">
                            </td>
                            <td class="p-6">
                                <div class="text-white font-bold text-sm serif"><?php echo h($book['title']); ?></div>
                                <div class="text-[10px] text-slate-500 uppercase tracking-widest mt-1"><?php echo h($book['author']); ?></div>
                            </td>
                            <td class="p-6">
                                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter"><?php echo h($book['category']); ?></span>
                            </td>
                            <td class="p-6 font-bold text-gold serif">$<?php echo number_format($book['price'], 2); ?></td>
                            <td class="py-6 px-6 text-center">
                                <?php if ($book['type'] === 'PDF'): ?>
                                    <span class="px-3 py-1 bg-emerald-500/10 text-emerald-500 text-[10px] font-bold rounded-full border border-emerald-500/20 uppercase tracking-widest">Unlimited</span>
                                <?php else: ?>
                                    <?php 
                                        $stock = (int)$book['stock_count'];
                                        $status_class = $stock > 10 ? 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20' : 
                                                       ($stock > 0 ? 'bg-amber-500/10 text-amber-500 border-amber-500/20' : 
                                                       'bg-red-500/10 text-red-500 border-red-500/20');
                                        $label = $stock > 10 ? 'In Stock' : ($stock > 0 ? 'Low Stock' : 'Out of Stock');
                                    ?>
                                    <div class="flex flex-col items-center gap-1">
                                        <span class="px-3 py-1 <?php echo $status_class; ?> text-[10px] font-bold rounded-full border uppercase tracking-widest">
                                            <?php echo $label; ?>
                                        </span>
                                        <span class="text-[10px] text-slate-500 font-bold"><?php echo $stock; ?> Units</span>
                                    </div>
                                <?php endif; ?>
                                <div class="text-[9px] text-slate-600 uppercase tracking-widest"><?php echo h($book['type']); ?></div>
                            </td>
                            <td class="p-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="edit_book.php?id=<?php echo $book['id']; ?>" class="text-[10px] font-bold uppercase tracking-widest text-gold border border-gold/20 px-4 py-2 rounded-lg hover:bg-gold hover:text-slate-950 transition-all">Edit</a>
                                    <form action="delete_book.php" method="POST" onsubmit="return confirm('Are you sure you want to permanently remove this literary work? All associated reviews and orders will be deleted.')">
                                        <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                                        <button type="submit" class="text-[10px] font-bold uppercase tracking-widest text-red-500/50 border border-red-500/10 px-4 py-2 rounded-lg hover:bg-red-500 hover:text-white transition-all">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
