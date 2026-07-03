<?php

namespace App\Livewire\Owner;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\ImageManager;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.dashboard')]
class PropertyGallery extends Component
{
    use WithFileUploads;

    public Property $property;

    /** @var array<\Livewire\Features\SupportFileUploads\TemporaryUploadedFile> */
    public array $photos = [];

    public function mount(Property $property): void
    {
        $this->authorize('update', $property);

        $this->property = $property;
    }

    public function upload(): void
    {
        $this->validate([
            'photos.*' => ['image', 'max:5120'],
        ]);

        $manager = new ImageManager(new GdDriver);

        $nextPosition = (int) $this->property->images()->max('position') + 1;
        $hasMain = $this->property->images()->where('is_main', true)->exists();

        foreach ($this->photos as $index => $photo) {
            $filename = 'properties/'.$this->property->id.'/'.uniqid().'.jpg';

            $encoded = $manager->decodePath($photo->getRealPath())->scaleDown(1600)->encode(new JpegEncoder(quality: 85));
            Storage::disk('public')->put($filename, (string) $encoded);

            $this->property->images()->create([
                'path' => $filename,
                'is_main' => ! $hasMain && $index === 0,
                'position' => $nextPosition + $index,
            ]);
        }

        $this->photos = [];
    }

    public function setMain(PropertyImage $image): void
    {
        $this->authorize('update', $this->property);

        $this->property->images()->update(['is_main' => false]);
        $image->update(['is_main' => true]);
    }

    public function delete(PropertyImage $image): void
    {
        $this->authorize('update', $this->property);

        Storage::disk('public')->delete($image->path);
        $image->delete();
    }

    public function render()
    {
        return view('livewire.owner.property-gallery', [
            'images' => $this->property->images()->get(),
        ]);
    }
}
