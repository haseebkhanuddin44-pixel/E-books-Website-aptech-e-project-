<?php
require_once 'config.php';

// Fetch New Releases (latest 4 books)
$stmt = $pdo->query("SELECT * FROM books ORDER BY id DESC LIMIT 4");
$new_releases = $stmt->fetchAll();

// Fetch Featured Books
$stmt = $pdo->query("SELECT * FROM books WHERE is_featured = 1 LIMIT 3");
$featured_books = $stmt->fetchAll();

// Fetch Bestsellers (top 4 books by price)
$stmt = $pdo->query("SELECT * FROM books ORDER BY price DESC LIMIT 4");
$bestsellers = $stmt->fetchAll();

// Fetch Competition Winners
$stmt = $pdo->query("SELECT s.*, u.name as user_name, c.title as comp_title 
                     FROM submissions s 
                     JOIN users u ON s.user_id = u.id 
                     JOIN competitions c ON s.comp_id = c.id 
                     WHERE s.status = 'Submitted' 
                     ORDER BY s.time_submitted DESC LIMIT 3");
$winners = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Publisher Portal | Premium Literary Works</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .serif { font-family: 'Playfair Display', serif; }
        .bg-elegant { background-color: #020617; } /* Slate 950 */
        .text-gold { color: #facc15; } /* Yellow 400 */
        .btn-gold { background-color: #facc15; color: #020617; }
        .btn-gold:hover { background-color: #eab308; transform: translateY(-2px); }
        .bg-card { background-color: #0f172a; } /* Slate 900 */
        .card-hover:hover { border-color: #facc15; box-shadow: 0 0 20px rgba(250, 204, 21, 0.1); }
    </style>
</head>
<body class="bg-elegant text-slate-200 min-h-screen">

    <!-- Navigation -->
    <nav class="border-b border-slate-800 bg-elegant/90 backdrop-blur-xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gold rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-slate-900" fill="currentColor" viewBox="0 0 20 20"><path d="M9 4.804A7.993 7.993 0 003 11.518V15a1 1 0 001.447.894l2.106-1.053A1 1 0 017 14.236V11a1 1 0 00-2 0v2.236l-1.447.724v-2.442a5.993 5.993 0 014.447-5.714V11a1 1 0 102 0V5.804a5.993 5.993 0 014.447 5.714v2.442l-1.447-.724V11a1 1 0 10-2 0v3.236a1 1 0 01-.553.894l-2.106 1.053A1 1 0 009 15v-3.482z"></path></svg>
                    </div>
                    <span class="text-2xl font-bold text-white tracking-tight serif">GLOBAL <span class="text-gold">PUBLISHER</span></span>
                </div>
                <div class="hidden md:flex items-center space-x-10">
                    <a href="index.php" class="text-gold font-semibold tracking-wide uppercase text-xs">Home</a>
                    <a href="about.php" class="hover:text-gold transition-colors font-medium text-xs uppercase tracking-widest">About</a>
                    <a href="contact.php" class="hover:text-gold transition-colors font-medium text-xs uppercase tracking-widest">Contact</a>
                    <?php if (isLoggedIn()): ?>
                        <a href="dashboard.php" class="hover:text-gold transition-colors font-medium text-xs uppercase tracking-widest">Dashboard</a>
                        <a href="logout.php" class="bg-slate-800 px-5 py-2 rounded-full text-xs font-bold uppercase hover:bg-slate-700 transition-all">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="hover:text-gold transition-colors font-medium text-xs uppercase tracking-widest">Login</a>
                        <a href="register.php" class="btn-gold px-6 py-2.5 rounded-full font-bold text-xs uppercase transition-all shadow-lg shadow-gold/10">Join Now</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative overflow-hidden pt-32 pb-48">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&q=80&w=2000" class="w-full h-full object-cover opacity-20 grayscale" alt="Library Background">
            <div class="absolute inset-0 bg-gradient-to-b from-elegant/0 via-elegant/80 to-elegant"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <span class="inline-block py-1 px-4 rounded-full border border-gold/30 text-gold text-xs font-bold uppercase tracking-widest mb-8 animate-pulse">Established 1994</span>
            <h1 class="text-6xl md:text-8xl font-bold text-white mb-8 tracking-tighter serif leading-tight">
                Curating the <br><span class="text-gold">Future</span> of Literature
            </h1>
            <p class="text-xl text-slate-400 max-w-2xl mx-auto mb-12 font-light leading-relaxed">
                From limited edition hardcopies to instantaneous digital treasures. Join our community of elite readers and visionary writers.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-6">
                <a href="#new-releases" class="btn-gold px-10 py-4 rounded-full font-bold text-sm uppercase shadow-2xl shadow-gold/20 flex items-center justify-center gap-2">
                    Explore Library
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </a>
                <a href="search.php" class="bg-slate-800/50 backdrop-blur text-white px-10 py-4 rounded-full font-bold text-sm uppercase hover:bg-slate-700 border border-slate-700 transition-all">Advanced Search</a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-24 relative z-20 pb-24">
        
        <!-- Stats Summary -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-32">
            <?php 
                $stats = [
                    ['12k+', 'Books Released'],
                    ['850+', 'Authors'],
                    ['45k+', 'Readers'],
                    ['150+', 'Awards']
                ];
                foreach ($stats as $stat):
            ?>
            <div class="bg-card/80 backdrop-blur p-8 rounded-3xl border border-slate-800 text-center">
                <div class="text-3xl font-bold text-gold serif mb-1"><?php echo $stat[0]; ?></div>
                <div class="text-xs text-slate-500 uppercase tracking-widest"><?php echo $stat[1]; ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- New Releases -->
        <section id="new-releases" class="mb-32">
            <div class="flex items-end justify-between mb-16">
                <div>
                    <span class="text-gold text-xs font-bold uppercase tracking-widest mb-2 block">The Latest</span>
                    <h2 class="text-5xl font-bold text-white serif">New Releases</h2>
                </div>
                <a href="search.php" class="group flex items-center gap-2 text-slate-400 hover:text-gold transition-all">
                    View Entire Collection
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php 
                $placeholders = [
                    'Fiction' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&q=80&w=800',
                    'Academic' => 'https://images.unsplash.com/photo-1532012197267-da84d127e765?auto=format&fit=crop&q=80&w=800',
                    'Comics' => 'https://images.unsplash.com/photo-1612036782180-6f0b6cd846fe?auto=format&fit=crop&q=80&w=800',
                    'GK' => 'https://images.unsplash.com/photo-1472173148041-00294f0814a2?auto=format&fit=crop&q=80&w=800'
                ];
                foreach ($new_releases as $book): 
                    $img = $book['cover_image'] ?: ($placeholders[$book['category']] ?? 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&q=80&w=800');
                ?>
                    <div class="bg-card rounded-3xl overflow-hidden border border-slate-800 transition-all card-hover group">
                        <div class="h-80 relative overflow-hidden">
                            <img src="<?php echo h($img); ?>" alt="<?php echo h($book['title']); ?>" class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-110 transition-all duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-card via-transparent to-transparent opacity-60"></div>
                            <div class="absolute top-6 right-6 bg-gold text-slate-900 px-4 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-xl">
                                <?php echo h($book['type']); ?>
                            </div>
                        </div>
                        <div class="p-8">
                            <div class="text-gold text-[10px] font-bold uppercase tracking-[0.2em] mb-3">
                                <a href="category.php?name=<?php echo urlencode($book['category']); ?>" class="hover:underline"><?php echo h($book['category']); ?></a>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2 leading-tight serif truncate"><?php echo h($book['title']); ?></h3>
                            <p class="text-slate-500 text-sm mb-6 italic">by <?php echo h($book['author']); ?></p>
                            <p class="text-slate-400 text-sm line-clamp-2 mb-8 font-light leading-relaxed">
                                <?php echo h($book['brief_description']); ?>
                            </p>
                            <div class="flex items-center justify-between">
                                <span class="text-2xl font-bold text-white serif tracking-tighter">$<?php echo number_format($book['price'], 2); ?></span>
                                <a href="book_details.php?id=<?php echo $book['id']; ?>" class="bg-slate-800 hover:bg-gold hover:text-slate-900 px-6 py-2.5 rounded-xl text-xs font-bold uppercase transition-all">Details</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Featured Collections -->
        <section class="mb-32">
            <div class="flex items-end justify-between mb-16">
                <div>
                    <span class="text-gold text-xs font-bold uppercase tracking-widest mb-2 block">Curated Picks</span>
                    <h2 class="text-5xl font-bold text-white serif">Featured Collections</h2>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <?php foreach ($featured_books as $book): 
                    $img = $book['cover_image'] ?: ($placeholders[$book['category']] ?? 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&q=80&w=800');
                ?>
                    <div class="group relative overflow-hidden rounded-[2.5rem] bg-card border border-slate-800 hover:border-gold/30 transition-all duration-500">
                        <div class="aspect-[4/5] overflow-hidden">
                            <img src="<?php echo h($img); ?>" class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-110 transition-all duration-700">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-elegant via-elegant/20 to-transparent opacity-90"></div>
                        <div class="absolute bottom-0 p-8 w-full">
                            <div class="text-gold text-[10px] font-bold uppercase tracking-[0.2em] mb-2"><?php echo h($book['category']); ?></div>
                            <h3 class="text-2xl font-bold text-white serif mb-4"><?php echo h($book['title']); ?></h3>
                            <a href="book_details.php?id=<?php echo $book['id']; ?>" class="inline-flex items-center gap-2 text-white text-xs font-bold uppercase tracking-widest group/link">
                                Explore Work 
                                <svg class="w-4 h-4 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Bestsellers -->
        <section class="mb-32">
            <div class="bg-card/30 backdrop-blur-sm rounded-[3rem] p-16 border border-slate-800">
                <div class="text-center mb-16">
                    <span class="text-gold text-xs font-bold uppercase tracking-widest mb-2 block">Most Coveted</span>
                    <h2 class="text-5xl font-bold text-white serif">The Bestsellers</h2>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <?php foreach ($bestsellers as $book): 
                        $img = $book['cover_image'] ?: ($placeholders[$book['category']] ?? 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&q=80&w=800');
                    ?>
                        <a href="book_details.php?id=<?php echo $book['id']; ?>" class="flex gap-8 p-6 bg-elegant/50 rounded-3xl border border-slate-800/50 hover:border-gold/20 transition-all group">
                            <div class="w-24 h-32 rounded-xl overflow-hidden shrink-0">
                                <img src="<?php echo h($img); ?>" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all">
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-white serif mb-1"><?php echo h($book['title']); ?></h4>
                                <p class="text-slate-500 text-sm mb-4"><?php echo h($book['author']); ?></p>
                                <span class="text-gold font-bold serif">$<?php echo number_format($book['price'], 2); ?></span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Story Section -->
        <section class="mb-32 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&q=80&w=1200" class="rounded-[3rem] shadow-2xl grayscale brightness-75" alt="Featured">
                <div class="absolute -bottom-10 -right-10 bg-gold p-12 rounded-[3rem] hidden md:block">
                    <div class="text-5xl font-bold text-slate-950 serif mb-2">30%</div>
                    <div class="text-xs text-slate-900 font-bold uppercase tracking-widest">Off Premium Memberships</div>
                </div>
            </div>
            <div class="lg:pl-12">
                <span class="text-gold text-xs font-bold uppercase tracking-widest mb-4 block">Our Story</span>
                <h2 class="text-5xl font-bold text-white mb-8 serif leading-tight">Beyond the Printed Page</h2>
                <p class="text-slate-400 text-lg mb-8 leading-relaxed font-light">
                    Global Publisher isn't just a bookstore; it's a sanctuary for those who believe in the power of words. Since our inception, we've bridged the gap between traditional craftsmanship and modern accessibility.
                </p>
                <div class="space-y-6 mb-12">
                    <div class="flex items-start gap-4">
                        <div class="w-6 h-6 rounded-full bg-gold/20 flex items-center justify-center mt-1">
                            <svg class="w-3 h-3 text-gold" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                        </div>
                        <p class="text-slate-300">Exclusive digital-first releases for Premium members.</p>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-6 h-6 rounded-full bg-gold/20 flex items-center justify-center mt-1">
                            <svg class="w-3 h-3 text-gold" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                        </div>
                        <p class="text-slate-300">Worldwide shipping for limited edition hardcopies.</p>
                    </div>
                </div>
                <a href="about.php" class="inline-block border-b-2 border-gold pb-2 text-gold font-bold tracking-widest uppercase text-xs hover:text-white hover:border-white transition-all">Learn More About Us</a>
            </div>
        </section>

        <!-- Winners Section -->
        <section class="mb-32 bg-emerald-950/20 border border-emerald-500/20 rounded-[3rem] p-16 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-12 opacity-5">
                <svg class="w-64 h-64 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            </div>
            
            <div class="text-center mb-20 relative z-10">
                <span class="bg-emerald-500/10 text-emerald-400 px-6 py-2 rounded-full text-xs font-bold uppercase tracking-widest">Hall of Fame</span>
                <h2 class="text-5xl font-bold mt-6 serif text-white">Competition Winners</h2>
                <p class="text-slate-500 mt-4 font-light">The brilliant minds that conquered our writing challenges.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 relative z-10">
                <?php if (empty($winners)): ?>
                    <p class="col-span-3 text-center text-slate-500 italic py-12">New winners are announced every Sunday at midnight.</p>
                <?php else: ?>
                    <?php foreach ($winners as $winner): ?>
                        <div class="bg-elegant/60 backdrop-blur p-10 rounded-3xl border border-emerald-500/10 text-center group hover:border-emerald-500/40 transition-all">
                            <div class="w-24 h-24 bg-emerald-500/10 rounded-full flex items-center justify-center mx-auto mb-8 border border-emerald-500/20 group-hover:scale-110 transition-transform duration-500">
                                <svg class="w-10 h-10 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                            <h4 class="text-2xl font-bold mb-2 serif text-white"><?php echo h($winner['user_name']); ?></h4>
                            <p class="text-emerald-400 font-bold text-[10px] mb-6 uppercase tracking-widest"><?php echo h($winner['comp_title']); ?></p>
                            <div class="text-slate-500 text-[10px] uppercase tracking-tighter">Announced: <?php echo date('M j, Y', strtotime($winner['time_submitted'])); ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 border-t border-slate-900 pt-24 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-20">
                <div class="col-span-2">
                    <span class="text-3xl font-bold text-white tracking-tighter serif mb-8 block">GLOBAL <span class="text-gold">PUBLISHER</span></span>
                    <p class="text-slate-500 max-w-sm leading-relaxed mb-8">
                        The definitive destination for literary enthusiasts. We provide the tools for creators to share their vision and for readers to explore new worlds.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-900 flex items-center justify-center hover:bg-gold hover:text-slate-900 transition-all"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"></path></svg></a>
                        <!-- Add other icons -->
                    </div>
                </div>
                <div>
                    <h4 class="text-white font-bold uppercase text-xs tracking-widest mb-8">Company</h4>
                    <ul class="space-y-4 text-slate-500 text-sm">
                        <li><a href="about.php" class="hover:text-gold transition-colors">Our Story</a></li>
                        <li><a href="contact.php" class="hover:text-gold transition-colors">Careers</a></li>
                        <li><a href="#" class="hover:text-gold transition-colors">Press Kit</a></li>
                        <li><a href="#" class="hover:text-gold transition-colors">Terms of Service</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold uppercase text-xs tracking-widest mb-8">Support</h4>
                    <ul class="space-y-4 text-slate-500 text-sm">
                        <li><a href="contact.php" class="hover:text-gold transition-colors">Help Center</a></li>
                        <li><a href="#" class="hover:text-gold transition-colors">Shipping Info</a></li>
                        <li><a href="#" class="hover:text-gold transition-colors">Return Policy</a></li>
                        <li><a href="#" class="hover:text-gold transition-colors">FAQ</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-900 pt-12 text-center">
                <p class="text-slate-600 text-xs uppercase tracking-[0.3em] font-medium">&copy; <?php echo date('Y'); ?> GLOBAL PUBLISHER PORTAL. ALL RIGHTS RESERVED.</p>
            </div>
        </div>
    </footer>

</body>
</html>

