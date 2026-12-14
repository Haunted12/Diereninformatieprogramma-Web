@php
    $group = $this->selectedGroup();
@endphp

<div class="flex flex-col gap-4">
    <a href="{{ route('groups.show', $group) }}" wire:navigate class="w-fit text-sm tracking-[-0.2px] text-[#bcbcbc] hover:text-white">← {{ $group->name }}</a>

    <h1 class="text-[36px] leading-none font-semibold tracking-[-0.65px] text-white">
        {{ $editing ? 'Dier aanpassen' : 'Dier toevoegen aan '.$group->name }}
    </h1>

    <form wire:submit="saveAnimal" class="portal-panel flex w-full max-w-[960px] flex-col gap-2.5 p-[18px]" data-test="animal-form">
        <div class="grid gap-3.5 md:grid-cols-2">
            <div class="flex flex-col gap-1">
                <label for="animal-number" class="text-[13px] leading-[18px] font-medium text-white">Volgnummer</label>
                <input id="animal-number" wire:model="number" type="number" min="1" placeholder="Volgnummer" class="portal-input" aria-invalid="{{ $errors->has('number') ? 'true' : 'false' }}" data-test="animal-number" />
                @error('number') <p class="text-xs text-[#ff9292]">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-col gap-1">
                <label for="animal-name" class="text-[13px] leading-[18px] font-medium text-white">Naam</label>
                <input id="animal-name" wire:model="name" type="text" placeholder="Naam dier" class="portal-input" aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}" data-test="animal-name" />
                @error('name') <p class="text-xs text-[#ff9292]">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex flex-col gap-1">
            <label for="animal-group" class="text-[13px] leading-[18px] font-medium text-white">Dierengroep</label>
            <select id="animal-group" wire:model.live="groupId" class="portal-input" aria-invalid="{{ $errors->has('groupId') ? 'true' : 'false' }}" data-test="animal-group">
                @foreach ($this->groups as $option)
                    <option value="{{ $option->id }}">{{ $option->name }}</option>
                @endforeach
            </select>
            @error('groupId') <p class="text-xs text-[#ff9292]">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-1">
            <span class="text-[13px] leading-[18px] font-medium text-white">Foto's</span>
            <div @class(['rounded-lg border bg-[#303030] px-2.5 py-1.5', 'border-[#b52d35]' => $errors->has('photos') || $errors->has('photos.*'), 'border-[#525252]' => ! $errors->has('photos') && ! $errors->has('photos.*')])>
                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($this->keptPhotos() as $existing)
                        <div class="relative">
                            <img src="{{ \App\Support\PhotoUrl::for($existing->photo_path) }}" alt="" class="h-10 w-[76px] rounded-lg object-cover" />
                            <button type="button" wire:click="removePhoto({{ $existing->id }})" class="absolute -top-1.5 -right-1.5 flex size-5 items-center justify-center rounded-full bg-[#272727] text-[10px] text-white">×</button>
                        </div>
                    @endforeach
                    @foreach ($photos as $upload)
                        @if ($upload->isPreviewable())
                            <img src="{{ $upload->temporaryUrl() }}" alt="" class="h-10 w-[76px] rounded-lg object-cover" />
                        @endif
                    @endforeach
                    <label class="portal-secondary cursor-pointer">
                        <flux:icon.arrow-up-tray class="size-4" />
                        Foto's uploaden
                        <input type="file" wire:model="photos" accept="image/jpeg,image/png" multiple class="sr-only" data-test="animal-photos" />
                    </label>
                </div>
                <p class="mt-1 text-xs text-[#bcbcbc]">Minimaal 1 foto. Per foto JPG of PNG, maximaal 5 MB.</p>
            </div>
            @error('photos') <p class="text-xs text-[#ff9292]">{{ $message }}</p> @enderror
            @error('photos.*') <p class="text-xs text-[#ff9292]">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-1">
            <label for="animal-description" class="text-[13px] leading-[18px] font-medium text-white">Beschrijving (optioneel)</label>
            <div class="relative">
                <textarea id="animal-description" wire:model.live="description" maxlength="250" placeholder="Beschrijving" class="portal-input h-[66px] resize-none py-2 pr-16" aria-invalid="{{ $errors->has('description') ? 'true' : 'false' }}"></textarea>
                <span class="pointer-events-none absolute right-3 bottom-2 text-[11px] text-[#bcbcbc]">{{ mb_strlen($description) }}/250</span>
            </div>
            @error('description') <p class="text-xs text-[#ff9292]">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-1">
            <label for="animal-mother" class="text-[13px] leading-[18px] font-medium text-white">Moeder</label>
            <select id="animal-mother" wire:model="motherId" class="portal-input" aria-invalid="{{ $errors->has('motherId') ? 'true' : 'false' }}" data-test="animal-mother">
                <option value="">{{ $motherId === '' ? 'Kies moeder (optioneel)' : 'Geen moeder' }}</option>
                @foreach ($this->motherChoices() as $mother)
                    <option value="{{ $mother->id }}">{{ $mother->name }}</option>
                @endforeach
            </select>
            @error('motherId') <p class="text-xs text-[#ff9292]">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-1">
            <label for="animal-end-date" class="text-[13px] leading-[18px] font-medium text-white">Einddatum (optioneel)</label>
            <input id="animal-end-date" wire:model="endDate" type="date" class="portal-input" aria-invalid="{{ $errors->has('endDate') ? 'true' : 'false' }}" data-test="animal-end-date" />
            <p class="text-xs text-[#bcbcbc]">Alleen invullen als het dier is overleden.</p>
            @error('endDate') <p class="text-xs text-[#ff9292]">{{ $message }}</p> @enderror
        </div>

        <div class="mt-2 h-px bg-[#383838]"></div>

        <div class="flex items-center justify-end gap-2">
            <a href="{{ route('groups.show', $group) }}" wire:navigate class="portal-secondary">Annuleren</a>
            <button type="submit" class="portal-primary" data-test="save-animal">Opslaan</button>
        </div>
    </form>
</div>
