<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Fetch current user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('CSRF token validation failed');
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);

        try {
            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            $stmt->execute([$name, $email, $user_id]);
            $_SESSION['user_name'] = $name;
            $success = "Profile updated successfully.";
            // Refresh user data
            $user['name'] = $name;
            $user['email'] = $email;
        } catch (PDOException $e) {
            $error = "Error updating profile. Email might already be in use.";
        }
    } elseif ($action === 'change_password') {
        $current_pw = $_POST['current_password'];
        $new_pw = $_POST['new_password'];
        $confirm_pw = $_POST['confirm_password'];

        if ($new_pw !== $confirm_pw) {
            $error = "New passwords do not match.";
        } elseif (strlen($new_pw) < 8) {
            $error = "New password must be at least 8 characters.";
        } elseif (password_verify($current_pw, $user['password'])) {
            $hashed_pw = password_hash($new_pw, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashed_pw, $user_id]);
            $success = "Password changed successfully.";
        } else {
            $error = "Current password is incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Profile | Global Publisher Portal</title>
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

    <main class="max-w-4xl mx-auto px-4 py-16">
        <header class="mb-12">
            <h1 class="text-4xl font-bold text-white serif mb-2">Profile Settings</h1>
            <p class="text-slate-500 tracking-widest uppercase text-[10px] font-bold">Manage your account information and security</p>
        </header>

        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500/20 text-red-500 p-6 rounded-2xl mb-8 text-sm">
                <?php echo h($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-500 p-6 rounded-2xl mb-8 text-sm">
                <?php echo h($success); ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Basic Information -->
            <section class="bg-card p-8 rounded-[2rem] border border-slate-800 shadow-2xl">
                <h3 class="text-xl font-bold text-white serif mb-8">Basic Information</h3>
                <form method="POST" class="space-y-6">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <input type="hidden" name="action" value="update_profile">
                    
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-slate-500 ml-1">Full Name</label>
                        <input type="text" name="name" value="<?php echo h($user['name']); ?>" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold transition-all">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-slate-500 ml-1">Email Address</label>
                        <input type="email" name="email" value="<?php echo h($user['email']); ?>" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold transition-all">
                    </div>

                    <button type="submit" class="w-full bg-slate-800 text-white py-4 rounded-xl font-bold uppercase tracking-widest text-[10px] hover:bg-slate-700 transition-all mt-4">
                        Update Details
                    </button>
                </form>
            </section>

            <!-- Security -->
            <section class="bg-card p-8 rounded-[2rem] border border-slate-800 shadow-2xl">
                <h3 class="text-xl font-bold text-white serif mb-8">Security</h3>
                <form method="POST" class="space-y-6">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <input type="hidden" name="action" value="change_password">
                    
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-slate-500 ml-1">Current Password</label>
                        <input type="password" name="current_password" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold transition-all">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-slate-500 ml-1">New Password</label>
                        <input type="password" name="new_password" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold transition-all">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-slate-500 ml-1">Confirm New Password</label>
                        <input type="password" name="confirm_password" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold transition-all">
                    </div>

                    <button type="submit" class="w-full bg-gold text-slate-950 py-4 rounded-xl font-bold uppercase tracking-widest text-[10px] hover:scale-[1.02] transition-all shadow-xl shadow-gold/10 mt-4">
                        Change Password
                    </button>
                </form>
            </section>
        </div>
    </main>

</body>
</html>
