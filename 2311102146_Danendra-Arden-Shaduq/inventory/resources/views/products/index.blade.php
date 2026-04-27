@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
    <div>
        <h2 class="font-headline font-extrabold text-4xl tracking-tight text-primary uppercase">Inventory</h2>
        <p class="font-label text-xs uppercase tracking-[0.2em] text-outline mt-1 font-medium">Global Stock Management System</p>
    </div>
    <a href="{{ route('products.create') }}" class="bg-primary text-on-primary font-headline font-bold px-6 py-3 rounded-lg flex items-center gap-2 transition-all hover:brightness-110 active:scale-95 shadow-lg shadow-black/5">
        <span class="material-symbols-outlined text-lg">add</span>
        <span>Add New Product</span>
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-xl border border-outline-variant/20 shadow-sm">
        <p class="font-label text-[10px] uppercase tracking-widest text-outline font-bold mb-2">Total SKUs</p>
        <p class="font-headline font-bold text-3xl">{{ number_format($totalSkus) }}</p>
    </div>
    <div class="bg-white p-6 rounded-xl border border-outline-variant/20 shadow-sm">
        <p class="font-label text-[10px] uppercase tracking-widest text-outline font-bold mb-2">Low Stock Alert</p>
        <p class="font-headline font-bold text-3xl text-error">{{ $lowStock }}</p>
    </div>
    <div class="bg-white p-6 rounded-xl border border-outline-variant/20 shadow-sm">
        <p class="font-label text-[10px] uppercase tracking-widest text-outline font-bold mb-2">Inventory Value</p>
        <p class="font-headline font-bold text-3xl">Rp {{ number_format($inventoryValue, 0, ',', '.') }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-outline-variant/20 overflow-hidden">
    <div class="px-8 py-6 flex items-center justify-between border-b border-outline-variant/10">
        <h3 class="font-headline font-bold text-lg text-primary">Stock Ledger</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant/20">
                    <th class="px-8 py-4 text-left font-label text-[11px] font-bold uppercase tracking-widest text-on-surface-variant">Product Code</th>
                    <th class="px-6 py-4 text-left font-label text-[11px] font-bold uppercase tracking-widest text-on-surface-variant">Product Name</th>
                    <th class="px-6 py-4 text-left font-label text-[11px] font-bold uppercase tracking-widest text-on-surface-variant">Category</th>
                    <th class="px-6 py-4 text-left font-label text-[11px] font-bold uppercase tracking-widest text-on-surface-variant">Stock</th>
                    <th class="px-6 py-4 text-left font-label text-[11px] font-bold uppercase tracking-widest text-on-surface-variant">Price</th>
                    <th class="px-8 py-4 text-right font-label text-[11px] font-bold uppercase tracking-widest text-on-surface-variant">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/10">
                @forelse($products as $item)
                <tr class="group hover:bg-surface-container-low transition-colors">
                    <td class="px-8 py-5">
                        <span class="bg-surface-container-highest px-2 py-1 rounded text-[11px] font-mono font-bold text-primary border border-outline-variant/30">{{ $item->kode_barang }}</span>
                    </td>
                    <td class="px-6 py-5 font-body font-semibold text-sm text-on-surface">{{ $item->nama_produk }}</td>
                    <td class="px-6 py-5 font-label text-xs text-on-surface-variant">{{ $item->kategori }}</td>
                    <td class="px-6 py-5 font-body font-medium text-sm {{ $item->stok < 10 ? 'text-error font-bold' : '' }}">{{ $item->stok }} Units</td>
                    <td class="px-6 py-5 font-body font-bold text-sm">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td class="px-8 py-5 text-right">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('products.edit', $item->id) }}" class="p-1.5 rounded-lg text-primary-container hover:bg-primary-container/10 transition-colors">
                                <span class="material-symbols-outlined text-lg">edit</span>
                            </a>
                            <button onclick="openDeleteModal('{{ $item->id }}', '{{ $item->nama_produk }}')" class="p-1.5 rounded-lg text-error hover:bg-error/10 transition-colors">
                                <span class="material-symbols-outlined text-lg">delete</span>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-8 py-10 text-center text-outline">Belum ada data produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-8 py-4 border-t border-outline-variant/10">
        {{ $products->links() }}
    </div>
</div>

<div id="deleteModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4 bg-primary-container/40 backdrop-blur-sm">
    <div class="bg-white w-full max-w-md rounded-xl shadow-2xl overflow-hidden border border-outline-variant/20 relative">
        <div class="p-8">
            <div class="flex flex-col items-center text-center">
                <div class="w-16 h-16 bg-error-container rounded-full flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-error text-3xl" style="font-variation-settings: 'FILL' 1;">warning</span>
                </div>
                <h3 class="font-headline text-2xl font-bold text-on-surface tracking-tight mb-3">Konfirmasi Hapus</h3>
                <p class="font-body text-on-surface-variant leading-relaxed">
                    Apakah Anda yakin ingin menghapus produk <span id="deleteProductName" class="font-semibold text-on-surface"></span>? Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 mt-10">
                <button onclick="closeDeleteModal()" class="flex-1 order-2 sm:order-1 px-6 py-3 rounded-lg font-label font-semibold text-outline hover:bg-surface-container-low border border-outline-variant/30 transition-all">Batal</button>
                <form id="deleteForm" method="POST" class="flex-1 order-1 sm:order-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-6 py-3 rounded-lg font-label font-semibold bg-error text-on-error hover:brightness-110 shadow-lg shadow-error/10 transition-all">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openDeleteModal(id, name) {
        document.getElementById('deleteModal').classList.remove('hidden');
        document.getElementById('deleteProductName').innerText = "'" + name + "'";
        document.getElementById('deleteForm').action = '/products/' + id;
    }
    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }
</script>
@endpush