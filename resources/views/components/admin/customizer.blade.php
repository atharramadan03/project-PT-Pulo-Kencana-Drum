<dialog id="customizer" class="drawer" aria-labelledby="customizer-title">
    <div class="flex h-full flex-col">
        <div class="flex items-start justify-between gap-4 border-b p-5">
            <div><h2 id="customizer-title" class="font-semibold">Kustomisasi tampilan</h2><p class="text-sm text-muted-foreground">Pengaturan tersimpan di peramban.</p></div>
            <button type="button" class="btn btn-ghost btn-icon btn-sm" data-modal-close aria-label="Tutup"><x-ui.icon name="x" /></button>
        </div>
        <div class="flex-1 space-y-6 overflow-y-auto p-5">
            <section>
                <h3 class="label mb-3">Tema</h3>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" class="pref-btn" data-pref="theme" data-value="light" aria-pressed="false"><x-ui.icon name="sun" />Terang</button>
                    <button type="button" class="pref-btn" data-pref="theme" data-value="dark" aria-pressed="false"><x-ui.icon name="moon" />Gelap</button>
                    <button type="button" class="pref-btn" data-pref="theme" data-value="system" aria-pressed="false"><x-ui.icon name="monitor" />Sistem</button>
                </div>
            </section>
            <section>
                <h3 class="label mb-3">Warna aksen</h3>
                <div class="grid grid-cols-6 gap-3">
                    @foreach (config('kenanga.accents') as $accent)
                        <button type="button" class="swatch" style="background: {{ $accent['hex'] }}" data-pref="accent" data-value="{{ $accent['id'] }}" aria-label="{{ $accent['name'] }}" title="{{ $accent['name'] }}" aria-pressed="false"></button>
                    @endforeach
                </div>
                <div class="mt-3 flex items-center justify-between gap-3 rounded-lg border bg-muted/40 p-2.5">
                    <div class="flex min-w-0 items-center gap-2.5">
                        <label for="custom-accent-picker" class="swatch relative shrink-0 cursor-pointer overflow-hidden focus-within:ring-2 focus-within:ring-foreground" data-custom-accent-swatch aria-pressed="false" title="Pilih warna kustom sendiri" style="background: #4f46e5">
                            <input id="custom-accent-picker" type="color" value="#4f46e5" data-custom-accent-picker class="absolute inset-0 h-full w-full cursor-pointer opacity-0" aria-label="Pilih warna kustom">
                        </label>
                        <div class="min-w-0">
                            <span class="block text-xs font-medium text-foreground">Warna kustom</span>
                            <span class="block text-[11px] text-muted-foreground">Pilih atau ketik kode hex</span>
                        </div>
                    </div>
                    <input type="text" value="#4F46E5" maxlength="7" spellcheck="false" autocomplete="off" data-custom-accent-hex class="input h-8 w-24 font-mono text-xs uppercase" aria-label="Kode hex warna kustom">
                </div>
            </section>
            <section>
                <h3 class="label mb-3">Radius sudut</h3>
                <div class="grid grid-cols-5 gap-2">
                    @foreach (config('kenanga.radii') as $radius)
                        <button type="button" class="pref-btn px-1 text-xs" data-pref="radius" data-value="{{ $radius['value'] }}" aria-pressed="false">{{ $radius['name'] }}</button>
                    @endforeach
                </div>
            </section>
            <section class="hidden lg:block">
                <h3 class="label mb-1">Sidebar</h3><p class="field-help mb-3">Mode ikon melebar saat kursor diarahkan ke sidebar.</p>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" class="pref-btn" data-pref="sbmode" data-value="full" aria-pressed="false">Penuh</button>
                    <button type="button" class="pref-btn" data-pref="sbmode" data-value="mini" aria-pressed="false">Ikon</button>
                </div>
            </section>
        </div>
        <div class="border-t p-5"><button type="button" class="btn btn-outline w-full" data-pref-reset><x-ui.icon name="refresh" />Atur ulang</button></div>
    </div>
</dialog>
