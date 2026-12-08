<x-store-layout title="Keranjang · ARIA">
    <section data-reveal class="flex flex-col gap-4 border-b border-white/10 pb-8 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-[11px] uppercase tracking-[0.38em] text-[#FDBA74]">Keranjang</p>
            <h1 class="editorial-title mt-3 text-4xl sm:text-5xl">Pilihan kamu</h1>
        </div>
        <a href="{{ route('products.index') }}" class="text-sm text-[#A8A29E] transition-colors hover:text-[#FDBA74] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">
            Lanjut belanja
        </a>
    </section>

    @if ($cart->items->isEmpty())
        <div data-reveal class="mt-8 rounded-[24px] border border-white/10 bg-white/5 p-10 text-center">
            <p class="font-heading text-2xl italic text-[#FDBA74]">Masih kosong.</p>
            <p class="mt-2 text-sm text-[#A8A29E]">Tambahkan satu potongan favorit untuk mulai.</p>
            <a href="{{ route('products.index') }}" class="pill mt-6 border-transparent bg-[#EA580C] px-6 py-3 font-medium text-white hover:bg-[#C2410C]">
                Lihat katalog
            </a>
        </div>
    @else
        <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_360px] lg:items-start">
            <div data-reveal-group class="space-y-3">
                @foreach ($cart->items as $item)
                    <article data-reveal class="flex flex-col gap-4 rounded-[22px] border border-white/10 bg-[#121214] p-4 sm:flex-row sm:items-center">
                        <div class="product-media aspect-[4/5] w-20 shrink-0 sm:w-24">
                            @if ($item->variant->product->image_path)
                                <img src="{{ asset($item->variant->product->image_path) }}" alt="{{ $item->variant->product->name }}" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full w-full items-center justify-center">
                                    <span class="font-heading text-lg italic text-white/25">ARIA</span>
                                </div>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <h2 class="text-sm font-medium leading-snug">{{ $item->variant->product->name }}</h2>
                            <p class="mt-1 text-xs text-[#A8A29E]">{{ $item->variant->size }} / {{ $item->variant->color }}</p>
                            <p class="mt-2 text-sm text-[#FDBA74]">Rp {{ number_format($item->variant->price, 0, ',', '.') }}</p>
                        </div>

                        <form method="POST" action="{{ route('cart.update', $item->variant) }}" class="flex items-end gap-2">
                            @csrf
                            @method('PATCH')
                            <div>
                                <label for="qty-{{ $item->id }}" class="mb-1 block text-[10px] uppercase tracking-[0.18em] text-[#A8A29E]">Jumlah</label>
                                <input id="qty-{{ $item->id }}" name="quantity" type="number" min="1" max="{{ $item->variant->stock }}" value="{{ $item->quantity }}" class="field-dark w-20 py-2">
                            </div>
                            <button type="submit" class="pill px-3 py-2 text-xs text-[#D6D3D1] hover:bg-white/10">Ubah</button>
                        </form>

                        <form method="POST" action="{{ route('cart.destroy', $item->variant) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="pill border-transparent px-3 py-2 text-xs text-[#FCA5A5] hover:bg-[#DC2626]/10">Hapus</button>
                        </form>

                        <p class="whitespace-nowrap text-sm font-medium sm:w-28 sm:text-right">
                            Rp {{ number_format($item->variant->price * $item->quantity, 0, ',', '.') }}
                        </p>
                    </article>
                @endforeach
            </div>

            <aside data-testid="cart-summary" data-reveal="right" class="glass-panel p-6 lg:sticky lg:top-28">
                <h2 class="font-heading text-xl italic text-[#FDBA74]">Ringkasan</h2>
                <dl class="mt-5 space-y-3 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-[#A8A29E]">Subtotal</dt>
                        <dd>Rp {{ number_format($subtotal, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-[#A8A29E]">Ongkir</dt>
                        <dd class="text-right text-[#D6D3D1]">Rp {{ number_format((int) config('store.shipping_fee'), 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 border-t border-white/10 pt-3 text-base font-medium">
                        <dt>Total</dt>
                        <dd class="text-[#FDBA74]">Rp {{ number_format($subtotal + (int) config('store.shipping_fee'), 0, ',', '.') }}</dd>
                    </div>
                </dl>
                <a href="{{ route('checkout.index') }}" class="mt-6 flex w-full cursor-pointer items-center justify-center rounded-full bg-[#EA580C] px-5 py-3.5 font-semibold text-white transition-colors hover:bg-[#C2410C] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A0A0B]">
                    Lanjut ke checkout
                </a>
                <p class="mt-3 text-center text-[11px] text-[#78716C]">QRIS Midtrans Sandbox · tanpa uang sungguhan</p>
            </aside>
        </div>
    @endif
</x-store-layout>
