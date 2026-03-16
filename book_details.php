<?php
require_once 'config.php';

$book_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

if (!$book_id) {
    header('Location: index.php');
    exit;
}

// Fetch book details
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$book_id]);
$book = $stmt->fetch();

if (!$book) {
    header('Location: index.php');
    exit;
}

$is_logged_in = isLoggedIn();

// Check if book is in wishlist
$is_in_wishlist = false;
if ($is_logged_in) {
    $stmt = $pdo->prepare("SELECT 1 FROM wishlist WHERE user_id = ? AND book_id = ?");
    $stmt->execute([$_SESSION['user_id'], $book_id]);
    $is_in_wishlist = (bool)$stmt->fetch();
}

// Fetch Reviews
$stmt = $pdo->prepare("SELECT r.*, u.name as user_name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.book_id = ? ORDER BY r.review_date DESC");
$stmt->execute([$book_id]);
$reviews = $stmt->fetchAll();

// Calculate Average Rating
$avg_rating = 0;
if (count($reviews) > 0) {
    $total_rating = array_sum(array_column($reviews, 'rating'));
    $avg_rating = round($total_rating / count($reviews), 1);
}

$placeholders = [
    'Fiction' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&q=80&w=800',
    'Academic' => 'https://images.unsplash.com/photo-1532012197267-da84d127e765?auto=format&fit=crop&q=80&w=800',
    'Comics' => 'https://images.unsplash.com/photo-1612036782180-6f0b6cd846fe?auto=format&fit=crop&q=80&w=800',
    'GK' => 'https://images.unsplash.com/photo-1472173148041-00294f0814a2?auto=format&fit=crop&q=80&w=800'
];
$hero_img = $placeholders[$book['category']] ?? 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&q=80&w=800';
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($book['title']); ?> | Global Publisher Portal</title>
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
                <div class="hidden md:flex items-center space-x-10 text-xs uppercase tracking-widest font-medium">
                    <a href="index.php" class="hover:text-gold transition-colors">Home</a>
                    <a href="about.php" class="hover:text-gold transition-colors">About</a>
                    <a href="contact.php" class="hover:text-gold transition-colors">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-20 grid grid-cols-1 lg:grid-cols-12 gap-16">
        
        <!-- Book Cover & Actions -->
        <div class="lg:col-span-5">
            <div class="sticky top-32 space-y-8">
                <div class="relative group">
                    <img src="<?php echo $hero_img; ?>" alt="<?php echo h($book['title']); ?>" class="w-full aspect-[3/4] object-cover rounded-[2rem] shadow-2xl grayscale group-hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 rounded-[2rem] border border-white/5 pointer-events-none"></div>
                </div>
                
                <div class="bg-card p-8 rounded-[2rem] border border-slate-800">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-widest mb-1">Price</div>
                            <div class="text-3xl font-bold text-white serif">$<?php echo number_format($book['price'], 2); ?></div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-slate-500 uppercase tracking-widest mb-1">Format</div>
                            <div class="bg-gold text-slate-950 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest"><?php echo h($book['type']); ?></div>
                        </div>
                    </div>
                    
                    <?php if ($is_logged_in): ?>
                        <form action="process_order.php" method="POST" class="space-y-4">
                            <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                            <div class="space-y-2">
                                <label class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500 ml-1">Payment Method</label>
                                <select name="payment_method" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold transition-all">
                                    <option value="Credit Card">Credit Card</option>
                                    <option value="DD">Demand Draft (DD)</option>
                                    <option value="Cheque">Cheque</option>
                                    <option value="VPP">Value Payable Post (VPP)</option>
                                </select>
                            </div>
                            <button type="submit" class="w-full bg-gold text-slate-950 py-4 rounded-xl font-bold uppercase tracking-widest text-xs hover:scale-[1.02] transition-all shadow-xl shadow-gold/10 mt-4">
                                Acquire This Work
                            </button>
                        </form>

                        <form action="toggle_wishlist.php" method="POST" class="mt-4">
                            <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                            <input type="hidden" name="action" value="<?php echo $is_in_wishlist ? 'remove' : 'add'; ?>">
                            <button type="submit" class="w-full border <?php echo $is_in_wishlist ? 'border-red-500/30 text-red-500 bg-red-500/5' : 'border-slate-700 text-slate-400 hover:border-gold hover:text-gold'; ?> py-4 rounded-xl font-bold uppercase tracking-widest text-xs transition-all flex items-center justify-center gap-2">
                                <svg class="w-4 h-4 <?php echo $is_in_wishlist ? 'fill-current' : ''; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                <?php echo $is_in_wishlist ? 'In Wishlist' : 'Add to Wishlist'; ?>
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="text-center">
                            <p class="text-slate-500 text-sm mb-6">Login to acquire this work and unlock detailed content.</p>
                            <a href="login.php" class="inline-block w-full bg-slate-800 text-white py-4 rounded-xl font-bold uppercase tracking-widest text-xs hover:bg-slate-700 transition-all">Login to Purchase</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Book Content -->
        <div class="lg:col-span-7 py-4">
            <span class="text-gold text-xs font-bold uppercase tracking-[0.3em] mb-4 block"><?php echo h($book['category']); ?></span>
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 serif leading-tight"><?php echo h($book['title']); ?></h1>
            <p class="text-xl text-slate-400 mb-12 italic">by <span class="text-white not-italic font-bold tracking-tight"><?php echo h($book['author']); ?></span></p>
            
            <div class="space-y-16">
                <section>
                    <h3 class="text-gold text-[10px] font-bold uppercase tracking-[0.3em] mb-6 border-b border-slate-800 pb-2 inline-block">Abstract</h3>
                    <p class="text-lg text-slate-300 font-light leading-relaxed">
                        <?php echo nl2br(h($book['brief_description'])); ?>
                    </p>
                </section>

                <section>
                    <h3 class="text-gold text-[10px] font-bold uppercase tracking-[0.3em] mb-6 border-b border-slate-800 pb-2 inline-block">Detailed Overview</h3>
                    <?php if ($is_logged_in): ?>
                        <div class="prose prose-invert prose-lg max-w-none text-slate-400 font-light leading-relaxed">
                            <?php echo nl2br(h($book['detailed_description'])); ?>
                        </div>
                    <?php else: ?>
                        <div class="bg-slate-900/50 p-12 rounded-[2rem] border border-slate-800 text-center relative overflow-hidden">
                            <div class="absolute inset-0 backdrop-blur-md opacity-20"></div>
                            <div class="relative z-10">
                                <svg class="w-12 h-12 text-slate-700 mx-auto mb-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                                <h4 class="text-white font-bold mb-2 serif">Premium Content Gated</h4>
                                <p class="text-sm text-slate-500 mb-8">Detailed descriptions and digital downloads are exclusive to registered members.</p>
                                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                                    <a href="login.php" class="text-gold font-bold uppercase text-[10px] tracking-widest border border-gold px-8 py-3 rounded-full hover:bg-gold hover:text-slate-950 transition-all">Login</a>
                                    <a href="register.php" class="text-slate-400 font-bold uppercase text-[10px] tracking-widest hover:text-white transition-all py-3 px-8">Create Account</a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </section>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-8 py-12 border-t border-slate-800">
                    <div>
                        <div class="text-[10px] text-slate-500 uppercase tracking-widest mb-2">Language</div>
                        <div class="text-white font-bold">English</div>
                    </div>
                    <?php if ($book['weight'] > 0): ?>
                    <div>
                        <div class="text-[10px] text-slate-500 uppercase tracking-widest mb-2">Shipping Weight</div>
                        <div class="text-white font-bold"><?php echo h($book['weight']); ?> kg</div>
                    </div>
                    <?php endif; ?>
                    <div>
                        <div class="text-[10px] text-slate-500 uppercase tracking-widest mb-2">Stock Availability</div>
                        <div class="text-white font-bold"><?php echo $book['stock_count'] > 0 ? 'In Stock' : 'Out of Stock'; ?></div>
                    </div>
                </div>

                <!-- Reviews Section -->
                <section class="pt-16 border-t border-slate-800">
                    <h3 class="text-gold text-[10px] font-bold uppercase tracking-[0.3em] mb-12 border-b border-slate-800 pb-2 inline-block">Community Reviews</h3>
                    
                    <div class="space-y-10">
                        <?php if (empty($reviews)): ?>
                            <p class="text-slate-500 italic text-sm">No reviews yet. Be the first to share your thoughts!</p>
                        <?php else: ?>
                            <?php foreach ($reviews as $review): ?>
                                <div class="bg-slate-900/30 p-8 rounded-3xl border border-slate-800/50">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <div class="text-white font-bold text-sm mb-1"><?php echo h($review['user_name']); ?></div>
                                            <div class="text-[10px] text-slate-600 uppercase tracking-widest"><?php echo date('M j, Y', strtotime($review['review_date'])); ?></div>
                                        </div>
                                        <div class="flex text-gold">
                                            <?php for($i=1; $i<=5; $i++): ?>
                                                <svg class="w-3 h-3 <?php echo $i <= $review['rating'] ? 'fill-current' : 'text-slate-800'; ?>" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <p class="text-slate-400 text-sm leading-relaxed font-light"><?php echo h($review['comment']); ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <?php if ($is_logged_in): ?>
                        <div class="mt-16 bg-card p-10 rounded-[2rem] border border-slate-800">
                            <h4 class="text-white font-bold mb-6 serif">Write a Review</h4>
                            <form action="submit_review.php" method="POST" class="space-y-6">
                                <input type="hidden" name="book_id" value="<?php echo $book_id; ?>">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Rating</label>
                                    <select name="rating" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold outline-none transition-all">
                                        <option value="5">5 - Excellent</option>
                                        <option value="4">4 - Very Good</option>
                                        <option value="3">3 - Good</option>
                                        <option value="2">2 - Fair</option>
                                        <option value="1">1 - Poor</option>
                                    </select>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Your Thoughts</label>
                                    <textarea name="comment" required class="w-full h-32 bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold outline-none transition-all resize-none"></textarea>
                                </div>
                                <button type="submit" class="bg-gold text-slate-950 px-8 py-3 rounded-xl font-bold uppercase tracking-widest text-[10px] hover:scale-105 transition-all">Submit Review</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </section>
            </div>
        </div>
    </main>
</body>
</html>
