@props(['title', 'eyebrow' => null, 'subtitle' => null, 'guide' => null])
<div class="head-wrap">
    <section class="page-head">
        <x-pulse class="head-pulse" />
        <div class="page-head-text">
            @if ($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
            <h1>{{ $title }}</h1>
            @if ($subtitle)<p class="muted">{{ $subtitle }}</p>@endif
        </div>
        @if ($slot->isNotEmpty())<div class="page-head-actions">{{ $slot }}</div>@endif
    </section>
    @if ($guide)
        <details class="guide">
            <summary><i data-lucide="info" width="15" height="15"></i> About this screen: {{ $title }}</summary>
            <div class="guide-body"><p>{{ $guide }}</p></div>
        </details>
    @endif
</div>
