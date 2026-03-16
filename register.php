<?php
require_once 'config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('CSRF token validation failed');
    }

    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $membership = $_POST['membership_level'] ?? 'Standard';

    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, membership_level) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $password, $membership])) {
            header('Location: login.php?msg=registered');
            exit;
        }
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $error = "This email is already registered with us.";
        } else {
            $error = "An error occurred during registration. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Global Publisher Portal</title>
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
<body class="bg-elegant text-slate-200 min-h-screen flex flex-col justify-center items-center p-4">

    <div class="w-full max-w-md">
        <div class="text-center mb-10">
            <a href="index.php" class="text-3xl font-bold text-white tracking-tight serif inline-block mb-4">GLOBAL <span class="text-gold">PUBLISHER</span></a>
            <p class="text-slate-500 uppercase tracking-widest text-[10px] font-bold">Join Our Elite Literary Circle</p>
        </div>

        <div class="bg-card p-10 rounded-[2.5rem] border border-slate-800 shadow-2xl backdrop-blur-sm">
            <h2 class="text-2xl font-bold text-white mb-8 serif text-center">Create Your Account</h2>
            
            <?php if ($error): ?>
                <div class="bg-red-500/10 border border-red-500/20 text-red-500 p-4 rounded-2xl text-xs mb-6 text-center">
                    <?php echo h($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-5">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                
                <div class="space-y-2">
                    <label class="text-[10px] font-bold uppercase tracking-widest text-slate-500 ml-1">Full Name</label>
                    <input type="text" name="name" required class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-6 py-4 outline-none focus:ring-2 focus:ring-gold transition-all text-sm" placeholder="e.g. John Doe">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-bold uppercase tracking-widest text-slate-500 ml-1">Email Address</label>
                    <input type="email" name="email" required class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-6 py-4 outline-none focus:ring-2 focus:ring-gold transition-all text-sm" placeholder="name@example.com">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-bold uppercase tracking-widest text-slate-500 ml-1">Password</label>
                    <input type="password" name="password" required class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-6 py-4 outline-none focus:ring-2 focus:ring-gold transition-all text-sm" placeholder="Min. 8 characters">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-bold uppercase tracking-widest text-slate-500 ml-1">Membership Tier</label>
                    <select name="membership_level" class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-6 py-4 outline-none focus:ring-2 focus:ring-gold transition-all text-sm appearance-none">
                        <option value="Standard">Standard (Free Access)</option>
                        <option value="Premium">Premium ($9.99/mo)</option>
                    </select>
                </div>

                <div class="flex items-start gap-3 ml-1 py-2">
                    <input type="checkbox" required class="mt-1 accent-gold rounded border-slate-800">
                    <p class="text-[10px] text-slate-500 leading-relaxed">I agree to the <a href="#" class="text-gold hover:underline">Terms of Service</a> and <a href="#" class="text-gold hover:underline">Privacy Policy</a>.</p>
                </div>

                <button type="submit" class="w-full bg-gold text-slate-950 py-5 rounded-2xl font-bold uppercase tracking-widest text-xs hover:scale-[1.02] transition-all shadow-xl shadow-gold/10 mt-4">
                    Complete Registration
                </button>
            </form>

            <div class="mt-10 text-center border-t border-slate-800 pt-8">
                <p class="text-slate-500 text-xs">Already have an account?</p>
                <a href="login.php" class="inline-block mt-2 text-gold font-bold uppercase tracking-widest text-xs border-b border-gold/30 hover:border-gold transition-all pb-1">Sign In Instead</a>
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="index.php" class="text-slate-600 hover:text-slate-400 transition-colors text-[10px] font-bold uppercase tracking-[0.3em]">← Back to Home</a>
        </div>
    </div>

</body>
</html>
