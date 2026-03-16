<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Global Publisher Portal</title>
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
                    <a href="about.php" class="text-gold">About</a>
                    <a href="contact.php" class="hover:text-gold transition-colors">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-24">
        <header class="text-center mb-20">
            <span class="text-gold text-xs font-bold uppercase tracking-widest mb-4 block">Our Heritage</span>
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-8 serif">Crafting Stories <br>Since 1994</h1>
        </header>

        <section class="prose prose-invert prose-lg max-w-none text-slate-400 font-light leading-relaxed space-y-8">
            <p>
                Founded in the heart of the literary world, <span class="text-white font-semibold">Global Publisher</span> began as a small boutique press dedicated to experimental fiction. Over the decades, we have evolved into a premier destination for both physical and digital literature, bridging the gap between traditional craftsmanship and modern accessibility.
            </p>
            <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&q=80&w=1200" alt="Our Library" class="rounded-[2rem] w-full my-12 grayscale border border-slate-800 shadow-2xl">
            <h2 class="text-3xl font-bold text-white serif mt-16">Our Mission</h2>
            <p>
                Our mission is simple yet profound: to discover, nurture, and amplify voices that challenge the status quo. We believe that a well-crafted story has the power to transcend borders, cultures, and time itself.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-16">
                <div class="bg-slate-900/50 p-8 rounded-3xl border border-slate-800">
                    <h3 class="text-xl font-bold text-gold serif mb-4">Integrity</h3>
                    <p class="text-sm">We maintain the highest standards of editorial excellence and creative freedom.</p>
                </div>
                <div class="bg-slate-900/50 p-8 rounded-3xl border border-slate-800">
                    <h3 class="text-xl font-bold text-gold serif mb-4">Innovation</h3>
                    <p class="text-sm">Continuously pushing the boundaries of how stories are consumed and shared.</p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
