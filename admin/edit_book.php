<?php
require_once '../config.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$book_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
$book = null;

if ($book_id) {
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$book_id]);
    $book = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_SPECIAL_CHARS);
    $author = filter_input(INPUT_POST, 'author', FILTER_SANITIZE_SPECIAL_CHARS);
    $category = $_POST['category'];
    $type = $_POST['type'];
    $price = filter_input(INPUT_POST, 'price', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $weight = filter_input(INPUT_POST, 'weight', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) ?: 0;
    $brief_desc = filter_input(INPUT_POST, 'brief_description', FILTER_SANITIZE_SPECIAL_CHARS);
    $detailed_desc = filter_input(INPUT_POST, 'detailed_description', FILTER_SANITIZE_SPECIAL_CHARS);
    $stock_count = filter_input(INPUT_POST, 'stock_count', FILTER_SANITIZE_NUMBER_INT) ?: 0;
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $cover_image = filter_input(INPUT_POST, 'cover_image', FILTER_SANITIZE_URL);
    
    $file_path = $book ? $book['file_path'] : '';
    
    // Handle PDF Upload
    if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/pdfs/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        
        $filename = bin2hex(random_bytes(16)) . '.pdf';
        if (move_uploaded_file($_FILES['pdf_file']['tmp_name'], $upload_dir . $filename)) {
            $file_path = 'uploads/pdfs/' . $filename;
        }
    }

    if ($book) {
        $stmt = $pdo->prepare("UPDATE books SET title=?, author=?, category=?, type=?, price=?, weight=?, brief_description=?, detailed_description=?, file_path=?, stock_count=?, is_featured=?, cover_image=? WHERE id=?");
        $stmt->execute([$title, $author, $category, $type, $price, $weight, $brief_desc, $detailed_desc, $file_path, $stock_count, $is_featured, $cover_image, $book_id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO books (title, author, category, type, price, weight, brief_description, detailed_description, file_path, stock_count, is_featured, cover_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $author, $category, $type, $price, $weight, $brief_desc, $detailed_desc, $file_path, $stock_count, $is_featured, $cover_image]);
    }
    
    header('Location: index.php?msg=success');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <title><?php echo $book ? 'Edit' : 'Add'; ?> Book - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-elegant { background-color: #0f172a; }
        .bg-card { background-color: #1e293b; }
        .text-gold { color: #fbbf24; }
    </style>
</head>
<body class="bg-elegant text-slate-200 min-h-screen">
    <div class="max-w-4xl mx-auto py-12 px-4">
        <div class="bg-card p-8 rounded-3xl border border-slate-700 shadow-2xl">
            <h2 class="text-3xl font-bold mb-8"><?php echo $book ? 'Edit Literary Work' : 'Add New Work'; ?></h2>
            
            <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Book Title</label>
                    <input type="text" name="title" value="<?php echo $book ? h($book['title']) : ''; ?>" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-gold transition-all">
                </div>
                
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Author</label>
                    <input type="text" name="author" value="<?php echo $book ? h($book['author']) : ''; ?>" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-gold transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Category</label>
                    <select name="category" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-gold transition-all">
                        <?php foreach (['Comics', 'GK', 'Literature', 'Academic', 'Fiction'] as $cat): ?>
                            <option value="<?php echo $cat; ?>" <?php echo ($book && $book['category'] == $cat) ? 'selected' : ''; ?>><?php echo $cat; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Format Type</label>
                    <select name="type" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-gold transition-all">
                        <?php foreach (['PDF', 'CD', 'Hard Copy'] as $t): ?>
                            <option value="<?php echo $t; ?>" <?php echo ($book && $book['type'] == $t) ? 'selected' : ''; ?>><?php echo $t; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Price ($)</label>
                    <input type="number" step="0.01" name="price" value="<?php echo $book ? $book['price'] : ''; ?>" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-gold transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Weight (kg) - Physical Only</label>
                    <input type="number" step="0.01" name="weight" value="<?php echo $book ? $book['weight'] : ''; ?>" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-gold transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Stock Count</label>
                    <input type="number" name="stock_count" value="<?php echo $book ? $book['stock_count'] : '0'; ?>" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-gold transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Cover Image URL</label>
                    <input type="url" name="cover_image" value="<?php echo $book ? h($book['cover_image']) : ''; ?>" placeholder="https://unsplash.com/..." class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-gold transition-all">
                </div>

                <div class="flex items-center gap-3 py-4">
                    <input type="checkbox" name="is_featured" id="isFeatured" <?php echo ($book && $book['is_featured']) ? 'checked' : ''; ?> class="w-5 h-5 accent-gold bg-slate-900 border-slate-700 rounded">
                    <label for="isFeatured" class="text-sm font-semibold text-slate-400 uppercase tracking-wider cursor-pointer">Feature on Homepage</label>
                </div>

                <div class="md:col-span-2 space-y-2">
                    <label class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Brief Description (Guests)</label>
                    <textarea name="brief_description" class="w-full h-24 bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-gold transition-all"><?php echo $book ? h($book['brief_description']) : ''; ?></textarea>
                </div>

                <div class="md:col-span-2 space-y-2">
                    <label class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Detailed Description (Logged Users)</label>
                    <textarea name="detailed_description" class="w-full h-48 bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-gold transition-all"><?php echo $book ? h($book['detailed_description']) : ''; ?></textarea>
                </div>

                <div class="md:col-span-2 space-y-2">
                    <label class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Upload PDF (For Digital Format)</label>
                    <input type="file" name="pdf_file" accept=".pdf" class="w-full text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-slate-700 file:text-slate-300 hover:file:bg-slate-600 cursor-pointer">
                </div>

                <div class="md:col-span-2 flex justify-end gap-4 mt-8">
                    <a href="index.php" class="px-8 py-3 rounded-xl font-bold border border-slate-600 hover:bg-slate-800 transition-all">Cancel</a>
                    <button type="submit" class="bg-gold text-slate-900 px-10 py-3 rounded-xl font-bold shadow-lg shadow-gold/20 hover:scale-105 transition-transform">Save Work</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
