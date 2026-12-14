<?php

use App\Livewire\Concerns\FlashesPortalToast;
use App\Models\Animal;
use App\Models\Groups;
use App\Support\PhotoUrl;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Dierengroep')] class extends Component
{
    use FlashesPortalToast;

    public Groups $group;

    public ?int $deletingGroupId = null;

    public bool $deleteBlocked = false;

    public ?int $deletingAnimalId = null;

    public bool $animalDeleteBlocked = false;

    public function mount(Groups $group): void
    {
        $this->group = $group->loadCount('animals');
        $this->group->load([
            'animals' => fn ($query) => $query->with('mother')->withCount('offspring')->orderBy('number'),
        ]);

        $this->showRememberedToast();
    }

    public function askToDeleteGroup(): void
    {
        $this->group->loadCount('animals');
        $this->deletingGroupId = $this->group->id;
        $this->deleteBlocked = $this->group->animals_count > 0;

        Flux::modal('delete-group')->show();
    }

    public function deleteGroup(): void
    {
        $this->group->loadCount('animals');

        if ($this->group->animals_count > 0) {
            $this->deleteBlocked = true;

            return;
        }

        $this->group->delete();

        $this->rememberToast('Dierengroep verwijderd');
        $this->redirect(route('groups.index'), navigate: true);
    }

    public function askToDeleteAnimal(int $animalId): void
    {
        $animal = $this->group->animals()->withCount('offspring')->findOrFail($animalId);

        $this->deletingAnimalId = $animal->id;
        $this->animalDeleteBlocked = $animal->offspring_count > 0;

        Flux::modal('delete-animal')->show();
    }

    public function deleteAnimal(): void
    {
        $animal = $this->group->animals()->withCount('offspring')->findOrFail($this->deletingAnimalId);

        if ($animal->offspring_count > 0) {
            $this->animalDeleteBlocked = true;

            return;
        }

        $animal->delete();

        $this->rememberToast('Dier verwijderd');
        $this->redirect(route('groups.show', $this->group), navigate: true);
    }

    public function photoUrl(?string $path): ?string
    {
        return PhotoUrl::for($path);
    }

    public function deletingAnimal(): ?Animal
    {
        if ($this->deletingAnimalId === null) {
            return null;
        }

        return Animal::query()->withCount('offspring')->find($this->deletingAnimalId);
    }
}; ?>

<div class="flex flex-col gap-6">
    <a href="{{ route('groups.index') }}" wire:navigate class="w-fit text-sm tracking-[-0.2px] text-[#bcbcbc] hover:text-white">← Dierengroepen</a>

    <div class="flex flex-wrap items-center gap-4">
        <div class="flex h-[52px] w-[84px] items-center justify-center overflow-hidden rounded-lg border border-[#383838] bg-[#2e2e2e]">
            @if ($url = $this->photoUrl($group->photo_path))
                <img src="{{ $url }}" alt="" class="size-full object-cover" />
            @else
                <span class="text-[10px] text-[#bcbcbc]">Foto</span>
            @endif
        </div>
        <h1 class="min-w-0 flex-1 truncate text-[36px] leading-none font-semibold tracking-[-0.65px] text-white">{{ $group->name }}</h1>
        <button type="button" wire:click="askToDeleteGroup" class="portal-danger-text" data-test="delete-group">
            <flux:icon.trash class="size-4" />
            Dierengroep verwijderen
        </button>
        <a href="{{ route('animals.create', $group) }}" wire:navigate class="portal-primary" data-test="add-animal">
            <flux:icon.plus class="size-4" />
            Toevoegen
        </a>
    </div>

    @if ($group->animals->isEmpty())
        <div class="portal-panel flex h-[360px] flex-col items-center justify-center gap-[13px]" data-test="animals-empty">
            <flux:icon.folder class="size-[30px] text-[#bcbcbc]" />
            <p class="text-base font-medium text-[#bcbcbc]">Deze dierengroep heeft nog geen dieren</p>
            <a href="{{ route('animals.create', $group) }}" wire:navigate class="portal-primary">
                <flux:icon.plus class="size-4" />
                Toevoegen
            </a>
        </div>
    @else
        <div class="portal-panel overflow-x-auto">
            <table class="w-full min-w-[760px] text-left">
                <thead class="text-[13px] leading-[18px] text-[#bcbcbc]">
                    <tr class="border-b border-[#383838]">
                        <th class="px-4 py-3 font-normal">Foto</th>
                        <th class="px-4 py-3 font-normal">Volgnummer</th>
                        <th class="px-4 py-3 font-normal">Naam</th>
                        <th class="px-4 py-3 font-normal">Status</th>
                        <th class="px-4 py-3 font-normal">Moeder</th>
                        <th class="px-4 py-3 font-normal">Acties</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($group->animals as $animal)
                        <tr wire:key="animal-{{ $animal->id }}" class="border-b border-[#383838] last:border-b-0">
                            <td class="px-4 py-3.5">
                                <a href="{{ route('animals.show', $animal) }}" wire:navigate class="block h-10 w-[76px] overflow-hidden rounded-lg border border-[#383838] bg-[#2e2e2e]">
                                    @if ($url = $this->photoUrl($animal->photo_path))
                                        <img src="{{ $url }}" alt="" class="size-full object-cover" />
                                    @else
                                        <span class="flex size-full items-center justify-center text-[10px] text-[#bcbcbc]">Foto</span>
                                    @endif
                                </a>
                            </td>
                            <td class="px-4 py-3.5 text-sm tracking-[-0.2px] text-white">{{ $animal->number }}</td>
                            <td class="px-4 py-3.5 text-sm font-medium tracking-[-0.2px] text-white">
                                <a href="{{ route('animals.show', $animal) }}" wire:navigate>{{ $animal->name }}</a>
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($animal->isAlive())
                                    <span class="inline-flex rounded-md border border-[#335641] bg-[#203a2e] px-2 py-[3px] text-xs font-medium text-[#bcf2ce]">Levend</span>
                                @else
                                    <span class="inline-flex rounded-md border border-[#525252] bg-[#393939] px-2 py-[3px] text-xs font-medium text-[#e0e0e0]">Overleden</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-sm text-[#bcbcbc]">{{ $animal->mother?->name ?? '—' }}</td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-[5px]">
                                    <flux:tooltip content="Bekijken">
                                        <a href="{{ route('animals.show', $animal) }}" wire:navigate class="flex size-[34px] items-center justify-center rounded-lg text-[#bcbcbc] hover:bg-white/5" data-test="view-animal-{{ $animal->id }}">
                                            <flux:icon.eye class="size-4" />
                                        </a>
                                    </flux:tooltip>
                                    <flux:tooltip content="Aanpassen">
                                        <a href="{{ route('animals.edit', $animal) }}" wire:navigate class="flex size-[34px] items-center justify-center rounded-lg text-[#bcbcbc] hover:bg-white/5" data-test="edit-animal-{{ $animal->id }}">
                                            <flux:icon.pencil class="size-4" />
                                        </a>
                                    </flux:tooltip>
                                    <flux:tooltip content="Verwijderen">
                                        <button type="button" wire:click="askToDeleteAnimal({{ $animal->id }})" class="flex size-[34px] items-center justify-center rounded-lg text-[#ff9292]" data-test="delete-animal-{{ $animal->id }}">
                                            <flux:icon.trash class="size-4" />
                                        </button>
                                    </flux:tooltip>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <flux:modal name="delete-group" class="max-w-[520px] border border-[#525252] bg-[#272727]">
        @if ($deleteBlocked)
            <div class="space-y-3.5">
                <h2 class="text-[23px] leading-[31px] font-semibold tracking-[-0.65px] text-white">Kan niet verwijderen</h2>
                <p class="text-sm leading-[19px] tracking-[-0.2px] text-[#bcbcbc]">
                    {{ $group->name }} bevat nog {{ $group->animals_count }} {{ $group->animals_count === 1 ? 'dier' : 'dieren' }}. Verwijder eerst de dieren uit deze groep.
                </p>
                <div class="flex justify-end pt-2.5">
                    <flux:modal.close>
                        <button type="button" class="portal-secondary">Sluiten</button>
                    </flux:modal.close>
                </div>
            </div>
        @else
            <div class="space-y-3.5">
                <h2 class="text-[23px] leading-[31px] font-semibold tracking-[-0.65px] text-white">Dierengroep verwijderen</h2>
                <p class="text-sm leading-[19px] tracking-[-0.2px] text-[#bcbcbc]">
                    Weet je zeker dat je {{ $group->name }} wilt verwijderen?
                </p>
                <div class="flex justify-end gap-2 pt-2.5">
                    <flux:modal.close>
                        <button type="button" class="portal-secondary">Annuleren</button>
                    </flux:modal.close>
                    <button type="button" wire:click="deleteGroup" class="portal-danger" data-test="confirm-delete-group">
                        <flux:icon.trash class="size-4" />
                        Bevestigen
                    </button>
                </div>
            </div>
        @endif
    </flux:modal>

    <flux:modal name="delete-animal" class="max-w-[520px] border border-[#525252] bg-[#272727]">
        @if ($animal = $this->deletingAnimal())
            @if ($animalDeleteBlocked)
                <div class="space-y-3.5">
                    <h2 class="text-[23px] leading-[31px] font-semibold tracking-[-0.65px] text-white">Kan niet verwijderen</h2>
                    <p class="text-sm leading-[19px] tracking-[-0.2px] text-[#bcbcbc]">
                        {{ $animal->name }} is de moeder van {{ $animal->offspring_count }} {{ $animal->offspring_count === 1 ? 'dier' : 'dieren' }} en kan daarom niet worden verwijderd. Vul in plaats daarvan een einddatum in, dan blijft het dier zichtbaar in de stamboom als overleden.
                    </p>
                    <div class="flex justify-end gap-2 pt-2.5">
                        <flux:modal.close>
                            <button type="button" class="portal-secondary">Sluiten</button>
                        </flux:modal.close>
                        <a href="{{ route('animals.edit', $animal) }}" wire:navigate class="portal-primary">Einddatum invullen</a>
                    </div>
                </div>
            @else
                <div class="space-y-3.5">
                    <h2 class="text-[23px] leading-[31px] font-semibold tracking-[-0.65px] text-white">Dier verwijderen</h2>
                    <p class="text-sm leading-[19px] tracking-[-0.2px] text-[#bcbcbc]">
                        Weet je zeker dat je {{ $animal->name }} wilt verwijderen?
                    </p>
                    <div class="flex justify-end gap-2 pt-2.5">
                        <flux:modal.close>
                            <button type="button" class="portal-secondary">Annuleren</button>
                        </flux:modal.close>
                        <button type="button" wire:click="deleteAnimal" class="portal-danger" data-test="confirm-delete-animal">
                            <flux:icon.trash class="size-4" />
                            Bevestigen
                        </button>
                    </div>
                </div>
            @endif
        @endif
    </flux:modal>
</div>
