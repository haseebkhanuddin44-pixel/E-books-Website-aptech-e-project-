<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ | Global Publisher Portal</title>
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
                    <a href="search.php" class="hover:text-gold transition-colors">Library</a>
                    <a href="about.php" class="hover:text-gold transition-colors">About</a>
                    <a href="contact.php" class="hover:text-gold transition-colors">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <header class="py-24 text-center relative overflow-hidden">
        <div class="absolute inset-0 bg-gold/5 blur-[120px] rounded-full -top-24 -left-24 w-96 h-96"></div>
        <span class="text-gold text-xs font-bold uppercase tracking-[0.4em] mb-4 block">Knowledge Base</span>
        <h1 class="text-6xl font-bold text-white serif tracking-tighter mb-6">Frequently Asked <span class="text-gold">Questions</span></h1>
        <p class="max-w-2xl mx-auto text-slate-400 font-light leading-relaxed">Everything you need to know about our literary portal, membership tiers, and competition rules.</p>
    </header>

    <main class="max-w-4xl mx-auto px-4 pb-32">
        <div class="space-y-6">
            <!-- FAQ Item 1 -->
            <div class="bg-card rounded-[2rem] border border-slate-800 overflow-hidden transition-all hover:border-gold/20 group">
                <button class="w-full p-8 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                    <span class="text-xl font-bold text-white serif group-hover:text-gold transition-colors">How do I access my purchased eBooks?</span>
                    <svg class="w-6 h-6 text-slate-500 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out px-8">
                    <p class="pb-8 text-slate-400 font-light leading-relaxed">Once your payment is confirmed, all digital acquisitions appear in your <a href="dashboard.php" class="text-gold hover:underline">Member Dashboard</a>. You can use our integrated Secure Reader to read directly in your browser or download the PDF for offline access.</p>
                </div>
            </div>

            <!-- FAQ Item 2 -->
            <div class="bg-card rounded-[2rem] border border-slate-800 overflow-hidden transition-all hover:border-gold/20 group">
                <button class="w-full p-8 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                    <span class="text-xl font-bold text-white serif group-hover:text-gold transition-colors">What are the competition rules?</span>
                    <svg class="w-6 h-6 text-slate-500 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out px-8">
                    <p class="pb-8 text-slate-400 font-light leading-relaxed">Each competition has a strict 3-hour window once started. You must finalize your submission before the timer reaches zero. Use of AI-generated content is strictly prohibited and will result in disqualification.</p>
                </div>
            </div>

            <!-- FAQ Item 3 -->
            <div class="bg-card rounded-[2rem] border border-slate-800 overflow-hidden transition-all hover:border-gold/20 group">
                <button class="w-full p-8 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                    <span class="text-xl font-bold text-white serif group-hover:text-gold transition-colors">How long does shipping take for physical books?</span>
                    <svg class="w-6 h-6 text-slate-500 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out px-8">
                    <p class="pb-8 text-slate-400 font-light leading-relaxed">Standard shipping typically takes 3-5 business days within the country. International orders may take 10-14 business days depending on the destination and customs processing.</p>
                </div>
            </div>

            <!-- FAQ Item 4 -->
            <div class="bg-card rounded-[2rem] border border-slate-800 overflow-hidden transition-all hover:border-gold/20 group">
                <button class="w-full p-8 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                    <span class="text-xl font-bold text-white serif group-hover:text-gold transition-colors">Can I upgrade my membership tier?</span>
                    <svg class="w-6 h-6 text-slate-500 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out px-8">
                    <p class="pb-8 text-slate-400 font-light leading-relaxed">Yes, you can upgrade your membership at any time from your Account Settings. Premium members enjoy early access to new releases, exclusive competition entry, and special discounts on physical copies.</p>
                </div>
            </div>
        </div>

        <div class="mt-20 text-center">
            <p class="text-slate-500 text-sm mb-6">Still have questions?</p>
            <a href="contact.php" class="inline-block bg-gold text-slate-950 px-10 py-4 rounded-2xl font-bold text-xs uppercase tracking-widest hover:scale-105 transition-all shadow-xl shadow-gold/10">Contact Support</a>
        </div>
    </main>

    <footer class="border-t border-slate-900 py-20 text-center">
        <p class="text-slate-600 text-[10px] uppercase tracking-[0.3em] font-medium">&copy; <?php echo date('Y'); ?> GLOBAL PUBLISHER PORTAL. ALL RIGHTS RESERVED.</p>
    </footer>

    <script>
        function toggleFaq(btn) {
            const content = btn.nextElementSibling;
            const icon = btn.querySelector('svg');
            
            if (content.style.maxHeight) {
                content.style.maxHeight = null;
                icon.style.transform = 'rotate(0deg)';
            } else {
                content.style.maxHeight = content.scrollHeight + "px";
                icon.style.transform = 'rotate(180deg)';
            }
        }
    </script>
</body>
</html>
