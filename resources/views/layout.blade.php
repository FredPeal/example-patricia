<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Inventory Dashboard | The Editorial Architect</title>
    <!-- Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap"
        rel="stylesheet" />
    <!-- Material Symbols -->
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-tertiary-fixed": "#301400",
                        "error": "#ba1a1a",
                        "primary": "#2b3896",
                        "error-container": "#ffdad6",
                        "on-primary-fixed": "#000c62",
                        "on-tertiary-fixed-variant": "#713700",
                        "on-surface": "#191c1d",
                        "surface": "#f8f9fa",
                        "on-background": "#191c1d",
                        "inverse-surface": "#2e3132",
                        "on-tertiary": "#ffffff",
                        "surface-variant": "#e1e3e4",
                        "on-secondary-fixed-variant": "#3e446b",
                        "on-surface-variant": "#454652",
                        "on-error-container": "#93000a",
                        "on-error": "#ffffff",
                        "surface-container-low": "#f3f4f5",
                        "on-secondary-container": "#51577f",
                        "inverse-on-surface": "#f0f1f2",
                        "on-primary": "#ffffff",
                        "tertiary-fixed-dim": "#ffb784",
                        "surface-bright": "#f8f9fa",
                        "primary-fixed": "#dfe0ff",
                        "on-tertiary-container": "#ffc7a2",
                        "primary-container": "#4551af",
                        "surface-container": "#edeeef",
                        "surface-container-lowest": "#ffffff",
                        "outline": "#757684",
                        "tertiary-container": "#8f4700",
                        "tertiary": "#6c3400",
                        "primary-fixed-dim": "#bcc2ff",
                        "on-primary-fixed-variant": "#303c9a",
                        "secondary-fixed": "#dee0ff",
                        "surface-tint": "#4955b3",
                        "tertiary-fixed": "#ffdcc6",
                        "background": "#f8f9fa",
                        "secondary-container": "#c9cffd",
                        "inverse-primary": "#bcc2ff",
                        "secondary": "#565c84",
                        "on-secondary-fixed": "#12183d",
                        "on-primary-container": "#cbcfff",
                        "outline-variant": "#c5c5d4",
                        "on-secondary": "#ffffff",
                        "surface-container-high": "#e7e8e9",
                        "secondary-fixed-dim": "#bec4f2",
                        "surface-container-highest": "#e1e3e4",
                        "surface-dim": "#d9dadb"
                    },
                    fontFamily: {
                        "headline": ["Manrope"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #c5c5d4;
            border-radius: 10px;
        }
    </style>
</head>

<body class="bg-surface text-on-surface font-body selection:bg-primary-fixed selection:text-on-primary-fixed">
    <!-- SideNavBar (Desktop) -->
    <aside
        class="hidden md:flex flex-col h-screen w-64 fixed left-0 top-0 bg-slate-100 dark:bg-slate-900 p-4 space-y-2 z-50">
        <div class="mb-8 px-2 py-4">
            <h1 class="font-['Manrope'] font-black text-indigo-950 dark:text-white text-2xl tracking-tighter">
                Patricia App
            </h1>
            <p class="text-xs font-['Inter'] text-slate-500 font-medium uppercase tracking-widest mt-1">Product
                Management</p>
        </div>
        <nav class="flex-1 space-y-1">
            <!-- Active State: Inventory -->
            <a class="bg-white dark:bg-slate-800 text-indigo-900 dark:text-indigo-100 rounded-lg shadow-sm font-semibold flex items-center px-4 py-3 space-x-3 transition-transform duration-200 hover:translate-x-1"
                href="#">
                <span class="material-symbols-outlined" data-icon="inventory_2">inventory_2</span>
                <span class="font-['Inter'] text-sm">Inventory</span>
            </a>
            <a class="text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-800 flex items-center px-4 py-3 space-x-3 transition-transform duration-200 hover:translate-x-1"
                href="#">
                <span class="material-symbols-outlined" data-icon="category">category</span>
                <span class="font-['Inter'] text-sm">Categories</span>
            </a>
            <a class="text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-800 flex items-center px-4 py-3 space-x-3 transition-transform duration-200 hover:translate-x-1"
                href="#">
                <span class="material-symbols-outlined" data-icon="analytics">analytics</span>
                <span class="font-['Inter'] text-sm">Reports</span>
            </a>
        </nav>
        <div class="pt-4 mt-4 space-y-1">
            <a class="text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-800 flex items-center px-4 py-3 space-x-3 transition-transform duration-200 hover:translate-x-1"
                href="#">
                <span class="material-symbols-outlined" data-icon="settings">settings</span>
                <span class="font-['Inter'] text-sm">Settings</span>
            </a>
            <a class="text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-800 flex items-center px-4 py-3 space-x-3 transition-transform duration-200 hover:translate-x-1"
                href="#">
                <span class="material-symbols-outlined" data-icon="help_outline">help_outline</span>
                <span class="font-['Inter'] text-sm">Support</span>
            </a>
        </div>
    </aside>
    <!-- Main Content Wrapper -->
    <div class="md:ml-64 min-h-screen flex flex-col">
        <!-- TopNavBar -->
        <header
            class="sticky top-0 z-40 bg-slate-50 dark:bg-slate-950 flex justify-between items-center w-full px-8 py-4 max-w-full mx-auto">
            <div class="flex items-center space-x-8">
                <div class="relative group">
                    <span
                        class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-on-surface-variant">
                        <span class="material-symbols-outlined text-lg" data-icon="search">search</span>
                    </span>
                    <input
                        class="bg-surface-container-highest border-none rounded-lg pl-10 pr-4 py-2 text-sm w-64 focus:ring-2 focus:ring-primary transition-all duration-200"
                        placeholder="Search products..." type="text" />
                </div>
                <nav class="hidden lg:flex items-center space-x-6">
                    <a class="text-indigo-900 dark:text-indigo-100 border-b-2 border-indigo-900 dark:border-indigo-400 pb-1 font-bold font-['Manrope'] tracking-tight"
                        href="#">Inventory</a>
                    <a class="text-slate-500 dark:text-slate-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors duration-200 font-['Manrope'] tracking-tight"
                        href="#">Categories</a>
                    <a class="text-slate-500 dark:text-slate-400 font-medium hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors duration-200 font-['Manrope'] tracking-tight"
                        href="#">Reports</a>
                </nav>
            </div>
            <div class="flex items-center space-x-4">
                <a href="/productos/crear"
                    class="bg-gradient-to-br from-primary to-primary-container text-white px-5 py-2 rounded-lg font-semibold text-sm shadow-md active:opacity-80 active:scale-95 transition-all">
                    Agregar Productos
                </a>
                <div class="h-8 w-8 rounded-full bg-surface-container-high overflow-hidden">
                    <img alt="User profile" class="h-full w-full object-cover"
                        data-alt="professional male avatar with glasses and a friendly smile in a minimalist vector style"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBhSQsxHoCjy-vnng3ZO821j6PRa_XdZ5HzcHhQaxOCG9fpM7umzsvJ77U8S201CtzCMndOKowvK7Nzd4KD6fEIfpNp7BBA43JfE2u6-5zUpZodSh78Lyc0k9TvwLtBfzIXHPcn96caxlBTmLCZtdzxXV7VC5MS3mcJnjuKaxtm_EZDcMI8cno88tgD69iBkXGzbqVIRPmuFD3OQw6kAPAY4C--T2WwM5mUH8TGsaO3r8Gd6RaQPcwvwgy4ESh4JpLBJVE6HHyPsdri" />
                </div>
            </div>
        </header>
        @yield('content')

        <!-- Dashboard Canvas -->

    </div>
    <!-- Mobile Navigation (Bottom) -->
    <nav
        class="md:hidden fixed bottom-0 left-0 right-0 bg-slate-50 dark:bg-slate-950 flex items-center justify-around py-3 px-4 z-50 shadow-[0_-4px_10px_rgba(0,0,0,0.05)]">
        <button class="flex flex-col items-center space-y-1 text-indigo-900 dark:text-indigo-100">
            <span class="material-symbols-outlined" data-icon="inventory_2"
                style="font-variation-settings: 'FILL' 1;">inventory_2</span>
            <span class="text-[10px] font-bold">Inventory</span>
        </button>
        <button class="flex flex-col items-center space-y-1 text-slate-500">
            <span class="material-symbols-outlined" data-icon="category">category</span>
            <span class="text-[10px] font-medium">Categories</span>
        </button>
        <button class="flex flex-col items-center space-y-1 text-slate-500">
            <span class="material-symbols-outlined" data-icon="analytics">analytics</span>
            <span class="text-[10px] font-medium">Reports</span>
        </button>
        <button class="flex flex-col items-center space-y-1 text-slate-500">
            <span class="material-symbols-outlined" data-icon="person">person</span>
            <span class="text-[10px] font-medium">Profile</span>
        </button>
    </nav>
</body>

</html>
