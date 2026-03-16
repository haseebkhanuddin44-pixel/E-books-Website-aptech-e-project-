<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Global Publisher Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .serif { font-family: 'Playfair Display', serif; }
        .bg-elegant { background-color: #020617; }
        .text-gold { color: #facc15; }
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
                    <a href="contact.php" class="text-gold">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-24 grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
        <div>
            <span class="text-gold text-xs font-bold uppercase tracking-widest mb-4 block">Get in Touch</span>
            <h1 class="text-5xl md:text-6xl font-bold text-white mb-8 serif">We'd Love to <br>Hear From You</h1>
            <p class="text-slate-400 text-lg mb-12 font-light leading-relaxed">
                Whether you're an aspiring author, a dedicated reader, or interested in a partnership, our team is here to assist you.
            </p>
            
            <div class="space-y-8">
                <div class="flex items-center gap-6">
                    <div class="w-12 h-12 bg-slate-900 rounded-2xl flex items-center justify-center border border-slate-800">
                        <svg class="w-6 h-6 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500 uppercase tracking-widest mb-1">Email Us</div>
                        <div class="text-white font-bold">contact@globalpublisher.com</div>
                    </div>
                </div>
                <div class="flex items-center gap-6">
                    <div class="w-12 h-12 bg-slate-900 rounded-2xl flex items-center justify-center border border-slate-800">
                        <svg class="w-6 h-6 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500 uppercase tracking-widest mb-1">Our Studio</div>
                        <div class="text-white font-bold">123 Literary Ave, Oxford, UK</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-slate-900/50 p-10 rounded-[3rem] border border-slate-800 shadow-2xl backdrop-blur-sm">
            <form action="#" method="POST" class="space-y-6">
                <div class="grid grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-xs font-bold uppercase tracking-widest text-slate-500">First Name</label>
                        <input type="text" class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-6 py-4 outline-none focus:ring-2 focus:ring-gold transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold uppercase tracking-widest text-slate-500">Last Name</label>
                        <input type="text" class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-6 py-4 outline-none focus:ring-2 focus:ring-gold transition-all">
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-widest text-slate-500">Email Address</label>
                    <input type="email" class="w-full bg-slate-950 border border-slate-800 rounded-2xl px-6 py-4 outline-none focus:ring-2 focus:ring-gold transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-widest text-slate-500">Message</label>
                    <textarea class="w-full h-40 bg-slate-950 border border-slate-800 rounded-2xl px-6 py-4 outline-none focus:ring-2 focus:ring-gold transition-all resize-none"></textarea>
                </div>
                <button type="submit" class="w-full bg-gold text-slate-950 py-5 rounded-2xl font-bold uppercase tracking-widest text-sm hover:scale-[1.02] transition-all shadow-xl shadow-gold/10">Send Message</button>
            </form>
        </div>
    </main>
</body>
</html>
