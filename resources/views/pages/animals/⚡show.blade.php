<?php

use App\Livewire\Concerns\FlashesPortalToast;
use App\Models\Animal;
use App\Support\PhotoUrl;
use Flux\Flux;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Dier')] class extends Component
{
    use FlashesPortalToast;

    public Animal $animal;

    public bool $deleteBlocked = false;

    public function mount(Animal $animal): void
    {
        $this->animal = $animal->load(['group', 'mother', 'photos']);
        $this->showRememberedToast();
    }

    /**
     * @return Collection<int, string>
     */
    #[Computed]
    public function gallery(): Collection
    {
        $paths = $this->animal->photos->pluck('photo_path')->filter();

        if ($paths->isEmpty() && filled($this->animal->photo_path)) {
            return collect([$this->animal->photo_path]);
        }

        return $paths->values();
    }

    public function askToDelete(): void
    {
        $this->deleteBlocked = $this->animal->offspring()->exists();

        Flux::modal('delete-animal')->show();
    }

    public function deleteAnimal(): void
    {
        if ($this->animal->offspring()->exists()) {
            $this->deleteBlocked = true;

            return;
        }

        $group = $this->animal->group;
        $this->animal->delete();

        $this->rememberToast('Dier verwijderd');
        $this->redirect(route('groups.show', $group), navigate: true);
    }

    public function photoUrl(?string $path): ?string
    {
        return PhotoUrl::for($path);
    }
}; ?>

<div class="flex flex-col gap-6">
    <a href="{{ route('groups.show', $animal->group) }}" wire:navigate class="w-fit text-sm tracking-[-0.2px] text-[#bcbcbc] hover:text-white">← {{ $animal->group->name }}</a>

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-[36px] leading-none font-semibold tracking-[-0.65px] text-white">{{ $animal->name }}</h1>
            <div class="mt-2 flex items-center gap-2.5">
                <span class="text-sm tracking-[-0.2px] text-white">{{ $animal->number }}</span>
                @if ($animal->isAlive())
                    <span class="inline-flex rounded-md border border-[#335641] bg-[#203a2e] px-2 py-[3px] text-xs font-medium text-[#bcf2ce]">Levend</span>
                @else
                    <span class="inline-flex rounded-md border border-[#525252] bg-[#393939] px-2 py-[3px] text-xs font-medium text-[#e0e0e0]">Overleden</span>
                @endif
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('animals.edit', $animal) }}" wire:navigate class="portal-secondary" data-test="edit-animal">
                <flux:icon.pencil class="size-4" />
                Aanpassen
            </a>
            <button type="button" wire:click="askToDelete" class="portal-danger-text" data-test="delete-animal">
                <flux:icon.trash class="size-4" />
                Verwijderen
            </button>
        </div>
    </div>

    <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,665px)_minmax(0,435px)]">
        <div
            class="flex flex-col gap-3"
            x-data="{ active: 0, photos: @js($this->gallery->map(fn (string $path) => $this->photoUrl($path))->values()) }"
        >
            <div class="flex h-[350px] items-center justify-center overflow-hidden rounded-xl border border-[#383838] bg-[#2e2e2e]">
                <template x-if="photos.length">
                    <img :src="photos[active]" alt="" class="size-full object-cover" />
                </template>
                <template x-if="photos.length === 0">
                    <div class="flex flex-col items-center gap-1.5 text-[#bcbcbc]">
                        <flux:icon.photo class="size-[26px]" />
                        <span class="text-[13px]">Foto</span>
                    </div>
                </template>
            </div>
            <div class="flex gap-2.5 overflow-x-auto" x-show="photos.length > 1">
                <template x-for="(photo, index) in photos" :key="index">
                    <button type="button" class="h-[76px] w-[112px] shrink-0 overflow-hidden rounded-lg border border-[#383838]" @click="active = index">
                        <img :src="photo" alt="" class="size-full object-cover" />
                    </button>
                </template>
            </div>
        </div>

        <section class="portal-panel p-[21px]">
            <h2 class="text-lg font-semibold text-white">Gegevens</h2>
            <dl class="mt-4 divide-y divide-[#383838] text-sm">
                <div class="grid grid-cols-[112px_1fr] gap-3 py-3">
                    <dt class="text-[#bcbcbc]">Dierengroep</dt>
                    <dd class="text-white">{{ $animal->group->name }}</dd>
                </div>
                <div class="grid grid-cols-[112px_1fr] gap-3 py-3">
                    <dt class="text-[#bcbcbc]">Volgnummer</dt>
                    <dd class="text-white">{{ $animal->number }}</dd>
                </div>
                <div class="grid grid-cols-[112px_1fr] gap-3 py-3">
                    <dt class="text-[#bcbcbc]">Beschrijving</dt>
                    <dd class="text-white">{{ $animal->description !== '' ? $animal->description : '—' }}</dd>
                </div>
                <div class="grid grid-cols-[112px_1fr] gap-3 py-3">
                    <dt class="text-[#bcbcbc]">Moeder</dt>
                    <dd class="text-white">{{ $animal->mother?->name ?? '—' }}</dd>
                </div>
                <div class="grid grid-cols-[112px_1fr] gap-3 py-3">
                    <dt class="text-[#bcbcbc]">Einddatum</dt>
                    <dd class="text-white">{{ $animal->end_date?->format('d-m-Y') ?? '—' }}</dd>
                </div>
            </dl>
        </section>
    </div>

    <flux:modal name="delete-animal" class="max-w-[520px] border border-[#525252] bg-[#272727]">
        @if ($deleteBlocked)
            <div class="space-y-3.5">
                <h2 class="text-[23px] leading-[31px] font-semibold tracking-[-0.65px] text-white">Kan niet verwijderen</h2>
                <p class="text-sm leading-[19px] tracking-[-0.2px] text-[#bcbcbc]">
                    {{ $animal->name }} is de moeder van {{ $animal->offspring()->count() }} {{ $animal->offspring()->count() === 1 ? 'dier' : 'dieren' }} en kan daarom niet worden verwijderd. Vul in plaats daarvan een einddatum in, dan blijft het dier zichtbaar in de stamboom als overleden.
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
    </flux:modal>
</div>
