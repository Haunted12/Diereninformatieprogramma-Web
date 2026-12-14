<?php

namespace App\Livewire\Concerns;

use App\Models\Animal;
use App\Models\Groups;
use App\Models\Photo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

trait ManagesAnimalForm
{
    use FlashesPortalToast;
    use WithFileUploads;

    public int $groupId = 0;

    public string $number = '';

    public string $name = '';

    public string $description = '';

    public string $motherId = '';

    public string $endDate = '';

    public ?int $animalId = null;

    /** @var array<int, TemporaryUploadedFile> */
    public array $photos = [];

    /** @var array<int, int> */
    public array $removedPhotoIds = [];

    public function mountAnimalForm(Groups $group, ?Animal $animal = null): void
    {
        $this->groupId = $group->id;

        if ($animal === null) {
            return;
        }

        $this->animalId = $animal->id;
        $this->groupId = $animal->group_id;
        $this->number = (string) $animal->number;
        $this->name = $animal->name;
        $this->description = $animal->description;
        $this->motherId = $animal->mother_id === null ? '' : (string) $animal->mother_id;
        $this->endDate = $animal->end_date?->format('Y-m-d') ?? '';
    }

    public function updatedGroupId(): void
    {
        $this->motherId = '';
    }

    public function removePhoto(int $photoId): void
    {
        $this->removedPhotoIds[] = $photoId;
    }

    public function saveAnimal(): void
    {
        $animal = $this->animalId === null ? null : Animal::query()->findOrFail($this->animalId);
        $keptPhotos = $this->keptPhotos();
        $hasLegacyPhoto = $animal !== null
            && filled($animal->photo_path)
            && $animal->photos()->doesntExist();
        $keepsAPhoto = $keptPhotos->isNotEmpty() || $hasLegacyPhoto || $this->photos !== [];

        $this->withValidator(function ($validator) use ($animal): void {
            $validator->after(function ($validator) use ($animal): void {
                if ($validator->errors()->has('groupId') || $this->groupId === 0) {
                    return;
                }

                $motherId = $this->motherId === '' ? null : (int) $this->motherId;
                $message = Animal::motherAssignmentMessage($motherId, $this->groupId, $animal?->id);

                if ($message !== null) {
                    $validator->errors()->add('motherId', $message);
                }
            });
        });

        $validated = $this->validate([
            'groupId' => ['required', 'integer', Rule::exists('groups', 'id')],
            'number' => ['required', 'integer', 'min:1'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:250'],
            'endDate' => ['nullable', Rule::when(filled($this->endDate), ['date'])],
            'photos' => array_values(array_filter([
                'array',
                $keepsAPhoto ? null : 'required',
                $keepsAPhoto ? null : 'min:1',
            ])),
            'photos.*' => ['image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ], [
            'required' => 'Dit veld is verplicht.',
            'photos.required' => 'Voeg minimaal één foto toe.',
            'photos.min' => 'Voeg minimaal één foto toe.',
            'photos.*.image' => 'De foto moet JPG of PNG zijn en maximaal 5 MB.',
            'photos.*.mimes' => 'De foto moet JPG of PNG zijn en maximaal 5 MB.',
            'photos.*.max' => 'De foto moet JPG of PNG zijn en maximaal 5 MB.',
            'description.max' => 'De beschrijving mag maximaal 250 tekens zijn.',
        ]);

        $motherId = $this->motherId === '' ? null : (int) $this->motherId;

        $legacyPath = $hasLegacyPhoto && $animal !== null && filled($animal->photo_path)
            ? $animal->photo_path
            : null;

        $storedPaths = [];

        foreach ($this->photos as $upload) {
            $storedPaths[] = $upload->store('photos', 'public');
        }

        $attributes = [
            'group_id' => (int) $validated['groupId'],
            'name' => $validated['name'],
            'number' => (int) $validated['number'],
            'description' => $validated['description'] ?? '',
            'mother_id' => $motherId,
            'end_date' => $validated['endDate'] === null || $validated['endDate'] === '' ? null : $validated['endDate'],
        ];

        if ($animal === null) {
            $attributes['photo_path'] = $storedPaths[0];
            $animal = Animal::query()->create($attributes);
        } else {
            if ($storedPaths !== []) {
                $attributes['photo_path'] = $storedPaths[0];
            }

            $animal->update($attributes);
            $this->deleteRemovedPhotos($animal);
        }

        if (is_string($legacyPath) && $legacyPath !== '') {
            $animal->photos()->create([
                'group_id' => $animal->group_id,
                'photo_path' => $legacyPath,
            ]);
        }

        foreach ($storedPaths as $path) {
            $animal->photos()->create([
                'group_id' => $animal->group_id,
                'photo_path' => $path,
            ]);
        }

        $firstPhoto = $animal->photos()->orderBy('id')->value('photo_path');

        if (is_string($firstPhoto) && $firstPhoto !== '') {
            $animal->update(['photo_path' => $firstPhoto]);
        }

        $this->rememberToast('Dier opgeslagen');
        $this->redirect(route('animals.show', $animal), navigate: true);
    }

    /**
     * @return Collection<int, Photo>
     */
    public function keptPhotos(): Collection
    {
        if ($this->animalId === null) {
            return collect();
        }

        return Photo::query()
            ->where('animal_id', $this->animalId)
            ->when($this->removedPhotoIds !== [], fn ($query) => $query->whereNotIn('id', $this->removedPhotoIds))
            ->orderBy('id')
            ->get();
    }

    /**
     * @return Collection<int, Animal>
     */
    public function motherChoices(): Collection
    {
        return Animal::query()
            ->where('group_id', $this->groupId)
            ->when($this->animalId !== null, fn ($query) => $query->whereKeyNot($this->animalId))
            ->orderBy('number')
            ->get();
    }

    public function selectedGroup(): Groups
    {
        return Groups::query()->findOrFail($this->groupId);
    }

    private function deleteRemovedPhotos(Animal $animal): void
    {
        if ($this->removedPhotoIds === []) {
            return;
        }

        $photos = Photo::query()
            ->where('animal_id', $animal->id)
            ->whereIn('id', $this->removedPhotoIds)
            ->get();

        foreach ($photos as $photo) {
            if (is_string($photo->photo_path)) {
                Storage::disk('public')->delete($photo->photo_path);
            }

            $photo->delete();
        }
    }
}
