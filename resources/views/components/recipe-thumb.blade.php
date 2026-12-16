@props(['recipe'])

<div {{ $attributes->class('recipe-thumb') }} style="--cat: {{ $recipe->category?->color ?? '#10b981' }}">
    <span class="thumb-pattern"></span>
    @if ($recipe->image_url)
        <img src="{{ $recipe->image_url }}" alt="{{ $recipe->name }}" loading="lazy">
    @else
        <i class="bi bi-{{ $recipe->category?->icon ?? 'egg-fried' }} thumb-icon"></i>
    @endif
    {{ $slot }}
</div>
