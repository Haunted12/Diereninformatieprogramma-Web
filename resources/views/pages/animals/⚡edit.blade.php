<?php

use App\Livewire\Concerns\ManagesAnimalForm;
use App\Models\Animal;
use App\Models\Groups;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Dier aanpassen')] class extends Component
{
    use ManagesAnimalForm;

    public bool $editing = true;

    public function mount(Animal $animal): void
    {
        $animal->load('group');
        $this->mountAnimalForm($animal->group, $animal);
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
