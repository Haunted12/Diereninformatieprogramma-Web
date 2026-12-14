<?php

use App\Models\Animal;
use App\Models\Groups;
use App\Models\Pageview;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

new #[Title('Statistieken')] class extends Component
{
    #[Url]
    public string $view = 'animal';

    #[Url]
    public string $groupId = '';

    #[Url]
    public string $period = 'all';

    public function mount(): void
    {
        if (! in_array($this->view, ['animal', 'page'], true)) {
            $this->view = 'animal';
        }

        if (! in_array($this->period, ['all', '7', '30', '365'], true)) {
            $this->period = 'all';
        }
    }

    /**
     * @return Collection<int, Groups>
     */
    #[Computed]
    public function groups(): Collection
    {
        return Groups::query()->orderBy('name')->get();
    }

    /**
     * @return Collection<int, object>
     */
    #[Computed]
    public function rows(): Collection
    {
        $query = Pageview::query()
            ->when($this->groupId !== '', fn ($builder) => $builder->where('group_id', $this->groupId))
            ->when($this->period !== 'all', fn ($builder) => $builder->where('viewed_at', '>=', now()->subDays((int) $this->period)));

        if ($this->view === 'page') {
            $rows = $query
                ->selectRaw('page, group_id, animal_id, count(*) as views')
                ->groupBy('page', 'group_id', 'animal_id')
                ->orderByDesc('views')
                ->get();
        } else {
            $rows = $query
                ->where('page', Pageview::PageAnimal)
                ->selectRaw('animal_id, group_id, count(*) as views')
                ->groupBy('animal_id', 'group_id')
                ->orderByDesc('views')
                ->get();
        }

        $animals = Animal::query()->whereIn('id', $rows->pluck('animal_id')->filter())->get()->keyBy('id');
        $groups = Groups::query()->whereIn('id', $rows->pluck('group_id')->filter())->get()->keyBy('id');

        return $rows->map(function (object $row) use ($animals, $groups): object {
            $animal = $animals->get($row->animal_id);
            $group = $groups->get($row->group_id);

            $row->animal_name = $animal?->name ?? '—';
            $row->group_name = $group?->name ?? '—';
            $row->subject_name = ($row->page ?? '') === Pageview::PageAnimal
                ? $row->animal_name
                : $row->group_name;

            return $row;
        });
    }
}; ?>

<div class="flex flex-col gap-6">
    <h1 class="text-[36px] leading-none font-semibold tracking-[-0.65px] text-white">Statistieken</h1>

    <div class="grid max-w-[760px] gap-3 sm:grid-cols-3">
        <div class="flex flex-col gap-1">
            <label for="stats-view" class="text-[13px] leading-[18px] font-medium text-white">Toon</label>
            <select id="stats-view" wire:model.live="view" class="portal-input" data-test="stats-view">
                <option value="animal">Per dier</option>
                <option value="page">Per pagina</option>
            </select>
        </div>
        <div class="flex flex-col gap-1">
            <label for="stats-group" class="text-[13px] leading-[18px] font-medium text-white">Dierengroep</label>
            <select id="stats-group" wire:model.live="groupId" class="portal-input" data-test="stats-group">
                <option value="">Alle dierengroepen</option>
                @foreach ($this->groups as $group)
                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex flex-col gap-1">
            <label for="stats-period" class="text-[13px] leading-[18px] font-medium text-white">Periode</label>
            <select id="stats-period" wire:model.live="period" class="portal-input" data-test="stats-period">
                <option value="all">Alles</option>
                <option value="7">Laatste 7 dagen</option>
                <option value="30">Laatste 30 dagen</option>
                <option value="365">Laatste jaar</option>
            </select>
        </div>
    </div>

    @if ($this->rows->isEmpty())
        <div class="portal-panel flex h-[360px] flex-col items-center justify-center gap-[13px]" data-test="stats-empty">
            <flux:icon.chart-bar class="size-[30px] text-[#bcbcbc]" />
            <p class="text-base font-medium text-[#bcbcbc]">Nog geen statistieken voor deze keuze</p>
        </div>
    @else
        <div class="portal-panel overflow-x-auto">
            <table class="w-full min-w-[640px] text-left">
                <thead class="text-[13px] leading-[18px] text-[#bcbcbc]">
                    <tr class="border-b border-[#383838]">
                        @if ($view === 'page')
                            <th class="px-4 py-3 font-normal">Pagina</th>
                            <th class="px-4 py-3 font-normal">Dierengroep of dier</th>
                        @else
                            <th class="px-4 py-3 font-normal">Dier</th>
                            <th class="px-4 py-3 font-normal">Dierengroep</th>
                        @endif
                        <th class="px-4 py-3 font-normal">Aantal weergaven</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($this->rows as $row)
                        <tr class="border-b border-[#383838] last:border-b-0">
                            @if ($view === 'page')
                                <td class="px-4 py-4 text-sm text-white">{{ $row->page }}</td>
                                <td class="px-4 py-4 text-sm text-white">{{ $row->subject_name }}</td>
                            @else
                                <td class="px-4 py-4 text-sm text-white">{{ $row->animal_name }}</td>
                                <td class="px-4 py-4 text-sm text-white">{{ $row->group_name }}</td>
                            @endif
                            <td class="px-4 py-4 text-sm text-white">{{ $row->views }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
