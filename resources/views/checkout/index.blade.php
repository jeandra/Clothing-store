<x-store-layout title="Checkout · ARIA">
    <section data-reveal class="border-b border-white/10 pb-8">
        <p class="text-[11px] uppercase tracking-[0.38em] text-[#FDBA74]">Langkah terakhir</p>
        <h1 class="editorial-title mt-3 text-4xl sm:text-5xl">Checkout</h1>
        <p class="mt-3 max-w-xl text-sm leading-relaxed text-[#A8A29E]">
            Isi alamat pengiriman. Setelah pesanan dibuat, kamu akan diarahkan ke pembayaran QRIS sandbox.
        </p>
    </section>

    @if ($errors->any())
        <div class="mt-6 rounded-2xl border border-[#DC2626]/40 bg-[#DC2626]/10 px-4 py-3" role="alert">
            <ul class="list-disc space-y-1 pl-5 text-sm text-[#FCA5A5]">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('checkout.store') }}" class="mt-8 grid gap-6 lg:grid-cols-[1fr_380px] lg:items-start">
        @csrf

        <div class="space-y-4">
            <section data-reveal class="rounded-[22px] border border-white/10 bg-[#121214] p-5 sm:p-6">
                <h2 class="font-heading text-xl italic text-[#FDBA74]">Kontak</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="recipient_name" class="mb-1.5 block text-xs uppercase tracking-[0.2em] text-[#A8A29E]">Nama penerima</label>
                        <input id="recipient_name" name="recipient_name" type="text" value="{{ old('recipient_name', auth()->user()->name) }}" required
                            class="field-dark @error('recipient_name') border-[#DC2626] @enderror">
                        @error('recipient_name') <p class="mt-1 text-xs text-[#FCA5A5]">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="phone" class="mb-1.5 block text-xs uppercase tracking-[0.2em] text-[#A8A29E]">Nomor telepon</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required
                            class="field-dark @error('phone') border-[#DC2626] @enderror">
                        @error('phone') <p class="mt-1 text-xs text-[#FCA5A5]">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            <section data-reveal class="rounded-[22px] border border-white/10 bg-[#121214] p-5 sm:p-6">
                <h2 class="font-heading text-xl italic text-[#FDBA74]">Alamat pengiriman</h2>
                <div class="mt-4 space-y-4">
                    <div>
                        <label for="address" class="mb-1.5 block text-xs uppercase tracking-[0.2em] text-[#A8A29E]">Alamat lengkap</label>
                        <div x-data="{ query: '', results: [], open: false, timer: null, seq: 0, onInput() { clearTimeout(this.timer); this.timer = setTimeout(() => this.runSearch(), 350); }, async runSearch() { const q = String(this.query ?? '').trim(); if (q.length < 2) { this.results = []; this.open = false; return; } const seq = ++this.seq; try { const response = await fetch("{{ route('checkout.addresses') }}?q=" + encodeURIComponent(q), { headers: { Accept: 'application/json' } }); const json = await response.json(); if (seq !== this.seq) { return; } this.results = Array.isArray(json?.data) ? json.data : []; this.open = this.results.length > 0; } catch (error) { if (seq === this.seq) { this.results = []; this.open = false; } } }, selectAddress(item) { this.query = item?.address || item?.label || ''; this.open = false; this.results = []; const fill = (ref, value) => { const el = this.$refs[ref]; if (el && value) { el.value = value; } }; fill('cityInput', item?.city); fill('provinceInput', item?.province); fill('postalInput', item?.postal_code); } }" class="relative">
                            <input id="address" x-model="query" type="text" name="address" required autocomplete="off"
                                placeholder="Cari alamat pengiriman, mis. Jalan Braga"
                                class="field-dark w-full @error('address') border-[#DC2626] @enderror"
                                data-testid="address-input"
                                @input.debounce.350="onInput($event)"
                                @keydown.escape.window="open = false">
                            <div x-show="open && results.length > 0" class="absolute z-20 mt-2 overflow-hidden rounded-xl border border-white/10 bg-[#121214] shadow-2xl">
                                <ul class="max-h-72 overflow-auto py-1">
                                    <template x-for="item in results" :key="item.label">
                                        <li>
                                            <button type="button" class="block w-full px-4 py-3 text-left transition-colors hover:bg-white/5" @click="selectAddress(item)">
                                                <span class="block truncate text-sm" x-text="item.label"></span>
                                                <span class="mt-0.5 block truncate text-xs text-[#A8A29E]" x-text="`${item.city ?? ''} ${item.province ?? ''} ${item.postal_code ?? ''}`.trim()"></span>
                                            </button>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </div>
                        @error('address') <p class="mt-1 text-xs text-[#FCA5A5]">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="city" class="mb-1.5 block text-xs uppercase tracking-[0.2em] text-[#A8A29E]">Kota</label>
                            <input id="city" name="city" type="text" x-ref="cityInput" value="{{ old('city') }}" required
                                class="field-dark @error('city') border-[#DC2626] @enderror">
                            @error('city') <p class="mt-1 text-xs text-[#FCA5A5]">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="province" class="mb-1.5 block text-xs uppercase tracking-[0.2em] text-[#A8A29E]">Provinsi</label>
                            <input id="province" name="province" type="text" x-ref="provinceInput" value="{{ old('province') }}" required
                                class="field-dark @error('province') border-[#DC2626] @enderror">
                            @error('province') <p class="mt-1 text-xs text-[#FCA5A5]">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="postal_code" class="mb-1.5 block text-xs uppercase tracking-[0.2em] text-[#A8A29E]">Kode pos</label>
                            <input id="postal_code" name="postal_code" type="text" x-ref="postalInput" value="{{ old('postal_code') }}" required
                                class="field-dark @error('postal_code') border-[#DC2626] @enderror">
                            @error('postal_code') <p class="mt-1 text-xs text-[#FCA5A5]">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="notes" class="mb-1.5 block text-xs uppercase tracking-[0.2em] text-[#A8A29E]">Catatan <span class="text-[#78716C]">(opsional)</span></label>
                            <input id="notes" name="notes" type="text" value="{{ old('notes') }}"
                                class="field-dark @error('notes') border-[#DC2626] @enderror">
                            @error('notes') <p class="mt-1 text-xs text-[#FCA5A5]">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <aside data-testid="checkout-summary" data-reveal="right" class="glass-panel p-6 lg:sticky lg:top-28">
            <h2 class="font-heading text-xl italic text-[#FDBA74]">Ringkasan pesanan</h2>
            <ul class="mt-5 space-y-4 text-sm">
                @foreach ($cart->items as $item)
                    <li class="flex gap-3">
                        <div class="product-media aspect-[4/5] w-12 shrink-0">
                            @if ($item->variant->product->image_path)
                                <img src="{{ asset($item->variant->product->image_path) }}" alt="" class="h-full w-full object-cover">
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium">{{ $item->variant->product->name }}</p>
                            <p class="mt-0.5 text-xs text-[#A8A29E]">{{ $item->variant->size }} / {{ $item->variant->color }} × {{ $item->quantity }}</p>
                        </div>
                        <p class="whitespace-nowrap text-xs">Rp {{ number_format($item->variant->price * $item->quantity, 0, ',', '.') }}</p>
                    </li>
                @endforeach
            </ul>

            <dl class="mt-5 space-y-3 border-t border-white/10 pt-4 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-[#A8A29E]">Subtotal</dt>
                    <dd>Rp {{ number_format($subtotal, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-[#A8A29E]">Ongkir</dt>
                    <dd>Rp {{ number_format($shippingFee, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between gap-4 border-t border-white/10 pt-3 text-base font-medium">
                    <dt>Total</dt>
                    <dd class="text-[#FDBA74]">Rp {{ number_format($subtotal + $shippingFee, 0, ',', '.') }}</dd>
                </div>
            </dl>

            <button type="submit" class="mt-6 flex w-full cursor-pointer items-center justify-center rounded-full bg-[#EA580C] px-5 py-3.5 font-semibold text-white transition-colors hover:bg-[#C2410C] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A0A0B]">
                Bayar dengan QRIS
            </button>
            <p class="mt-3 text-center text-[11px] leading-relaxed text-[#78716C]">
                Stok dikurangi saat pesanan dibuat. Batas pembayaran {{ (int) config('store.payment_expiry_minutes') }} menit.
            </p>
        </aside>
    </form>
</x-store-layout>
