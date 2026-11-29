<?php

use Illuminate\Support\Facades\Blade;

it('frames the editor with a border and rounded corners by default', function () {
    expect(Blade::render('<x-flowkit::editor.layout>steps</x-flowkit::editor.layout>'))
        ->toContain('rounded-[var(--flowkit-radius)] border');
});

it('drops the frame so the editor fills its container when framed is off', function () {
    config(['flowkit.editor.framed' => false]);

    expect(Blade::render('<x-flowkit::editor.layout>steps</x-flowkit::editor.layout>'))
        ->not->toContain('rounded-[var(--flowkit-radius)]')
        ->toContain('h-full');
});
