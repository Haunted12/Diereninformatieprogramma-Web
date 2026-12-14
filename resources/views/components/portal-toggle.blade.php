@props([
    'label',
    'property',
    'on' => false,
])

<div class="flex flex-col gap-1">
    <span class="text-[13px] leading-[18px] font-medium text-white">{{ $label }}</span>
    <button
        type="button"
        wire:click="$toggle('{{ $property }}')"
        class="flex w-fit items-center gap-2"
        data-test="group-{{ $property }}"
        aria-pressed="{{ $on ? 'true' : 'false' }}"
    >
        <span @class(['relative h-5 w-9 rounded-full', 'bg-white' => $on, 'bg-[#525252]' => ! $on])>
            <span @class(['absolute top-[3px] size-3.5 rounded-full', 'right-1 bg-[#171717]' => $on, 'left-1 bg-white' => ! $on])></span>
        </span>
        <span @class(['text-[13px] font-medium', 'text-white' => ! $on, 'text-[#bcbcbc]' => $on])>Nee</span>
        <span class="text-[13px] text-[#bcbcbc]">/</span>
        <span @class(['text-[13px]', 'text-white font-medium' => $on, 'text-[#bcbcbc]' => ! $on])>Ja</span>
    </button>
</div>
