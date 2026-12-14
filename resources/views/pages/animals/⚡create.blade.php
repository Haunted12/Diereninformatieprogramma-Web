<?php

use App\Livewire\Concerns\ManagesAnimalForm;
use App\Models\Groups;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Dier toevoegen')] class extends Component
{
    use ManagesAnimalForm;

    public bool $editing = false;

    public function mount(Groups $group): void
    {
        $this->mountAnimalForm($group);
        $this->showRememberedToast();
    }

    /**
     * @return Collection<int, Groups>
     */
    #[Computed]
    public function groups(): Collection
    {
        return Groups::query()->orderBy('name')->get();
    }
}; ?>

@include('pages.animals.partials.form')
