<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user's orders with book details
$stmt = $pdo->prepare("SELECT o.*, b.title as book_title, b.type as book_type, b.file_path 
                     FROM orders o 
                     JOIN books b ON o.book_id = b.id 
                     WHERE o.user_id = ? 
                     ORDER BY o.order_timestamp DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

// Fetch available and active competitions
$stmt = $pdo->query("SELECT * FROM competitions WHERE end_date > NOW() AND is_active = 1");
$competitions = $stmt->fetchAll();

// Fetch user's recent submissions
$stmt = $pdo->prepare("SELECT s.*, c.title as comp_title 
                     FROM submissions s 
                     JOIN competitions c ON s.comp_id = c.id 
                     WHERE s.user_id = ? 
                     ORDER BY s.time_accessed DESC LIMIT 5");
$stmt->execute([$user_id]);
$my_submissions = $stmt->fetchAll();

// Fetch Wishlist
$stmt = $pdo->prepare("SELECT w.*, b.title as book_title, b.author as book_author, b.price as book_price, b.cover_image 
                     FROM wishlist w 
                     JOIN books b ON w.book_id = b.id 
                     WHERE w.user_id = ? 
                     ORDER BY w.added_date DESC");
$stmt->execute([$user_id]);
$wishlist = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard | Global Publisher Portal</title>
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

    <!-- Navigation -->
    <nav class="border-b border-slate-800 bg-elegant/90 backdrop-blur-xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <a href="index.php" class="text-2xl font-bold text-white tracking-tight serif">GLOBAL <span class="text-gold">PUBLISHER</span></a>
                <div class="hidden md:flex items-center space-x-8 text-xs uppercase tracking-widest font-bold">
                    <a href="index.php" class="hover:text-gold transition-colors">Home</a>
                    <a href="search.php" class="hover:text-gold transition-colors">Search</a>
                    <div class="h-4 w-px bg-slate-800"></div>
                    <span class="text-slate-500 lowercase tracking-normal font-medium">Hello, <?php echo h($_SESSION['user_name']); ?></span>
                    <a href="logout.php" class="bg-slate-800 px-4 py-2 rounded-full hover:bg-slate-700 transition-all">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        
        <header class="mb-16">
            <h1 class="text-5xl font-bold text-white serif mb-2">Member Dashboard</h1>
            <p class="text-slate-500 tracking-widest uppercase text-[10px] font-bold">Manage your collection and competition entries</p>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <!-- Main Content Area (Orders & Competitions) -->
            <div class="lg:col-span-2 space-y-12">
                
                <!-- Orders Section -->
                <section>
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-2xl font-bold text-white serif">My Acquisitions</h2>
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-900 px-3 py-1 rounded-full border border-slate-800"><?php echo count($orders); ?> Items</span>
                    </div>
                    
                    <div class="bg-card rounded-[2rem] border border-slate-800 overflow-hidden shadow-2xl">
                        <?php if (empty($orders)): ?>
                            <div class="p-16 text-center">
                                <svg class="w-16 h-16 text-slate-800 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                <p class="text-slate-500 font-light italic">Your library is currently empty.</p>
                                <a href="search.php" class="inline-block mt-6 text-gold font-bold uppercase tracking-widest text-[10px] border-b border-gold/30 hover:border-gold transition-all pb-1">Start Exploring</a>
                            </div>
                        <?php else: ?>
                            <table class="w-full text-left">
                                <thead class="bg-slate-950/50 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">
                                    <tr>
                                        <th class="p-6">Literary Work</th>
                                        <th class="p-6">Status</th>
                                        <th class="p-6 text-right">Access</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-800">
                                    <?php foreach ($orders as $order): ?>
                                        <tr class="group hover:bg-slate-800/30 transition-colors">
                                            <td class="p-6">
                                                <div class="font-bold text-white mb-1 serif"><?php echo h($order['book_title']); ?></div>
                                                <div class="text-[10px] text-slate-500 uppercase tracking-widest font-bold"><?php echo h($order['book_type']); ?></div>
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
                                                <div class="flex flex-col items-end gap-2">
                                                    <?php if ($order['book_type'] === 'PDF' && $order['status'] === 'Paid'): ?>
                                                        <a href="view_ebook.php?id=<?php echo $order['book_id']; ?>" class="bg-gold text-slate-950 px-4 py-2 rounded-lg text-[10px] font-bold uppercase tracking-widest shadow-lg shadow-gold/10 hover:scale-105 transition-transform">Open Reader</a>
                                                        <a href="<?php echo h($order['file_path']); ?>" class="text-[9px] text-slate-500 hover:text-gold transition-colors uppercase font-bold tracking-widest" download>Download PDF</a>
                                                    <?php elseif ($order['status'] === 'Pending'): ?>
                                                        <span class="text-[10px] text-slate-600 font-bold uppercase tracking-tighter italic">Awaiting Confirmation</span>
                                                    <?php else: ?>
                                                        <span class="text-[10px] text-slate-600 font-bold uppercase tracking-tighter">Processing...</span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- Active Competitions -->
                <section>
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-2xl font-bold text-white serif">Active Challenges</h2>
                        <a href="#" class="text-[10px] font-bold text-gold uppercase tracking-[0.2em] border-b border-gold/20 hover:border-gold transition-all pb-1">View Rules</a>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php foreach ($competitions as $comp): ?>
                            <div class="bg-card p-8 rounded-[2rem] border border-slate-800 relative overflow-hidden group hover:border-gold/30 transition-all shadow-xl">
                                <div class="absolute top-0 right-0 p-6 opacity-10 group-hover:opacity-20 transition-opacity">
                                    <svg class="w-12 h-12 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </div>
                                <div class="text-[10px] font-bold text-gold uppercase tracking-[0.3em] mb-4"><?php echo h($comp['type']); ?></div>
                                <h3 class="text-xl font-bold text-white mb-2 serif"><?php echo h($comp['title']); ?></h3>
                                <p class="text-slate-500 text-xs mb-8 line-clamp-2 font-light"><?php echo h($comp['rules']); ?></p>
                                <div class="flex items-center justify-between pt-6 border-t border-slate-800">
                                    <div class="text-[10px] font-bold text-slate-500 uppercase tracking-tighter">Ends: <?php echo date('M j', strtotime($comp['end_date'])); ?></div>
                                    <a href="competition.php?id=<?php echo $comp['id']; ?>" class="bg-slate-800 hover:bg-gold hover:text-slate-900 px-5 py-2 rounded-xl text-[10px] font-bold uppercase transition-all">Enter Hub</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- Wishlist Section -->
                <section>
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-2xl font-bold text-white serif">My Wishlist</h2>
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest bg-slate-900 px-3 py-1 rounded-full border border-slate-800"><?php echo count($wishlist); ?> Items</span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php if (empty($wishlist)): ?>
                            <div class="col-span-2 bg-card/50 p-12 rounded-[2rem] border border-slate-800 border-dashed text-center">
                                <p class="text-slate-600 italic text-sm">Your wishlist is empty. Explore the library to add books!</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($wishlist as $wish): ?>
                                <div class="bg-card p-6 rounded-3xl border border-slate-800 flex gap-6 group hover:border-gold/20 transition-all">
                                    <div class="w-20 h-28 bg-slate-900 rounded-xl overflow-hidden shrink-0">
                                        <img src="<?php echo $wish['cover_image'] ?: 'assets/img/default_cover.jpg'; ?>" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-white font-bold serif truncate"><?php echo h($wish['book_title']); ?></h3>
                                        <p class="text-slate-500 text-xs mb-4">by <?php echo h($wish['book_author']); ?></p>
                                        <div class="flex items-center justify-between mt-auto">
                                            <span class="text-gold font-bold text-sm">$<?php echo number_format($wish['book_price'], 2); ?></span>
                                            <div class="flex gap-2">
                                                <a href="book_details.php?id=<?php echo $wish['book_id']; ?>" class="text-[9px] font-bold uppercase tracking-widest bg-slate-800 hover:bg-slate-700 px-3 py-1.5 rounded-lg transition-colors">Details</a>
                                                <form action="toggle_wishlist.php" method="POST" class="inline">
                                                    <input type="hidden" name="book_id" value="<?php echo $wish['book_id']; ?>">
                                                    <input type="hidden" name="action" value="remove">
                                                    <button type="submit" class="text-[9px] font-bold uppercase tracking-widest text-red-500/50 hover:text-red-500 transition-colors px-3 py-1.5">Remove</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </section>
            </div>

            <!-- Sidebar (User Profile & Submissions) -->
            <div class="space-y-12">
                
                <!-- Profile Summary -->
                <section class="bg-card p-10 rounded-[2.5rem] border border-slate-800 shadow-2xl">
                    <div class="w-20 h-20 bg-gold rounded-full flex items-center justify-center mx-auto mb-6 text-slate-950 font-bold text-2xl serif">
                        <?php echo substr($_SESSION['user_name'], 0, 1); ?>
                    </div>
                    <div class="text-center mb-10">
                        <h3 class="text-xl font-bold text-white serif mb-1"><?php echo h($_SESSION['user_name']); ?></h3>
                        <span class="inline-block px-4 py-1 rounded-full bg-gold/10 text-gold text-[9px] font-bold uppercase tracking-widest border border-gold/20"><?php echo h($_SESSION['membership_level']); ?> Member</span>
                    </div>
                    <div class="space-y-4 pt-8 border-t border-slate-800">
                        <a href="profile.php" class="block text-xs font-bold text-slate-400 hover:text-white transition-colors uppercase tracking-widest">Edit Profile</a>
                        <a href="profile.php" class="block text-xs font-bold text-slate-400 hover:text-white transition-colors uppercase tracking-widest">Account Settings</a>
                        <a href="billing.php" class="block text-xs font-bold text-slate-400 hover:text-white transition-colors uppercase tracking-widest">Billing History</a>
                    </div>
                </section>

                <!-- My Recent Submissions -->
                <section>
                    <h2 class="text-xl font-bold text-white serif mb-8">Recent Submissions</h2>
                    <div class="space-y-4">
                        <?php if (empty($my_submissions)): ?>
                            <p class="text-slate-600 text-xs italic">No recent entries found.</p>
                        <?php else: ?>
                            <?php foreach ($my_submissions as $sub): ?>
                                <div class="bg-card/50 p-6 rounded-2xl border border-slate-800">
                                    <div class="flex justify-between items-start mb-3">
                                        <h4 class="text-sm font-bold text-slate-300 truncate pr-2"><?php echo h($sub['comp_title']); ?></h4>
                                        <span class="shrink-0 px-2 py-0.5 rounded text-[8px] font-bold uppercase tracking-tighter 
                                            <?php echo $sub['status'] === 'Submitted' ? 'bg-emerald-500/10 text-emerald-500' : 'bg-slate-800 text-slate-500'; ?>">
                                            <?php echo h($sub['status']); ?>
                                        </span>
                                    </div>
                                    <div class="text-[9px] text-slate-600 uppercase tracking-widest">
                                        <?php echo $sub['time_submitted'] ? date('M j, Y', strtotime($sub['time_submitted'])) : 'In Progress'; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </section>

            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-24 border-t border-slate-900 py-12 text-center">
        <p class="text-slate-600 text-[10px] uppercase tracking-[0.3em] font-medium">&copy; <?php echo date('Y'); ?> GLOBAL PUBLISHER PORTAL. ALL RIGHTS RESERVED.</p>
    </footer>

</body>
</html>
