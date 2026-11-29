{{--
    The one select control every Flowkit screen uses, so an app can publish
    this file to swap in its own (a Flux listbox, say). Layout classes go on
    the wrapper; every other attribute (id, wire:model, x-on:change, aria-*)
    goes on the <select>. The caret is drawn here because a styled native
    select puts the browser's arrow hard against its border.
--}}
@props(['options' => [], 'placeholder' => null])

<div {{ $attributes->only('class')->class('relative') }}>
    <select
        {{ $attributes->except('class') }}
        class="w-full appearance-none rounded-md border border-[var(--flowkit-border)] bg-[var(--flowkit-surface)] py-2 pl-3 pr-9 text-sm text-[var(--flowkit-text)] focus:border-[var(--flowkit-accent)] focus:outline-none"
    >
        @unless (is_null($placeholder))
            <option value="">{{ $placeholder }}</option>
        @endunless
        @foreach ($options as $value => $label)
            <option value="{{ $value }}">{{ $label }}</option>
        @endforeach
    </select>

    <svg class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-[var(--flowkit-muted)]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
        <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
    </svg>
</div>
