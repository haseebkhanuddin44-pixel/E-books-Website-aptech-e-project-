<?php
require_once 'config.php';

// Get categories for initial filter
$cat_stmt = $pdo->query("SELECT DISTINCT category FROM books WHERE category IS NOT NULL");
$categories = $cat_stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Search - Global Publisher</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-elegant { background-color: #0f172a; }
        .text-gold { color: #fbbf24; }
        .bg-card { background-color: #1e293b; }
    </style>
</head>
<body class="bg-elegant text-slate-200 min-h-screen">

    <nav class="border-b border-slate-700 p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="index.php" class="text-xl font-bold text-gold">GLOBAL PUBLISHER</a>
            <a href="dashboard.php" class="text-slate-400 hover:text-white transition-colors">Dashboard</a>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-12">
        <header class="mb-12 text-center">
            <h1 class="text-4xl font-bold mb-4">Advanced Search</h1>
            <p class="text-slate-400">Filter our library by category, author, or keyword.</p>
        </header>

        <!-- Filters -->
        <div class="bg-card p-8 rounded-3xl border border-slate-700 shadow-2xl mb-12">
            <form id="searchForm" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Keyword</label>
                    <input type="text" name="query" id="queryInput" placeholder="Title or description..." class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold outline-none transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Category</label>
                    <select name="category" id="categorySelect" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold outline-none transition-all">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo h($cat); ?>"><?php echo h($cat); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Author</label>
                    <input type="text" name="author" id="authorInput" placeholder="Author name..." class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gold outline-none transition-all">
                </div>
            </form>
        </div>

        <!-- Results Grid -->
        <div id="resultsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- AJAX results will appear here -->
        </div>

        <div id="loading" class="hidden text-center py-20">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-gold mx-auto"></div>
        </div>
        
        <div id="noResults" class="hidden text-center py-20">
            <p class="text-xl text-slate-500 italic">No books found matching your criteria.</p>
        </div>
    </main>

    <script>
        const searchForm = document.getElementById('searchForm');
        const resultsGrid = document.getElementById('resultsGrid');
        const loading = document.getElementById('loading');
        const noResults = document.getElementById('noResults');

        async function performSearch() {
            const formData = new FormData(searchForm);
            const params = new URLSearchParams(formData);
            
            loading.classList.remove('hidden');
            resultsGrid.innerHTML = '';
            noResults.classList.add('hidden');

            try {
                const response = await fetch(`api/search_books.php?${params.toString()}`);
                const data = await response.json();

                loading.classList.add('hidden');

                if (data.success && data.data.length > 0) {
                    data.data.forEach(book => {
                        const card = `
                            <div class="bg-card rounded-2xl overflow-hidden border border-slate-700 hover:-translate-y-2 transition-all">
                                <div class="h-48 bg-slate-800 relative">
                                    <img src="${book.cover_image || 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&q=80&w=800'}" alt="${book.title}" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-700">
                                    <div class="absolute top-4 right-4 bg-gold text-slate-900 px-3 py-1 rounded-full text-xs font-bold uppercase">${book.type}</div>
                                </div>
                                <div class="p-6">
                                    <h3 class="font-bold truncate">${book.title}</h3>
                                    <p class="text-slate-400 text-sm mb-4">by ${book.author}</p>
                                    <div class="flex items-center justify-between">
                                        <span class="text-gold font-bold">$${parseFloat(book.price).toFixed(2)}</span>
                                        <a href="book_details.php?id=${book.id}" class="text-sm bg-slate-700 hover:bg-slate-600 px-4 py-2 rounded-lg transition-colors">View</a>
                                    </div>
                                </div>
                            </div>
                        `;
                        resultsGrid.insertAdjacentHTML('beforeend', card);
                    });
                } else {
                    noResults.classList.remove('hidden');
                }
            } catch (error) {
                console.error('Search failed:', error);
                loading.classList.add('hidden');
            }
        }

        // Event listeners for real-time search
        ['input', 'change'].forEach(evt => {
            searchForm.addEventListener(evt, () => {
                clearTimeout(window.searchTimeout);
                window.searchTimeout = setTimeout(performSearch, 300);
            });
        });

        // Initial search
        performSearch();
    </script>
</body>
</html>
