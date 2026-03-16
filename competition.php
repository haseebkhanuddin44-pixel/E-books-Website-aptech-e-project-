<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$comp_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT) ?: 1;
$user_id = $_SESSION['user_id'];

// Check/Initialize submission access
$stmt = $pdo->prepare("SELECT * FROM submissions WHERE comp_id = ? AND user_id = ?");
$stmt->execute([$comp_id, $user_id]);
$submission = $stmt->fetch();

if (!$submission) {
    // Start the 3-hour timer
    $stmt = $pdo->prepare("INSERT INTO submissions (comp_id, user_id, time_accessed, status) VALUES (?, ?, NOW(), 'Draft')");
    $stmt->execute([$comp_id, $user_id]);
    $time_accessed = date('Y-m-d H:i:s');
} else {
    if ($submission['status'] === 'Submitted') {
        die("You have already submitted your entry.");
    }
    if ($submission['status'] === 'Expired') {
        die("Your time for this competition has expired.");
    }
    $time_accessed = $submission['time_accessed'];
}

$start_ts = strtotime($time_accessed);
$end_ts = $start_ts + (3 * 3600);
$current_ts = time();
$remaining = $end_ts - $current_ts;

if ($remaining <= 0) {
    $stmt = $pdo->prepare("UPDATE submissions SET status = 'Expired' WHERE comp_id = ? AND user_id = ?");
    $stmt->execute([$comp_id, $user_id]);
    die("Time has expired.");
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Competition Hub | Global Publisher Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .serif { font-family: 'Playfair Display', serif; }
        .bg-elegant { background-color: #020617; }
        .text-gold { color: #facc15; }
        .bg-card { background-color: #0f172a; }
        .timer-glow { text-shadow: 0 0 20px rgba(250, 204, 21, 0.3); }
        .timer-critical { color: #ef4444; text-shadow: 0 0 20px rgba(239, 68, 68, 0.5); }
    </style>
</head>
<body class="bg-elegant text-slate-200 min-h-screen flex flex-col">

    <nav class="border-b border-slate-800 bg-elegant/90 backdrop-blur-xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <a href="index.php" class="text-2xl font-bold text-white tracking-tight serif">GLOBAL <span class="text-gold">PUBLISHER</span></a>
                <div class="flex items-center gap-8">
                    <div id="timer" class="text-3xl font-mono font-bold text-gold timer-glow bg-slate-900/50 px-6 py-2 rounded-2xl border border-gold/20 tracking-tighter">03:00:00</div>
                    <a href="dashboard.php" class="text-xs uppercase tracking-widest font-bold hover:text-gold transition-colors">Exit Hub</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-5xl mx-auto w-full py-16 px-4">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <!-- Rules Sidebar -->
            <div class="space-y-8">
                <div class="bg-card p-8 rounded-[2.5rem] border border-slate-800 shadow-2xl">
                    <h3 class="text-gold text-[10px] font-bold uppercase tracking-[0.3em] mb-6 border-b border-slate-800 pb-2 inline-block">Challenge Brief</h3>
                    <div class="space-y-6">
                        <div>
                            <div class="text-[10px] text-slate-500 uppercase tracking-widest mb-1">Time Limit</div>
                            <div class="text-white font-bold">180 Minutes (One-shot)</div>
                        </div>
                        <div>
                            <div class="text-[10px] text-slate-500 uppercase tracking-widest mb-1">Status</div>
                            <div id="statusMsg" class="text-emerald-500 font-bold uppercase text-[10px] tracking-widest">System Active</div>
                        </div>
                    </div>
                </div>

                <div class="bg-emerald-950/10 p-8 rounded-[2.5rem] border border-emerald-500/10 shadow-2xl">
                    <h3 class="text-emerald-400 text-[10px] font-bold uppercase tracking-[0.3em] mb-6 border-b border-emerald-500/10 pb-2 inline-block">Reward Pool</h3>
                    <p class="text-sm text-slate-400 font-light leading-relaxed">
                        Top entries will be featured in the Hall of Fame and receive a Premium Membership for one year.
                    </p>
                </div>
            </div>

            <!-- Editor Area -->
            <div class="lg:col-span-2">
                <div class="bg-card rounded-[3rem] p-10 border border-slate-800 shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-10 opacity-5">
                        <svg class="w-32 h-32 text-gold" fill="currentColor" viewBox="0 0 20 20"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h8.828l8.38-8.379-2.83-2.828z"></path></svg>
                    </div>

                    <h2 class="text-3xl font-bold text-white serif mb-2">Literary Entry</h2>
                    <p class="text-slate-500 text-xs uppercase tracking-widest mb-10">Craft your masterpiece below</p>
                    
                    <form id="submissionForm" action="submit_essay.php" method="POST" class="space-y-8">
                        <input type="hidden" name="comp_id" value="<?php echo $comp_id; ?>">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        
                        <div class="relative">
                            <textarea 
                                name="essay_content" 
                                id="essayContent"
                                class="w-full h-[32rem] bg-slate-950/50 border border-slate-800 rounded-[2rem] p-8 text-lg text-slate-300 font-light focus:ring-2 focus:ring-gold/50 focus:border-gold transition-all outline-none leading-relaxed"
                                placeholder="Once upon a time in a world of data..."
                                required
                            ></textarea>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="text-[10px] text-slate-600 font-bold uppercase tracking-tighter">
                                Autosave: <span id="saveTime">Just now</span>
                            </div>
                            <button 
                                type="submit" 
                                id="submitBtn"
                                class="bg-gold text-slate-900 px-12 py-4 rounded-2xl font-bold text-xs uppercase tracking-widest hover:scale-[1.02] transition-all shadow-xl shadow-gold/10"
                            >
                                Submit for Review
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script>
        let remaining = <?php echo $remaining; ?>;
        const timerEl = document.getElementById('timer');
        const submitBtn = document.getElementById('submitBtn');
        const contentArea = document.getElementById('essayContent');
        const statusMsg = document.getElementById('statusMsg');
        const saveTime = document.getElementById('saveTime');

        function updateTimer() {
            if (remaining <= 0) {
                timerEl.innerText = "EXPIRED";
                timerEl.classList.add('timer-critical');
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                contentArea.disabled = true;
                statusMsg.innerText = "SESSION LOCKED";
                statusMsg.classList.remove('text-emerald-500');
                statusMsg.classList.add('text-red-500');
                return;
            }

            const h = Math.floor(remaining / 3600);
            const m = Math.floor((remaining % 3600) / 60);
            const s = remaining % 60;

            timerEl.innerText = 
                `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;

            // Red alert in last 15 minutes (900 seconds)
            if (remaining <= 900) {
                timerEl.classList.remove('text-gold', 'timer-glow');
                timerEl.classList.add('timer-critical');
                statusMsg.innerText = "TIME CRITICAL";
                statusMsg.classList.remove('text-emerald-500');
                statusMsg.classList.add('text-red-500');
            }

            remaining--;
        }

        // Mock autosave visual feedback
        setInterval(() => {
            const now = new Date();
            saveTime.innerText = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        }, 30000);

        setInterval(updateTimer, 1000);
        updateTimer();
    </script>
</body>
</html>
