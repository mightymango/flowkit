<?php

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;
use MightyMango\Flowkit\Livewire\FlowList;

afterEach(fn () => File::deleteDirectory(resource_path('views/flowkit')));

it('draws its own caret with room for it, instead of the browser arrow', function () {
    $html = Blade::render('<x-flowkit::select id="pick" class="w-full" placeholder="Choose…" :options="[\'a\' => \'A\']" wire:model="pick" />');

    expect($html)
        ->toContain('<div class="relative w-full">')
        ->toContain('id="pick"')
        ->toContain('wire:model="pick"')
        ->toContain('appearance-none')
        ->toContain('pr-9')
        ->toContain('<option value="">Choose…</option>')
        ->toContain('<option value="a">A</option>')
        ->toContain('<svg');
});

it('leaves out the empty option when there is no placeholder', function () {
    expect(Blade::render('<x-flowkit::select :options="[\'a\' => \'A\']" />'))->not->toContain('<option value="">');
});

it('names every select through aria-labelledby, so a custom control can carry its label', function () {
    Livewire::test(FlowList::class)
        ->assertSeeHtml('id="flowkit-filter-status-label"')
        ->assertSeeHtml('aria-labelledby="flowkit-filter-status-label"');
});

it('uses an app\'s published select on every screen', function () {
    File::ensureDirectoryExists(resource_path('views/flowkit'));
    File::put(resource_path('views/flowkit/select.blade.php'), <<<'BLADE'
        @props(['options' => [], 'placeholder' => null])
        <p {{ $attributes }}>app select</p>
        BLADE);

    Livewire::test(FlowList::class)
        ->assertSeeHtml('id="flowkit-filter-status"')
        ->assertSee('app select');
});
