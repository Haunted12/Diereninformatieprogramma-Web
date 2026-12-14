<?php

use App\Livewire\Concerns\FlashesPortalToast;
use App\Models\Groups;
use App\Support\PhotoUrl;
use Flux\Flux;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Dierengroepen')] class extends Component
{
    use FlashesPortalToast;

    public ?int $deletingGroupId = null;

    public bool $deleteBlocked = false;

    public function mount(): void
    {
        $this->showRememberedToast();
    }

    /**
     * @return Collection<int, Groups>
     */
    #[Computed]
    public function groups(): Collection
    {
        return Groups::query()
            ->withCount('animals')
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function deletingGroup(): ?Groups
    {
        if ($this->deletingGroupId === null) {
            return null;
        }

        return Groups::query()->withCount('animals')->find($this->deletingGroupId);
    }

    public function askToDeleteGroup(int $groupId): void
    {
        $group = Groups::query()->withCount('animals')->findOrFail($groupId);

        $this->deletingGroupId = $group->id;
        $this->deleteBlocked = $group->animals_count > 0;

        Flux::modal('delete-group')->show();
    }

    public function deleteGroup(): void
    {
        $group = Groups::query()->withCount('animals')->findOrFail($this->deletingGroupId);

        if ($group->animals_count > 0) {
            $this->deleteBlocked = true;

            return;
        }

        $group->delete();

        Flux::modal('delete-group')->close();
        $this->rememberToast('Dierengroep verwijderd');
        $this->redirect(route('groups.index'), navigate: true);
    }

    public function photoUrl(?string $path): ?string
    {
        return PhotoUrl::for($path);
    }

    public function animalCountLabel(int $count): string
    {
        return $count === 1 ? '1 dier' : $count.' dieren';
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex items-center justify-between gap-4">
        <h1 class="text-[36px] leading-none font-semibold tracking-[-0.65px] text-white">Dierengroepen</h1>
        <a href="{{ route('groups.create') }}" wire:navigate class="portal-primary" data-test="add-group">
            <flux:icon.plus class="size-4" />
            Toevoegen
        </a>
    </div>

    @if ($this->groups->isEmpty())
        <div class="portal-panel flex h-[360px] flex-col items-center justify-center gap-[13px]" data-test="groups-empty">
            <flux:icon.folder class="size-[30px] text-[#bcbcbc]" />
            <p class="text-base font-medium text-[#bcbcbc]">Nog geen dierengroepen</p>
            <a href="{{ route('groups.create') }}" wire:navigate class="portal-primary">
                <flux:icon.plus class="size-4" />
                Toevoegen
            </a>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($this->groups as $group)
                <article wire:key="group-{{ $group->id }}" class="portal-panel relative overflow-hidden">
                    <a href="{{ route('groups.show', $group) }}" wire:navigate class="flex flex-col">
                        <div class="flex h-[188px] items-center justify-center overflow-hidden border-b border-[#383838] bg-[#2e2e2e]">
                            @if ($url = $this->photoUrl($group->photo_path))
                                <img src="{{ $url }}" alt="" class="size-full object-cover" />
                            @else
                                <div class="flex flex-col items-center gap-1.5 text-[#bcbcbc]">
                                    <flux:icon.photo class="size-[26px]" />
                                    <span class="text-[13px] font-medium">Foto</span>
                                </div>
                            @endif
                        </div>
                        <div class="flex items-center gap-2.5 py-3 pr-14 pl-[15px]">
                            <div class="min-w-0">
                                <p class="truncate text-base leading-[21px] font-semibold text-white">{{ $group->name }}</p>
                                <p class="text-xs leading-[17px] text-[#bcbcbc]">{{ $this->animalCountLabel($group->animals_count) }}</p>
                            </div>
                        </div>
                    </a>
                    <div class="absolute right-3 bottom-[14px]">
                        <flux:tooltip content="Verwijderen">
                            <button
                                type="button"
                                wire:click="askToDeleteGroup({{ $group->id }})"
                                class="flex size-[34px] items-center justify-center rounded-lg text-[#ff9292]"
                                data-test="delete-group-{{ $group->id }}"
                            >
                                <flux:icon.trash class="size-4" />
                            </button>
                        </flux:tooltip>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    <flux:modal name="delete-group" class="max-w-[520px] border border-[#525252] bg-[#272727]">
        @if ($this->deletingGroup)
            @if ($deleteBlocked)
                <div class="space-y-3.5">
                    <h2 class="text-[23px] leading-[31px] font-semibold tracking-[-0.65px] text-white">Kan niet verwijderen</h2>
                    <p class="text-sm leading-[19px] tracking-[-0.2px] text-[#bcbcbc]">
                        {{ $this->deletingGroup->name }} bevat nog {{ $this->deletingGroup->animals_count }} {{ $this->deletingGroup->animals_count === 1 ? 'dier' : 'dieren' }}. Verwijder eerst de dieren uit deze groep.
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
                        Weet je zeker dat je {{ $this->deletingGroup->name }} wilt verwijderen?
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
        @endif
    </flux:modal>
</div>
