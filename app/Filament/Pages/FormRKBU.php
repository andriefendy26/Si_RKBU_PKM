<?php

namespace App\Filament\Pages;

use App\Filament\Forms\RKBUFormSchema;
use App\Models\RKBU;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;
use Filament\Support\RawJs;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Blade;
use UnitEnum;

class FormRKBU extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected string $view = 'filament.pages.form-r-k-b-u';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendar;
    protected static string|UnitEnum|null $navigationGroup = 'Transaksi';
    protected static ?string $navigationLabel = 'Form RKBU';
    protected static ?string $title = 'Form RKBU';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'id_tahun_anggaran' => $this->setting->id_tahun_anggaran,
            'tersedia'          => 0,
            'kekurangan'        => 0,
            'total'             => 0,
        ]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        return $data;
    }

    /** Ubah "1.500.000" (hasil mask) jadi angka 1500000 */
    protected static function toNumber(mixed $value): float
    {
        return (float) str_replace(['.', ' '], '', (string) ($value ?? 0));
    }

    /** Hitung ulang kekurangan & total */
    // protected static function hitung(Get $get, Set $set): void
    // {
    //     $tersedia  = (int) ($get('tersedia') ?? 0);
    //     $kebutuhan = (int) ($get('kebutuhan') ?? 0);
    //     $harga     = static::toNumber($get('perkiraan_biaya'));

    //     $kekurangan = max(0, $kebutuhan - $tersedia);

    //     $set('kekurangan', $kekurangan);
    //     $set('total', $kekurangan * $harga);
    // }
    protected static function hitung(Get $get, Set $set): void
    {
        $tersedia  = (int) ($get('tersedia') ?? 0);
        $kebutuhan = (int) ($get('kebutuhan') ?? 0);
        $harga     = (float) ($get('perkiraan_biaya') ?? 0);

        $kekurangan = max(0, $kebutuhan - $tersedia);

        $set('kekurangan', $kekurangan);
        $set('total', $kekurangan * $harga);
    }

    public function form(Schema $schema): Schema
    {
        return RKBUFormSchema::make($schema);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $data = $this->mutateFormDataBeforeCreate($data);

        RKBU::create($data);

        Notification::make()
            ->title('Data RKBU berhasil disimpan')
            ->body('Form sudah dikosongkan, silakan isi data berikutnya.')
            ->success()
            ->send();

        $this->redirect(static::getUrl());
    }
}