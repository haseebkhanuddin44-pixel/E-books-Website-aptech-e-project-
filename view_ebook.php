<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$book_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
$user_id = $_SESSION['user_id'];

// Verify ownership (Paid order)
$stmt = $pdo->prepare("SELECT b.* FROM books b 
                     JOIN orders o ON b.id = o.book_id 
                     WHERE b.id = ? AND o.user_id = ? AND o.status = 'Paid' AND b.type = 'PDF'");
$stmt->execute([$book_id, $user_id]);
$book = $stmt->fetch();

if (!$book) {
    die("You do not have access to this eBook or it is not in PDF format.");
}

$pdf_path = $book['file_path'];
// Note: In a production environment, you'd want to serve this through a script 
// that checks permissions rather than direct linking if possible.
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reading: <?php echo h($book['title']); ?> | Global Publisher</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .serif { font-family: 'Playfair Display', serif; }
        .bg-elegant { background-color: #020617; }
        .text-gold { color: #facc15; }
    </style>
</head>
<body class="bg-elegant text-slate-200 min-h-screen flex flex-col">

    <nav class="border-b border-slate-800 bg-elegant/90 backdrop-blur-xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-4">
                    <a href="dashboard.php" class="text-slate-400 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    </a>
                    <span class="text-white font-bold serif truncate max-w-xs md:max-w-md"><?php echo h($book['title']); ?></span>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-[10px] text-slate-500 uppercase tracking-widest font-bold hidden md:block">Secure Reader Active</span>
                    <a href="<?php echo h($pdf_path); ?>" download class="bg-gold text-slate-950 px-4 py-2 rounded-lg text-[10px] font-bold uppercase tracking-widest hover:scale-105 transition-all">Download PDF</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1 flex flex-col items-center bg-slate-900/50 p-4 md:p-8">
        <div class="w-full max-w-5xl bg-white rounded-2xl shadow-2xl overflow-hidden h-[85vh]">
            <iframe src="<?php echo h($pdf_path); ?>#toolbar=0" class="w-full h-full border-none" title="PDF Reader"></iframe>
        </div>
        <p class="mt-6 text-slate-500 text-[10px] uppercase tracking-[0.2em] font-medium text-center">
            &copy; Global Publisher Portal - Unauthorized distribution is prohibited.
        </p>
    </main>

</body>
</html>
