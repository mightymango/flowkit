@props(['field'])

@php($wireModel = 'wire:model'.(($field['live'] ?? false) ? '.live' : ''))

<x-flowkit::field.wrapper :field="$field" {{ $attributes }}>
    <x-flowkit::select
        id="flowkit-field-{{ $field['name'] }}"
        aria-labelledby="flowkit-field-{{ $field['name'] }}-label"
        {{ $attributes->only([])->merge([$wireModel => 'settings.'.$field['name']]) }}
        :options="$field['options'] ?? []"
        :placeholder="$field['placeholder'] ?? __('flowkit::editor.choose')"
    />
</x-flowkit::field.wrapper>
