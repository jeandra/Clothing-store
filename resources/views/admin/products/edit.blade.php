<x-store-layout :title="'Edit '.$product->name">
    <a href="{{ route('admin.products.index') }}" class="text-sm text-[#A8A29E] transition-colors hover:text-[#FDBA74]">&larr; Semua produk</a>
    <h1 class="editorial-title mb-6 mt-2 text-3xl">Edit produk</h1>

    @if ($errors->any())
        <div class="mb-4 rounded-2xl border border-[#DC2626]/40 bg-[#DC2626]/10 px-4 py-3" role="alert">
            <ul class="list-disc pl-5 text-sm text-[#FCA5A5]">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.products.update', $product) }}" class="space-y-4 rounded-[22px] border border-white/10 bg-[#121214] p-5 sm:p-6">
        @csrf
        @method('PATCH')
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="name" class="mb-1 block text-xs uppercase tracking-[0.18em] text-[#A8A29E]">Nama produk</label>
                <input id="name" name="name" value="{{ old('name', $product->name) }}" required class="field-dark">
            </div>
            <div>
                <label for="category" class="mb-1 block text-xs uppercase tracking-[0.18em] text-[#A8A29E]">Kategori</label>
                <input id="category" name="category" value="{{ old('category', $product->category) }}" class="field-dark">
            </div>
        </div>
        <div>
            <label for="description" class="mb-1 block text-xs uppercase tracking-[0.18em] text-[#A8A29E]">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="field-dark">{{ old('description', $product->description) }}</textarea>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="price" class="mb-1 block text-xs uppercase tracking-[0.18em] text-[#A8A29E]">Harga dasar (Rp)</label>
                <input id="price" name="price" type="number" min="0" value="{{ old('price', $product->price) }}" required class="field-dark">
            </div>
            <label class="flex items-center gap-2 self-end pb-2 text-sm text-[#D6D3D1]">
                <input type="checkbox" name="is_active" value="1" @checked($product->is_active) class="h-4 w-4 rounded border-white/25 bg-white/5 text-[#EA580C] focus:ring-[#EA580C]">
                Tampilkan di katalog
            </label>
        </div>
        <button type="submit" class="pill border-transparent bg-[#EA580C] px-5 py-2.5 font-medium text-white hover:bg-[#C2410C]">Simpan perubahan</button>
    </form>

    <section class="mt-6 rounded-[22px] border border-white/10 bg-[#121214] p-5 sm:p-6">
        <h2 class="font-heading text-xl italic text-[#FDBA74]">Varian dan stok</h2>
        <div class="mt-4 space-y-3">
            @foreach ($product->variants as $variant)
                <form method="POST" action="{{ route('admin.variants.update', $variant) }}" class="grid gap-2 border-b border-white/10 pb-3 sm:grid-cols-[1fr_1fr_100px_120px_auto_auto] sm:items-end">
                    @csrf
                    @method('PATCH')
                    <p class="text-sm font-medium">{{ $variant->size }} / {{ $variant->color }}</p>
                    <p class="text-sm text-[#A8A29E]">{{ $variant->is_active ? 'Aktif' : 'Nonaktif' }}</p>
                    <div>
                        <label for="stock-{{ $variant->id }}" class="mb-1 block text-[11px] uppercase tracking-[0.16em] text-[#A8A29E]">Stok</label>
                        <input id="stock-{{ $variant->id }}" name="stock" type="number" min="0" value="{{ $variant->stock }}" class="field-dark">
                    </div>
                    <div>
                        <label for="price-{{ $variant->id }}" class="mb-1 block text-[11px] uppercase tracking-[0.16em] text-[#A8A29E]">Harga</label>
                        <input id="price-{{ $variant->id }}" name="price" type="number" min="0" value="{{ $variant->price }}" class="field-dark">
                    </div>
                    <label class="flex items-center gap-2 pb-2 text-xs text-[#D6D3D1]">
                        <input type="checkbox" name="is_active" value="1" @checked($variant->is_active) class="h-4 w-4 rounded border-white/25 bg-white/5 text-[#EA580C] focus:ring-[#EA580C]"> Aktif
                    </label>
                    <button type="submit" class="pill px-3 py-2 text-sm font-medium hover:bg-white/10">Simpan</button>
                </form>
            @endforeach
        </div>

        <form method="POST" action="{{ route('admin.variants.store', $product) }}" class="mt-4 grid gap-2 sm:grid-cols-[1fr_1fr_100px_120px_auto] sm:items-end">
            @csrf
            <div>
                <label for="new-size" class="mb-1 block text-[11px] uppercase tracking-[0.16em] text-[#A8A29E]">Ukuran</label>
                <input id="new-size" name="size" required class="field-dark">
            </div>
            <div>
                <label for="new-color" class="mb-1 block text-[11px] uppercase tracking-[0.16em] text-[#A8A29E]">Warna</label>
                <input id="new-color" name="color" required class="field-dark">
            </div>
            <div>
                <label for="new-stock" class="mb-1 block text-[11px] uppercase tracking-[0.16em] text-[#A8A29E]">Stok</label>
                <input id="new-stock" name="stock" type="number" min="0" required class="field-dark">
            </div>
            <div>
                <label for="new-price" class="mb-1 block text-[11px] uppercase tracking-[0.16em] text-[#A8A29E]">Harga</label>
                <input id="new-price" name="price" type="number" min="0" required class="field-dark">
            </div>
            <button type="submit" class="pill border-transparent bg-[#EA580C] px-4 py-2 text-sm font-medium text-white hover:bg-[#C2410C]">Tambah varian</button>
        </form>
    </section>
</x-store-layout>
