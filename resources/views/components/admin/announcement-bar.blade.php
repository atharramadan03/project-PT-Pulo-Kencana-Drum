@props([
    'label' => 'INFO',
    'text' => config('kenanga.announcement', '[Masukkan teks pengumuman Anda di sini]'),
])

<div
    id="announcement-bar"
    class="announcement-bar print:hidden"
    role="region"
    aria-label="Pengumuman sistem"
    data-announcement-bar
>
    <div class="announcement-inner">
        <span class="announcement-badge" aria-label="{{ $label }}">
            <span class="announcement-dot" aria-hidden="true"></span>
            <span class="announcement-badge-text">{{ $label }}</span>
        </span>
        <div class="announcement-viewport" data-ticker-viewport>
            <div class="announcement-track" data-ticker-track>
                <span class="announcement-item" data-ticker-item>{{ $text }}</span>
            </div>
        </div>
    </div>
</div>

