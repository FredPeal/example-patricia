@extends('layout')
@section('content')
    <main class="p-8 flex-1">
        <!-- Header Section with Asymmetry -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 space-y-4 md:space-y-0">
            <div>
                <h2 class="font-headline font-bold text-4xl text-on-surface tracking-tight mb-2">Productos
                </h2>
                <p class="text-on-surface-variant max-w-lg">Manejador de Productos</p>
            </div>
            <!-- Filters Bar -->
            <div class="flex items-center space-x-3">
                <div class="relative">
                    <select
                        class="appearance-none bg-surface-container-highest text-on-surface text-sm font-medium rounded-lg px-4 py-2 pr-10 border-none focus:ring-1 focus:ring-primary">
                        <option>All Categories</option>
                        <option>Typography</option>
                        <option>Layout Frameworks</option>
                        <option>Color Systems</option>
                    </select>
                    <span
                        class="material-symbols-outlined absolute right-3 top-2.5 text-on-surface-variant pointer-events-none"
                        data-icon="expand_more">expand_more</span>
                </div>
                <div class="relative">
                    <select
                        class="appearance-none bg-surface-container-highest text-on-surface text-sm font-medium rounded-lg px-4 py-2 pr-10 border-none focus:ring-1 focus:ring-primary">
                        <option>Stock Status</option>
                        <option>In Stock</option>
                        <option>Low Stock</option>
                        <option>Out of Stock</option>
                    </select>
                    <span
                        class="material-symbols-outlined absolute right-3 top-2.5 text-on-surface-variant pointer-events-none"
                        data-icon="filter_list">filter_list</span>
                </div>
            </div>
        </div>
        <!-- Main Inventory Table Card -->
        <div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-[0px_4px_20px_rgba(25,28,29,0.04)]">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-outline-variant/10">
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-on-surface-variant">
                                Producto</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-on-surface-variant">
                                Descripcion</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-on-surface-variant">
                                Precio</th>
                            <th
                                class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-on-surface-variant text-right">
                                Stock</th>
                            <th
                                class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-on-surface-variant text-right">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/10">
                        @foreach ($productos as $producto)
                            <tr class="group hover:bg-surface-container-high transition-colors">
                                <td class="px-6 py-3">
                                    <div class="flex items-center space-x-3">
                                        <div>
                                            <div class="font-semibold text-on-surface">{{ $producto->nombre }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-3 font-mono text-xs text-on-surface-variant">
                                    {{ Str::limit($producto->descripcion, 10) }}
                                </td>
                                <td class="px-6 py-3 tabular-nums font-medium text-on-surface">
                                    {{-- {{ Number::currency($producto->precio, 'USD') }} --}}
                                    $ {{ $producto->precio }}
                                </td>
                                <td class="px-6 py-3 text-right">
                                    {{ $producto->stock }}
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <div class="flex justify-end space-x-1">
                                        <button
                                            class="p-2 text-on-surface-variant hover:text-primary hover:bg-primary-fixed/30 rounded-lg transition-all">
                                            <span class="material-symbols-outlined text-lg"
                                                data-icon="visibility">visibility</span>
                                        </button>
                                        <a href="/productos/{{ $producto->id }}/edit"
                                            class="p-2 text-on-surface-variant hover:text-primary hover:bg-primary-fixed/30 rounded-lg transition-all">
                                            <span class="material-symbols-outlined text-lg" data-icon="edit">edit</span>
                                        </a>
                                        <button
                                            class="p-2 text-on-surface-variant hover:text-error hover:bg-error-container/30 rounded-lg transition-all">
                                            <span class="material-symbols-outlined text-lg" data-icon="delete">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- Pagination / Table Footer -->
            <div class="p-4 bg-surface-container-low flex items-center justify-between">
                <span class="text-xs font-medium text-on-surface-variant">Showing 1-10 of 1,248 products</span>
                <div class="flex items-center space-x-2">
                    <button class="p-1 rounded hover:bg-surface-container-highest disabled:opacity-30" disabled="">
                        <span class="material-symbols-outlined" data-icon="chevron_left">chevron_left</span>
                    </button>
                    <div class="flex space-x-1">
                        <button class="px-2.5 py-1 text-xs font-bold bg-primary text-white rounded">1</button>
                        <button
                            class="px-2.5 py-1 text-xs font-medium text-on-surface-variant hover:bg-surface-container-highest rounded">2</button>
                        <button
                            class="px-2.5 py-1 text-xs font-medium text-on-surface-variant hover:bg-surface-container-highest rounded">3</button>
                        <span class="text-on-surface-variant px-1">...</span>
                        <button
                            class="px-2.5 py-1 text-xs font-medium text-on-surface-variant hover:bg-surface-container-highest rounded">125</button>
                    </div>
                    <button class="p-1 rounded hover:bg-surface-container-highest">
                        <span class="material-symbols-outlined" data-icon="chevron_right">chevron_right</span>
                    </button>
                </div>
            </div>
        </div>
        <!-- Contextual Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
            <div class="bg-surface-container-low p-6 rounded-xl">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-on-surface-variant uppercase tracking-widest">Global
                        Value</span>
                    <span class="material-symbols-outlined text-primary text-sm" data-icon="trending_up">trending_up</span>
                </div>
                <div class="text-3xl font-headline font-extrabold text-indigo-900">$1.2M</div>
                <div class="text-xs text-on-surface-variant mt-2">+4.2% from last quarter</div>
            </div>
            <div class="bg-surface-container-low p-6 rounded-xl">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-on-surface-variant uppercase tracking-widest">Procurement</span>
                    <span class="material-symbols-outlined text-tertiary text-sm"
                        data-icon="shopping_cart">shopping_cart</span>
                </div>
                <div class="text-3xl font-headline font-extrabold text-indigo-900">42 Items</div>
                <div class="text-xs text-on-surface-variant mt-2">Awaiting low-stock replenishment</div>
            </div>
            <div class="bg-surface-container-low p-6 rounded-xl border-l-4 border-primary">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-on-surface-variant uppercase tracking-widest">Last
                        Update</span>
                    <span class="material-symbols-outlined text-on-surface-variant text-sm"
                        data-icon="history">history</span>
                </div>
                <div class="text-lg font-bold text-indigo-900">Today, 2:45 PM</div>
                <div class="text-xs text-on-surface-variant mt-2">Automated sync with Global CDN</div>
            </div>
        </div>
    </main>
@endsection
