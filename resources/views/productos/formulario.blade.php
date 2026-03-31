@extends('layout')
@section('content')
    <main class="flex-1 p-8 lg:p-12 max-w-6xl mx-auto w-full">

        <!-- Form Layout: Asymmetric Bento Style -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left Column: Primary Details -->
            <form action="{{ isset($producto) ? '/productos/' . $producto->id . '/edit' : '/productos/crear' }}"
                method="POST" class="lg:col-span-12 space-y-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-4">
                    <div>
                        <h2 class="font-headline text-4xl font-extrabold text-on-surface tracking-tighter">Producto </h2>
                    </div>
                    <div class="flex gap-3">
                        <button
                            class="px-6 py-2.5 rounded-md text-on-surface font-semibold text-sm bg-surface-container-highest hover:bg-surface-container-high transition-colors">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="primary-gradient px-8 py-2.5 rounded-md text-white font-bold bg-blue-600 text-sm editorial-shadow active:scale-95 transition-all">
                            {{ isset($producto) ? 'Editar Producto' : 'Agregar Producto' }}

                        </button>
                    </div>
                </div>
                @csrf
                <div>
                    <section class="bg-surface-container-lowest rounded-xl p-8 editorial-shadow">
                        <h3 class="font-headline text-lg font-bold text-on-surface mb-6 border-l-4 border-primary pl-4">
                            General
                            Information</h3>
                        <div class="space-y-6">
                            <div class="group">
                                <label
                                    class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-2">Nombre</label>
                                <input name="nombre"
                                    class="w-full bg-surface-container-low border-0 border-b-2 border-outline-variant focus:border-primary focus:ring-0 transition-all px-4 py-3 text-on-surface placeholder:text-outline/50"
                                    placeholder="e.g., Minimalist Oak Desk" type="text"
                                    value="{{ isset($producto) ? $producto->nombre : '' }}" />
                                <p class="mt-2 text-[0.7rem] text-outline italic">Use a descriptive name for internal
                                    sorting.
                                </p>
                            </div>
                            <div class="group">
                                <label
                                    class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-2">Descripción</label>
                                <textarea name="descripcion"
                                    class="w-full bg-surface-container-low border-0 border-b-2 border-outline-variant focus:border-primary focus:ring-0 transition-all px-4 py-3 text-on-surface placeholder:text-outline/50 resize-none"
                                    placeholder="Describe the product features, materials, and editorial notes..." rows="6">
                                    {{ isset($producto) ? $producto->descripcion : '' }}
                                </textarea>
                            </div>
                        </div>
                    </section>
                    <section class="bg-surface-container-lowest rounded-xl p-8 editorial-shadow">
                        <h3 class="font-headline text-lg font-bold text-on-surface mb-6 border-l-4 border-primary pl-4">
                            Disponibilidad y Precio</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="group"><label
                                    class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-2">Precio
                                    (USD)</label>
                                <div class="relative"><span
                                        class="absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant font-bold">$</span>
                                    <input name="precio" value="{{ isset($producto) ? $producto->precio : '' }}"
                                        class="w-full bg-surface-container-low border-0 border-b-2 border-outline-variant focus:border-primary focus:ring-0 transition-all pl-8 pr-4 py-3 text-on-surface font-mono"
                                        placeholder="0.00" type="text" />
                                </div>
                            </div>
                            <div class="group">
                                <label
                                    class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-2">Stock</label>
                                <div class="relative">
                                    <input name="stock" value="{{ isset($producto) ? $producto->stock : '' }}"
                                        class="w-full bg-surface-container-low border-0 border-b-2 border-outline-variant focus:border-primary focus:ring-0 transition-all px-4 py-3 text-on-surface"
                                        placeholder="0" type="number" />
                                    <div class="absolute right-4 top-1/2 -translate-y-1/2 flex gap-2">
                                        <span
                                            class="material-symbols-outlined text-outline cursor-pointer hover:text-primary">unfold_more</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </form>
            <!-- Right Column: Metadata & Assets -->
        </div>
        <!-- Mobile Footer Spacer -->
        <div class="h-24 md:hidden"></div>
    </main>
@endsection
