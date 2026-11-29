<div
    x-data
    x-on:beforeunload.window="if ($wire.$get('dirty')) { $event.preventDefault(); $event.returnValue = '' }"
    x-on:flowkit-focus-settings.window="$nextTick(() => { let panel = document.querySelector('[data-flowkit-settings]'); if (panel) { (panel.querySelector('input, select, textarea, [role=combobox], button[aria-haspopup]') ?? panel.querySelector('h2'))?.focus() } })"
>
    <x-flowkit::editor.layout>
        <x-slot:header>
            <x-flowkit::editor.header :flow="$flow" :version="$version">
                <x-flowkit::editor.toolbar :flow="$flow" :can-undo="$history !== []" :dirty="$dirty" :can-test="(bool) $trigger" />
            </x-flowkit::editor.header>
        </x-slot:header>

        @if ($testing)
            <x-flowkit::editor.test-panel :recent-runs="$recentRuns" :test-run="$testRun" :labels="$labels" class="mx-auto mb-6 max-w-3xl" />
        @endif

        @if ($errorsList)
            <div class="mx-auto mb-6 max-w-xl rounded-md border border-[var(--flowkit-danger)]/30 p-3 text-sm text-[var(--flowkit-danger)]">
                <p class="font-medium">{{ __('flowkit::editor.cannot_publish') }}</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errorsList as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex flex-col items-center">
            @if ($trigger)
                <x-flowkit::step.card
                    :step="['id' => 'trigger'] + $trigger"
                    :label="$labels[$trigger['brick']] ?? $trigger['brick']"
                    :summary="$summaries['trigger'] ?? null"
                    :problem="$problems['trigger'] ?? null"
                    :selected="$selected === 'trigger'"
                    kind="trigger"
                />
            @else
                <x-flowkit::empty-state :title="__('flowkit::editor.choose_trigger')" :description="__('flowkit::editor.choose_trigger_description')" class="w-[var(--flowkit-card-width)]">
                    <div class="mt-4 space-y-1">
                        @foreach ($triggers as $group => $items)
                            @foreach ($items as $brick)
                                <x-flowkit::button class="w-full" wire:click="setTrigger('{{ $brick['key'] }}')">{{ $brick['label'] }}</x-flowkit::button>
                            @endforeach
                        @endforeach
                    </div>
                </x-flowkit::empty-state>
            @endif

            @if ($trigger)
                <x-flowkit::step.list :steps="$steps" :labels="$labels" :summaries="$summaries" :problems="$problems" :selected="$selected" :bricks="$stepBricks" />
            @endif
        </div>

        @if ($selectedNode)
            <x-slot:panel>
                <livewire:flowkit.step-settings
                    :step-id="$selected"
                    :brick="$selectedNode['brick']"
                    :settings="$selectedNode['settings'] ?? []"
                    :variables="$selectedVariables"
                    :key="'settings-'.$selected.'-'.md5(json_encode([$selectedNode['settings'] ?? [], $selectedVariables]))"
                />

                <div class="mt-4 space-y-3">
                    <p role="status" @class([
                        'rounded-md px-3 py-2 text-sm',
                        'bg-[var(--flowkit-canvas)] text-[var(--flowkit-success)]' => ! isset($problems[$selected]),
                        'bg-[var(--flowkit-canvas)] text-[var(--flowkit-danger)]' => isset($problems[$selected]),
                    ])>
                        @if (isset($problems[$selected]))
                            <span aria-hidden="true">⚠</span> {{ $problems[$selected] }}
                        @else
                            <span aria-hidden="true">✓</span> {{ __('flowkit::editor.step_valid') }}
                        @endif
                    </p>

                    @if ($selected !== 'trigger')
                        <x-flowkit::button wire:click="removeStep('{{ $selected }}')" wire:confirm="{{ __('flowkit::editor.confirm_delete') }}" class="w-full"><span class="text-[var(--flowkit-danger)]">{{ __('flowkit::editor.delete_step') }}</span></x-flowkit::button>
                    @endif
                </div>

                @if ($destinations)
                    <div class="mt-6 space-y-1 border-t border-[var(--flowkit-border)] pt-4">
                        <label for="flowkit-move-to" id="flowkit-move-to-label" class="block text-sm font-medium">{{ __('flowkit::editor.move_to') }}</label>
                        <x-flowkit::select
                            id="flowkit-move-to"
                            wire:key="flowkit-move-to-{{ crc32(json_encode($steps)) }}"
                            aria-labelledby="flowkit-move-to-label"
                            x-on:change="if ($event.target.value) { $wire.moveTo({{ \Illuminate\Support\Js::from($selected) }}, $event.target.value); $event.target.value = '' }"
                            aria-describedby="flowkit-move-to-help"
                            :placeholder="__('flowkit::editor.choose')"
                            :options="$destinations"
                        />
                        <p id="flowkit-move-to-help" class="text-xs text-[var(--flowkit-muted)]">{{ __('flowkit::editor.move_to_help') }}</p>
                    </div>
                @endif
            </x-slot:panel>
        @endif
    </x-flowkit::editor.layout>
</div>
