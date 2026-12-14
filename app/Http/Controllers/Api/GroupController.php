<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GroupResource;
use App\Models\Groups;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GroupController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $groups = Groups::query()
            ->with($this->displayRelations())
            ->orderBy('name')
            ->get();

        return GroupResource::collection($groups);
    }

    public function show(Groups $group): GroupResource
    {
        $group->load($this->displayRelations());

        return GroupResource::make($group);
    }

    /**
     * Relations the iPad needs so it can filter the full catalog locally.
     *
     * Group photos are the gallery for the group. Photos of an animal stay on that animal.
     *
     * @return array<string, callable>
     */
    private function displayRelations(): array
    {
        return [
            'animals' => fn ($query) => $query->orderBy('number'),
            'animals.photos' => fn ($query) => $query->orderBy('id'),
            'photos' => fn ($query) => $query->whereNull('animal_id')->orderBy('id'),
        ];
    }
}
