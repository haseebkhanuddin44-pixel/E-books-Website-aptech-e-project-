<?php
require_once 'config.php';

$category = filter_input(INPUT_GET, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
$allowed_categories = ['Comics', 'GK', 'Literature', 'Academic', 'Fiction'];

if (!$category || !in_array($category, $allowed_categories)) {
    header('Location: index.php');
    exit;
}

// Fetch books in this category
$stmt = $pdo->prepare("SELECT * FROM books WHERE category = ? ORDER BY title ASC");
$stmt->execute([$category]);
$books = $stmt->fetchAll();

// Category imagery
$cat_hero_images = [
    'Fiction' => 'https://images.unsplash.com/photo-1516979187457-637abb4f9353?auto=format&fit=crop&q=80&w=2000',
    'Academic' => 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&q=80&w=2000',
    'Comics' => 'https://images.unsplash.com/photo-1541963463532-d68292c34b19?auto=format&fit=crop&q=80&w=2000',
    'GK' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&q=80&w=2000',
    'Literature' => 'https://images.unsplash.com/photo-1474932430478-367dbb6832c1?auto=format&fit=crop&q=80&w=2000'
];
$hero_img = $cat_hero_images[$category];
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $category; ?> Collection | Global Publisher Portal</title>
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
                    <a href="search.php" class="hover:text-gold transition-colors">Search</a>
                    <a href="dashboard.php" class="hover:text-gold transition-colors">Dashboard</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Category Hero -->
    <header class="relative h-[40vh] flex items-center justify-center overflow-hidden">
        <img src="<?php echo $hero_img; ?>" class="absolute inset-0 w-full h-full object-cover opacity-30 grayscale" alt="<?php echo $category; ?>">
        <div class="absolute inset-0 bg-gradient-to-b from-elegant/0 via-elegant/50 to-elegant"></div>
        <div class="relative z-10 text-center">
            <span class="text-gold text-xs font-bold uppercase tracking-[0.4em] mb-4 block">Archive Collection</span>
            <h1 class="text-6xl md:text-8xl font-bold text-white serif tracking-tighter"><?php echo $category; ?></h1>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-24">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            <?php foreach ($books as $book): ?>
                <div class="group">
                    <a href="book_details.php?id=<?php echo $book['id']; ?>" class="block mb-6 relative overflow-hidden rounded-2xl aspect-[3/4]">
                        <img src="<?php echo h($book['cover_image']); ?>" class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-110 transition-all duration-700" alt="<?php echo h($book['title']); ?>">
                        <div class="absolute top-4 right-4 bg-gold text-slate-900 px-3 py-1 rounded-full text-[9px] font-bold uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity">
                            <?php echo h($book['type']); ?>
                        </div>
                    </a>
                    <div class="text-gold text-[10px] font-bold uppercase tracking-widest mb-2"><?php echo h($book['author']); ?></div>
                    <h3 class="text-xl font-bold text-white serif mb-4 group-hover:text-gold transition-colors line-clamp-1">
                        <a href="book_details.php?id=<?php echo $book['id']; ?>"><?php echo h($book['title']); ?></a>
                    </h3>
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-bold text-slate-300 serif">$<?php echo number_format($book['price'], 2); ?></span>
                        <a href="book_details.php?id=<?php echo $book['id']; ?>" class="text-[10px] font-bold uppercase tracking-widest border-b border-gold/20 hover:border-gold transition-all pb-1">View Archive</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($books)): ?>
            <div class="text-center py-20">
                <p class="text-slate-500 italic">This archive is currently being curated. Check back soon for new arrivals.</p>
                <a href="index.php" class="inline-block mt-8 text-gold font-bold uppercase tracking-widest text-xs border border-gold/20 px-8 py-3 rounded-full hover:bg-gold hover:text-slate-950 transition-all">Return to Portal</a>
            </div>
        <?php endif; ?>
    </main>

    <footer class="border-t border-slate-900 py-20 text-center">
        <p class="text-slate-600 text-[10px] uppercase tracking-[0.3em] font-medium">&copy; <?php echo date('Y'); ?> GLOBAL PUBLISHER PORTAL. ALL RIGHTS RESERVED.</p>
    </footer>

</body>
</html>
