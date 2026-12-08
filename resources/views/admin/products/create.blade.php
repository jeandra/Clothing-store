<x-store-layout title="Tambah Produk · ARIA">
    <a href="{{ route('admin.products.index') }}" class="text-sm text-[#A8A29E] transition-colors hover:text-[#FDBA74]">&larr; Semua produk</a>
    <h1 class="editorial-title mb-6 mt-2 text-3xl">Tambah produk</h1>

    @if ($errors->any())
        <div class="mb-4 rounded-2xl border border-[#DC2626]/40 bg-[#DC2626]/10 px-4 py-3" role="alert">
            <ul class="list-disc pl-5 text-sm text-[#FCA5A5]">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.products.store') }}" class="space-y-4 rounded-[22px] border border-white/10 bg-[#121214] p-5 sm:p-6">
        @csrf
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="name" class="mb-1 block text-xs uppercase tracking-[0.18em] text-[#A8A29E]">Nama produk</label>
                <input id="name" name="name" value="{{ old('name') }}" required class="field-dark">
            </div>
            <div>
                <label for="category" class="mb-1 block text-xs uppercase tracking-[0.18em] text-[#A8A29E]">Kategori</label>
                <input id="category" name="category" value="{{ old('category') }}" class="field-dark">
            </div>
        </div>
        <div>
            <label for="description" class="mb-1 block text-xs uppercase tracking-[0.18em] text-[#A8A29E]">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="field-dark">{{ old('description') }}</textarea>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="price" class="mb-1 block text-xs uppercase tracking-[0.18em] text-[#A8A29E]">Harga dasar (Rp)</label>
                <input id="price" name="price" type="number" min="0" value="{{ old('price') }}" required class="field-dark">
            </div>
            <label class="flex items-center gap-2 self-end pb-2 text-sm text-[#D6D3D1]">
                <input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 rounded border-white/25 bg-white/5 text-[#EA580C] focus:ring-[#EA580C]">
                Tampilkan di katalog
            </label>
        </div>

        <fieldset class="border-t border-white/10 pt-4">
            <legend class="text-sm font-medium">Varian</legend>
            <div class="mt-3 space-y-3">
                @for ($i = 0; $i < 3; $i++)
                    <div class="grid gap-2 sm:grid-cols-4">
                        <div>
                            <label for="size-{{ $i }}" class="mb-1 block text-[11px] uppercase tracking-[0.16em] text-[#A8A29E]">Ukuran {{ $i + 1 }}</label>
                            <input id="size-{{ $i }}" name="variants[{{ $i }}][size]" value="{{ old("variants.$i.size") }}" class="field-dark">
                        </div>
                        <div>
                            <label for="color-{{ $i }}" class="mb-1 block text-[11px] uppercase tracking-[0.16em] text-[#A8A29E]">Warna</label>
                            <input id="color-{{ $i }}" name="variants[{{ $i }}][color]" value="{{ old("variants.$i.color") }}" class="field-dark">
                        </div>
                        <div>
                            <label for="stock-{{ $i }}" class="mb-1 block text-[11px] uppercase tracking-[0.16em] text-[#A8A29E]">Stok</label>
                            <input id="stock-{{ $i }}" name="variants[{{ $i }}][stock]" type="number" min="0" value="{{ old("variants.$i.stock") }}" class="field-dark">
                        </div>
                        <div>
                            <label for="vprice-{{ $i }}" class="mb-1 block text-[11px] uppercase tracking-[0.16em] text-[#A8A29E]">Harga</label>
                            <input id="vprice-{{ $i }}" name="variants[{{ $i }}][price]" type="number" min="0" value="{{ old("variants.$i.price") }}" class="field-dark">
                        </div>
                    </div>
                @endfor
            </div>
            <p class="mt-2 text-xs text-[#78716C]">Isi minimal satu varian lengkap. Baris kosong diabaikan.</p>
        </fieldset>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="pill border-transparent bg-[#EA580C] px-5 py-2.5 font-medium text-white hover:bg-[#C2410C]">Simpan</button>
            <a href="{{ route('admin.products.index') }}" class="pill px-5 py-2.5 font-medium hover:bg-white/10">Batal</a>
        </div>
    </form>
</x-store-layout>
