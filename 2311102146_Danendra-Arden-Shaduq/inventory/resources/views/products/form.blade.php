@extends('layouts.app')

@section('content')
<div class="flex justify-between items-end mb-10">
    <div>
        <h2 class="text-4xl font-headline font-extrabold tracking-tight text-on-surface mb-2">
            {{ isset($product) ? 'Edit Product' : 'Add New Product' }}
        </h2>
        <nav class="flex items-center gap-2 text-sm font-label text-outline">
            <a href="{{ route('products.index') }}" class="hover:underline">Inventory</a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <span class="text-primary-container font-medium">{{ isset($product) ? 'Edit' : 'Add' }} Product</span>
        </nav>
    </div>
</div>

<div class="bg-white rounded-2xl p-10 shadow-sm border border-outline-variant/20 max-w-4xl">
    <form action="{{ isset($product) ? route('products.update', $product->id) : route('products.store') }}" method="POST" class="space-y-10 font-poppins">
        @csrf
        @if(isset($product))
            @method('PUT')
        @endif

        <div>
            <div class="flex items-center gap-3 mb-6">
                <span class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-white text-sm" style="font-variation-settings: 'FILL' 1;">inventory</span>
                </span>
                <h3 class="font-semibold text-lg text-on-surface">Product Identity</h3>
            </div>
            <div class="grid grid-cols-2 gap-8">
                <div class="col-span-2">
                    <label class="block text-xs font-bold text-outline uppercase tracking-widest mb-2 ml-1">Product Name</label>
                    <input name="nama_produk" value="{{ old('nama_produk', $product->nama_produk ?? '') }}" class="w-full bg-surface-container-low border-b-2 border-t-0 border-l-0 border-r-0 border-outline-variant/30 focus:border-primary-container focus:ring-0 transition-all text-on-surface px-4 py-3 text-lg" placeholder="e.g. Premium Saffron Thread 5g" type="text" required/>
                </div>
                <div class="col-span-1">
                    <label class="block text-xs font-bold text-outline uppercase tracking-widest mb-2 ml-1">Product Code</label>
                    <input name="kode_barang" value="{{ old('kode_barang', $product->kode_barang ?? $generatedSku) }}" class="w-full bg-surface-container-highest/50 border-b-2 border-t-0 border-l-0 border-r-0 border-outline-variant/20 text-outline font-mono px-4 py-3 {{ isset($product) ? 'cursor-not-allowed' : '' }}" {{ isset($product) ? 'readonly' : '' }} type="text" required/>
                </div>
                <div class="col-span-1">
                    <label class="block text-xs font-bold text-outline uppercase tracking-widest mb-2 ml-1">Category</label>
                    <input name="kategori" value="{{ old('kategori', $product->kategori ?? '') }}" class="w-full bg-surface-container-low border-b-2 border-t-0 border-l-0 border-r-0 border-outline-variant/30 focus:border-primary-container focus:ring-0 transition-all text-on-surface px-4 py-3" placeholder="e.g. Premium Spices" type="text" required/>
                </div>
            </div>
        </div>

        <div class="pt-8 border-t border-outline-variant/10">
            <div class="flex items-center gap-3 mb-6">
                <span class="w-8 h-8 rounded-full bg-primary-container/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary-container text-sm" style="font-variation-settings: 'FILL' 1;">payments</span>
                </span>
                <h3 class="font-semibold text-lg text-on-surface">Ledger Metrics</h3>
            </div>
            <div class="grid grid-cols-2 gap-8">
                <div class="col-span-1">
                    <label class="block text-xs font-bold text-outline uppercase tracking-widest mb-2 ml-1">Current Stock</label>
                    <div class="relative">
                        <input name="stok" value="{{ old('stok', $product->stok ?? '') }}" class="w-full bg-surface-container-low border-b-2 border-t-0 border-l-0 border-r-0 border-outline-variant/30 focus:border-primary-container focus:ring-0 transition-all text-on-surface px-4 py-3" placeholder="0" type="number" min="0" required/>
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-outline text-xs font-bold uppercase">Units</span>
                    </div>
                </div>
                <div class="col-span-1">
                    <label class="block text-xs font-bold text-outline uppercase tracking-widest mb-2 ml-1">Base Price</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-primary-container font-bold">Rp</span>
                        <input name="harga" value="{{ old('harga', isset($product) ? intval($product->harga) : '') }}" class="w-full bg-surface-container-low border-b-2 border-t-0 border-l-0 border-r-0 border-outline-variant/30 focus:border-primary-container focus:ring-0 transition-all text-on-surface pl-12 pr-4 py-3" placeholder="0" type="number" min="0" required/>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-4 pt-10">
            <a href="{{ route('products.index') }}" class="px-8 py-3 text-sm font-bold text-outline hover:text-on-surface transition-colors">Cancel</a>
            <button type="submit" class="bg-primary hover:brightness-110 text-white px-10 py-3 rounded-lg shadow-lg shadow-primary/20 transition-all flex items-center gap-2 font-bold text-sm">
                <span>Save Product</span>
                <span class="material-symbols-outlined text-sm">save</span>
            </button>
        </div>
    </form>
</div>
@endsection