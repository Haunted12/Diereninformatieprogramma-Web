<?php

use App\Livewire\Concerns\FlashesPortalToast;
use App\Models\Groups;
use App\Models\Photo;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\Component;

new #[Title('Dierengroep toevoegen')] class extends Component
{
    use FlashesPortalToast;
    use WithFileUploads;

    public string $name = '';

    public string $intro = '';

    public string $food = '';

    public string $origin = '';

    public string $adultFrom = '';

    public string $lifeExpectancy = '';

    public string $litterSize = '';

    public int $childFriendly = 0;

    public string $endangered = '';

    public bool $petting = false;

    public bool $feeding = false;

    public bool $entrance = false;

    public ?TemporaryUploadedFile $photo = null;

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique(Groups::class, 'name')],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'intro' => ['required', 'string', 'max:250'],
            'food' => ['required', 'string', 'max:255'],
            'adultFrom' => ['required', 'integer', 'min:0'],
            'lifeExpectancy' => ['required', 'integer', 'min:0'],
            'litterSize' => ['required', 'integer', 'min:0'],
            'origin' => ['required', 'string', 'max:255'],
            'childFriendly' => ['required', 'integer', 'between:0,100'],
            'endangered' => ['required', 'integer', 'between:0,100'],
            'petting' => ['required', 'boolean'],
            'feeding' => ['required', 'boolean'],
            'entrance' => ['required', 'boolean'],
        ], [
            'required' => 'Dit veld is verplicht.',
            'name.unique' => 'Er bestaat al een dierengroep met deze naam.',
            'photo.image' => 'De foto moet JPG of PNG zijn en maximaal 5 MB.',
            'photo.mimes' => 'De foto moet JPG of PNG zijn en maximaal 5 MB.',
            'photo.max' => 'De foto moet JPG of PNG zijn en maximaal 5 MB.',
            'intro.max' => 'De intro mag maximaal 250 tekens zijn.',
        ]);

        $path = $validated['photo']->store('photos', 'public');

        $group = Groups::query()->create([
            'name' => $validated['name'],
            'photo_path' => $path,
            'intro' => $validated['intro'],
            'food' => $validated['food'],
            'origin' => $validated['origin'],
            'adult_from' => (int) $validated['adultFrom'],
            'life_expectancy' => (int) $validated['lifeExpectancy'],
            'litter_size' => (int) $validated['litterSize'],
            'child_friendly' => (int) $validated['childFriendly'],
            'endangered' => (int) $validated['endangered'],
            'petting' => $validated['petting'],
            'feeding' => $validated['feeding'],
            'entrance' => $validated['entrance'],
        ]);

        Photo::query()->create([
            'group_id' => $group->id,
            'photo_path' => $path,
        ]);

        $this->rememberToast('Dierengroep opgeslagen');
        $this->redirect(route('groups.index'), navigate: true);
    }
}; ?>

<div class="flex flex-col gap-4">
    <a href="{{ route('groups.index') }}" wire:navigate class="w-fit text-sm tracking-[-0.2px] text-[#bcbcbc] hover:text-white">← Dierengroepen</a>

    <h1 class="text-[36px] leading-none font-semibold tracking-[-0.65px] text-white">Dierengroep toevoegen</h1>

    <form wire:submit="save" class="portal-panel flex w-full max-w-[960px] flex-col gap-2.5 p-[18px]" data-test="group-form">
        <div class="grid gap-3.5 md:grid-cols-2">
            <div class="flex flex-col gap-1">
                <label for="group-name" class="text-[13px] leading-[18px] font-medium text-white">Naam</label>
                <input id="group-name" wire:model="name" type="text" placeholder="Naam ras" class="portal-input" aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}" data-test="group-name" />
                @error('name') <p class="text-xs text-[#ff9292]">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-col gap-1">
                <span class="text-[13px] leading-[18px] font-medium text-white">Foto</span>
                <div @class(['flex items-center gap-3 rounded-lg border bg-[#303030] px-[9px] py-1.5', 'border-[#b52d35]' => $errors->has('photo'), 'border-[#525252]' => ! $errors->has('photo')])>
                    @if ($photo?->isPreviewable())
                        <img src="{{ $photo->temporaryUrl() }}" alt="" class="h-9 w-[118px] rounded-lg object-cover" />
                    @else
                        <div class="flex h-9 w-[118px] items-center justify-center rounded-lg border border-[#383838] bg-[#2e2e2e] text-[10px] text-[#bcbcbc]">Fotoplekhouder</div>
                    @endif
                    <div class="flex flex-col gap-[3px]">
                        <label class="portal-secondary cursor-pointer">
                            <flux:icon.arrow-up-tray class="size-4" />
                            Foto uploaden
                            <input type="file" wire:model="photo" accept="image/jpeg,image/png" class="sr-only" data-test="group-photo" />
                        </label>
                        <p class="text-xs text-[#bcbcbc]">JPG of PNG, maximaal 5 MB.</p>
                    </div>
                </div>
                @error('photo') <p class="text-xs text-[#ff9292]">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex flex-col gap-1">
            <label for="group-intro" class="text-[13px] leading-[18px] font-medium text-white">Intro (wat voor dier is het)</label>
            <div class="relative">
                <textarea id="group-intro" wire:model.live="intro" maxlength="250" placeholder="Intro" class="portal-input h-[66px] resize-none py-2 pr-16" aria-invalid="{{ $errors->has('intro') ? 'true' : 'false' }}"></textarea>
                <span class="pointer-events-none absolute right-3 bottom-2 text-[11px] text-[#bcbcbc]">{{ mb_strlen($intro) }}/250</span>
            </div>
            @error('intro') <p class="text-xs text-[#ff9292]">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-1">
            <label for="group-food" class="text-[13px] leading-[18px] font-medium text-white">Voeding</label>
            <input id="group-food" wire:model="food" type="text" placeholder="Voeding" class="portal-input" aria-invalid="{{ $errors->has('food') ? 'true' : 'false' }}" />
            @error('food') <p class="text-xs text-[#ff9292]">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-3.5 md:grid-cols-2">
            <div class="flex flex-col gap-1">
                <label for="group-adult" class="text-[13px] leading-[18px] font-medium text-white">Volwassen vanaf</label>
                <input id="group-adult" wire:model="adultFrom" type="number" min="0" placeholder="Volwassen vanaf" class="portal-input" aria-invalid="{{ $errors->has('adultFrom') ? 'true' : 'false' }}" />
                @error('adultFrom') <p class="text-xs text-[#ff9292]">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-col gap-1">
                <label for="group-life" class="text-[13px] leading-[18px] font-medium text-white">Levensverwachting</label>
                <input id="group-life" wire:model="lifeExpectancy" type="number" min="0" placeholder="Levensverwachting" class="portal-input" aria-invalid="{{ $errors->has('lifeExpectancy') ? 'true' : 'false' }}" />
                @error('lifeExpectancy') <p class="text-xs text-[#ff9292]">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-3.5 md:grid-cols-2">
            <div class="flex flex-col gap-1">
                <label for="group-litter" class="text-[13px] leading-[18px] font-medium text-white">Jongen per keer</label>
                <input id="group-litter" wire:model="litterSize" type="number" min="0" placeholder="Aantal jongen" class="portal-input" aria-invalid="{{ $errors->has('litterSize') ? 'true' : 'false' }}" />
                @error('litterSize') <p class="text-xs text-[#ff9292]">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-col gap-1">
                <label for="group-origin" class="text-[13px] leading-[18px] font-medium text-white">Herkomst (regio)</label>
                <input id="group-origin" wire:model="origin" type="text" placeholder="Herkomst regio" class="portal-input" aria-invalid="{{ $errors->has('origin') ? 'true' : 'false' }}" />
                @error('origin') <p class="text-xs text-[#ff9292]">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-3.5 md:grid-cols-2">
            <div class="flex flex-col gap-2" x-data="{ score: {{ $childFriendly }} }">
                <div class="flex items-baseline justify-between gap-3">
                    <label for="group-friendly" class="text-[13px] leading-[18px] font-medium text-white">Kindvriendelijkheid</label>
                    <span class="text-[13px] font-medium text-white tabular-nums" x-text="score"></span>
                </div>
                <input
                    id="group-friendly"
                    type="range"
                    min="0"
                    max="100"
                    step="1"
                    value="{{ $childFriendly }}"
                    wire:model="childFriendly"
                    x-on:input="score = $el.value"
                    class="portal-range"
                    data-test="group-friendly"
                />
                <div class="flex justify-between text-xs text-[#bcbcbc]">
                    <span>0</span>
                    <span>100</span>
                </div>
                @error('childFriendly') <p class="text-xs text-[#ff9292]">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-col gap-1">
                <label for="group-endangered" class="text-[13px] leading-[18px] font-medium text-white">Bedreigd</label>
                <select id="group-endangered" wire:model="endangered" class="portal-input" aria-invalid="{{ $errors->has('endangered') ? 'true' : 'false' }}">
                    <option value="">Status bedreigd</option>
                    @for ($score = 0; $score <= 100; $score++)
                        <option value="{{ $score }}">{{ $score }}</option>
                    @endfor
                </select>
                @error('endangered') <p class="text-xs text-[#ff9292]">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-3.5 md:grid-cols-3">
            <x-portal-toggle label="Aaien toegestaan" property="petting" :on="$petting" />
            <x-portal-toggle label="Voeren toegestaan" property="feeding" :on="$feeding" />
            <x-portal-toggle label="Binnengaan toegestaan" property="entrance" :on="$entrance" />
        </div>

        <div class="mt-2 h-px bg-[#383838]"></div>

        <div class="flex items-center justify-end gap-2">
            <a href="{{ route('groups.index') }}" wire:navigate class="portal-secondary">Annuleren</a>
            <button type="submit" class="portal-primary" data-test="save-group">Opslaan</button>
        </div>
    </form>
</div>
