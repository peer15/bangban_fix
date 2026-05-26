<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BANGBAN - Premium Design System</title>
    @include('partials.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>
<body class="bangban-app min-h-screen relative overflow-x-hidden text-slate-800 dark:text-slate-100">
    @include('partials.mesh-background')

    <div class="fixed top-6 right-6 z-50">
        <x-theme-toggle class="!w-12 !h-12 rounded-2xl" />
    </div>

    <!-- Hero Section -->
    <div class="relative">
        <div class="relative max-w-7xl mx-auto px-6 py-20">
            <div class="text-center mb-16 animate-fade-in">
                <h1 class="text-6xl font-bold mb-4">
                    <span class="text-gradient">BANGBAN</span>
                </h1>
                <p class="text-xl font-bold text-black dark:text-white">Premium Design System 2025</p>
                <p class="text-sm text-black dark:text-white mt-2 opacity-70">Transparan • Bening • Jelas</p>
            </div>

            <!-- Design System Showcase -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-12">
                
                <!-- Card Variants -->
                <x-card variant="default" class="animate-slide-up">
                    <div class="flex items-center gap-3 mb-4">
                        <i class="ti ti-layout-cards text-3xl icon-primary"></i>
                        <h3 class="text-lg font-bold text-black dark:text-white">Card Default</h3>
                    </div>
                    <p class="text-black dark:text-white text-sm mb-4 leading-relaxed opacity-80">
                        Card transparan bening dengan outline. Text hitam di light mode, putih di dark mode.
                    </p>
                    <div class="flex gap-2">
                        <x-badge variant="primary">Primary</x-badge>
                        <x-badge variant="success">Success</x-badge>
                        <x-badge variant="warning">Warning</x-badge>
                    </div>
                </x-card>

                <x-card variant="glass" class="animate-slide-up" style="animation-delay: 0.1s">
                    <div class="flex items-center gap-3 mb-4">
                        <i class="ti ti-sparkles text-3xl icon-accent"></i>
                        <h3 class="text-lg font-bold text-black dark:text-white">Glass Card</h3>
                    </div>
                    <p class="text-black dark:text-white text-sm mb-4 leading-relaxed opacity-80">
                        Enhanced glassmorphism dengan backdrop blur. Semua text jelas terbaca.
                    </p>
                    <div class="flex gap-2">
                        <x-badge variant="danger">Danger</x-badge>
                        <x-badge variant="info">Info</x-badge>
                        <x-badge variant="default">Default</x-badge>
                    </div>
                </x-card>

                <x-card variant="elevated" class="animate-slide-up" style="animation-delay: 0.2s">
                    <div class="flex items-center gap-3 mb-4">
                        <i class="ti ti-layers-linked text-3xl icon-success"></i>
                        <h3 class="text-lg font-bold text-black dark:text-white">Elevated Card</h3>
                    </div>
                    <p class="text-black dark:text-white text-sm mb-4 leading-relaxed opacity-80">
                        Floating effect dengan shadow. Background transparan bening sama semua.
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <x-badge variant="primary" size="sm">Small</x-badge>
                        <x-badge variant="success" size="md">Medium</x-badge>
                        <x-badge variant="warning" size="lg">Large</x-badge>
                    </div>
                </x-card>

                <x-card variant="glow" class="animate-slide-up" style="animation-delay: 0.3s">
                    <div class="flex items-center gap-3 mb-4">
                        <i class="ti ti-bolt text-3xl icon-warning"></i>
                        <h3 class="text-lg font-bold text-black dark:text-white">Simple & Clear</h3>
                    </div>
                    <p class="text-black dark:text-white text-sm mb-4 leading-relaxed opacity-80">
                        Design simple dengan readability maksimal. Tidak ada yang menghalangi text.
                    </p>
                    <div class="flex gap-3">
                        <i class="ti ti-sparkles text-3xl icon-primary"></i>
                        <i class="ti ti-star text-3xl icon-accent"></i>
                        <i class="ti ti-bolt text-3xl icon-warning"></i>
                    </div>
                </x-card>

            </div>

            <!-- Buttons -->
            <x-card class="mb-12 animate-slide-up" style="animation-delay: 0.4s">
                <h3 class="text-lg font-bold text-black dark:text-white mb-6 flex items-center gap-2">
                    <i class="ti ti-click icon-primary"></i>
                    Button Variants
                </h3>
                <div class="flex flex-wrap gap-4">
                    <x-button variant="primary">
                        <i class="ti ti-rocket"></i>
                        Primary Button
                    </x-button>
                    <x-button variant="secondary">
                        <i class="ti ti-settings"></i>
                        Secondary Button
                    </x-button>
                    <x-button variant="ghost">
                        <i class="ti ti-eye"></i>
                        Ghost Button
                    </x-button>
                    <x-button variant="success">
                        <i class="ti ti-check"></i>
                        Success
                    </x-button>
                    <x-button variant="danger">
                        <i class="ti ti-trash"></i>
                        Danger
                    </x-button>
                </div>
                
                <h4 class="text-md font-bold text-black dark:text-white mt-8 mb-4">Button Sizes</h4>
                <div class="flex flex-wrap items-center gap-4">
                    <x-button variant="primary" size="sm">Small</x-button>
                    <x-button variant="primary" size="md">Medium</x-button>
                    <x-button variant="primary" size="lg">Large</x-button>
                </div>
            </x-card>

            <!-- Form Elements -->
            <x-card class="mb-12 animate-slide-up" style="animation-delay: 0.5s">
                <h3 class="text-lg font-bold text-black dark:text-white mb-6 flex items-center gap-2">
                    <i class="ti ti-forms icon-accent"></i>
                    Form Elements
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-black dark:text-white mb-2">Email Address</label>
                        <input type="email" class="input-modern" placeholder="your@email.com">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-black dark:text-white mb-2">Password</label>
                        <input type="password" class="input-modern" placeholder="••••••••">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-black dark:text-white mb-2">Message</label>
                        <textarea class="input-modern" rows="4" placeholder="Type your message here..."></textarea>
                    </div>
                </div>
            </x-card>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                <x-card variant="glass" class="text-center animate-slide-up" style="animation-delay: 0.6s">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-cyan-500 to-cyan-600 text-white mb-4 shadow-lg shadow-cyan-500/30">
                        <i class="ti ti-users text-3xl"></i>
                    </div>
                    <h4 class="text-3xl font-bold text-black dark:text-white mb-2">2,543</h4>
                    <p class="text-sm text-black dark:text-white opacity-70 font-semibold">Active Users</p>
                </x-card>

                <x-card variant="glass" class="text-center animate-slide-up" style="animation-delay: 0.7s">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-500 to-purple-600 text-white mb-4 shadow-lg shadow-purple-500/30">
                        <i class="ti ti-chart-line text-3xl"></i>
                    </div>
                    <h4 class="text-3xl font-bold text-black dark:text-white mb-2">+24%</h4>
                    <p class="text-sm text-black dark:text-white opacity-70 font-semibold">Growth Rate</p>
                </x-card>

                <x-card variant="glass" class="text-center animate-slide-up" style="animation-delay: 0.8s">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-pink-500 to-pink-600 text-white mb-4 shadow-lg shadow-pink-500/30">
                        <i class="ti ti-star text-3xl"></i>
                    </div>
                    <h4 class="text-3xl font-bold text-black dark:text-white mb-2">4.9</h4>
                    <p class="text-sm text-black dark:text-white opacity-70 font-semibold">Rating Score</p>
                </x-card>
            </div>

            <!-- Feature Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <x-card variant="elevated" class="group hover:scale-105 transition-transform duration-300 animate-slide-up" style="animation-delay: 0.9s">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-500 to-cyan-600 flex items-center justify-center text-white shadow-lg shadow-cyan-500/30">
                            <i class="ti ti-bolt text-2xl"></i>
                        </div>
                        <h4 class="text-lg font-bold text-black dark:text-white">Fast Performance</h4>
                    </div>
                    <p class="text-sm text-black dark:text-white opacity-80 leading-relaxed">
                        Lightning-fast load times with optimized code and modern architecture.
                    </p>
                </x-card>

                <x-card variant="elevated" class="group hover:scale-105 transition-transform duration-300 animate-slide-up" style="animation-delay: 1s">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center text-white shadow-lg shadow-purple-500/30">
                            <i class="ti ti-shield-check text-2xl"></i>
                        </div>
                        <h4 class="text-lg font-bold text-black dark:text-white">Secure by Default</h4>
                    </div>
                    <p class="text-sm text-black dark:text-white opacity-80 leading-relaxed">
                        Enterprise-grade security with best practices and regular updates.
                    </p>
                </x-card>

                <x-card variant="elevated" class="group hover:scale-105 transition-transform duration-300 animate-slide-up" style="animation-delay: 1.1s">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-pink-500 to-pink-600 flex items-center justify-center text-white shadow-lg shadow-pink-500/30">
                            <i class="ti ti-palette text-2xl"></i>
                        </div>
                        <h4 class="text-lg font-bold text-black dark:text-white">Beautiful Design</h4>
                    </div>
                    <p class="text-sm text-black dark:text-white opacity-80 leading-relaxed">
                        Stunning UI with attention to detail and smooth animations.
                    </p>
                </x-card>
            </div>

        </div>
    </div>

</body>
</html>
