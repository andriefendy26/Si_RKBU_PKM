<?php

namespace App\Livewire;

use App\Filament\Forms\RKBUFormSchema;
use App\Models\RKBU;
use App\Models\RKBUFormSetting;
use Filament\Notifications\Notification;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class PublicFormRKBU extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    public ?array $data = [];
    public RKBUFormSetting $setting;
    public bool $terkirim = false;

    public function mount(string $slug): void
    {
        $this->setting = RKBUFormSetting::where('slug', $slug)->firstOrFail();

        abort_unless($this->setting->is_public, 404);
        abort_if($this->setting->opens_at?->isFuture(), 403, 'Form belum dibuka.');
        abort_if($this->setting->closes_at?->isPast(), 403, 'Form sudah ditutup.');

        $this->form->fill();
    }

    public function isiLagi(): void
    {
        $this->terkirim = false;
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return RKBUFormSchema::make($schema, publik: true);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $data['user_id'] = null;

        RKBU::create($data);

        $this->terkirim = true;
    }

    public function render()
    {
        return view('livewire.public-form-rkbu');
    }
}