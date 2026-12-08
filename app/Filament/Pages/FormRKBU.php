<?php

namespace App\Filament\Pages;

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
            'id_tahun_anggaran' => session('tahun_anggaran_id'),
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
        return $schema
            ->components([
                Wizard::make([

                    // ── Langkah 1: Lokasi & Periode ────────────────────
                    Step::make('Lokasi & Periode')
                        ->icon(Heroicon::OutlinedMapPin)
                        ->description('Ruangan dan tahun anggaran')
                        ->schema([
                            Grid::make(2)->schema([
                                Select::make('ruangan_id')
                                    ->label('Ruangan')
                                    ->relationship(name: 'ruangan', titleAttribute: 'nama_ruangan')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->prefixIcon(Heroicon::OutlinedBuildingOffice2)
                                    ->helperText('Ruangan yang mengajukan kebutuhan barang.'),

                                Select::make('id_tahun_anggaran')
                                    ->label('Tahun Anggaran')
                                    ->relationship(name: 'tahunAnggaran', titleAttribute: 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->prefixIcon(Heroicon::OutlinedCalendarDays)
                                    ->helperText('Terisi otomatis sesuai tahun anggaran aktif.'),
                            ]),
                        ]),

                    // ── Langkah 2: Informasi Barang ────────────────────
                    Step::make('Informasi Barang')
                        ->icon(Heroicon::OutlinedCube)
                        ->description('Nama, satuan, dan kondisi')
                        ->schema([
                            Grid::make(2)->schema([
                                TextInput::make('nama_barang')
                                    ->label('Nama Barang')
                                    ->placeholder('Contoh: Kursi Kantor')
                                    ->required()
                                    ->maxLength(255)
                                    ->prefixIcon(Heroicon::OutlinedTag)
                                    ->columnSpanFull(),

                                Select::make('satuan')
                                    ->label('Satuan')
                                    ->options([
                                        'unit' => 'Unit', 'buah' => 'Buah', 'set' => 'Set',
                                        'paket' => 'Paket', 'box' => 'Box', 'dus' => 'Dus',
                                        'rim' => 'Rim', 'lembar' => 'Lembar', 'buku' => 'Buku',
                                        'botol' => 'Botol', 'tube' => 'Tube', 'vial' => 'Vial',
                                        'ampul' => 'Ampul', 'strip' => 'Strip', 'tablet' => 'Tablet',
                                        'kapsul' => 'Kapsul', 'sachet' => 'Sachet', 'roll' => 'Roll',
                                        'meter' => 'Meter', 'liter' => 'Liter', 'kg' => 'Kg',
                                        'gram' => 'Gram', 'pasang' => 'Pasang', 'orang' => 'Orang',
                                        'kali' => 'Kali',
                                    ])
                                    ->searchable()
                                    ->required()
                                    ->placeholder('Pilih satuan')
                                    ->live()
                                    ->columnSpanFull(),

                                ToggleButtons::make('kondisi')
                                    ->label('Kondisi Barang yang Tersedia')
                                    ->options([
                                        'B'  => 'Baik',
                                        'RR' => 'Rusak Ringan',
                                        'RB' => 'Rusak Berat',
                                    ])
                                    ->colors([
                                        'B'  => 'success',
                                        'RR' => 'warning',
                                        'RB' => 'danger',
                                    ])
                                    ->icons([
                                        'B'  => Heroicon::OutlinedCheckCircle,
                                        'RR' => Heroicon::OutlinedExclamationTriangle,
                                        'RB' => Heroicon::OutlinedXCircle,
                                    ])
                                    ->inline()
                                    ->columnSpanFull(),
                            ]),
                        ]),

                    // ── Langkah 3: Kuantitas ───────────────────────────
                    Step::make('Kuantitas')
                        ->icon(Heroicon::OutlinedCalculator)
                        ->description('Tersedia, dibutuhkan, kekurangan')
                        ->schema([
                            Grid::make(3)->schema([
                                TextInput::make('tersedia')
                                    ->label('Jumlah Tersedia')
                                    ->integer()
                                    ->minValue(0)
                                    ->default(0)
                                    ->required()
                                    ->suffix(fn (Get $get) => $get('satuan') ?: 'unit')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Get $get, Set $set) => static::hitung($get, $set))
                                    ->helperText('Isi 0 jika belum ada.'),

                                TextInput::make('kebutuhan')
                                    ->label('Jumlah Dibutuhkan')
                                    ->integer()
                                    ->minValue(1)
                                    ->required()
                                    ->suffix(fn (Get $get) => $get('satuan') ?: 'unit')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Get $get, Set $set) => static::hitung($get, $set)),

                                TextInput::make('kekurangan')
                                    ->label('Kekurangan (otomatis)')
                                    ->integer()
                                    ->readOnly()
                                    ->dehydrated()
                                    ->suffix(fn (Get $get) => $get('satuan') ?: 'unit')
                                    ->helperText('Dibutuhkan − Tersedia.'),
                            ]),
                        ]),

                    // ── Langkah 4: Biaya ───────────────────────────────
                    Step::make('Biaya')
                        ->icon(Heroicon::OutlinedBanknotes)
                        ->description('Estimasi harga')
                        ->columns(2)
                        ->schema([
                            TextInput::make('perkiraan_biaya')
                                ->label('Perkiraan Biaya (per unit)')
                                ->numeric()
                                ->prefix('Rp')
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn (Get $get, Set $set) => static::hitung($get, $set)),

                            TextInput::make('total')
                                ->label('Total Biaya')
                                ->numeric()
                                ->prefix('Rp')
                                ->minValue(0)
                                ->readOnly()
                                ->dehydrated()
                                ->required(),
                        ]),

                    // ── Langkah 5: Analisa, Lampiran & Ringkasan ───────
                    Step::make('Analisa & Lampiran')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->description('Alasan, foto, dan cek ulang')
                        ->schema([
                            Textarea::make('analisa')
                                ->label('Analisa Kebutuhan')
                                ->placeholder('Jelaskan alasan kebutuhan barang ini secara singkat...')
                                ->rows(4)
                                ->required()
                                ->columnSpanFull(),

                            FileUpload::make('file_path')
                                ->label('Foto Barang yang Tersedia (opsional)')
                                ->directory('rkbu-files')
                                ->maxSize(10240)
                                ->acceptedFileTypes(['application/pdf', 'image/*'])
                                ->imagePreviewHeight('150')
                                ->helperText('PDF atau gambar, maksimal 10 MB.')
                                ->columnSpanFull(),

                            Section::make('Ringkasan Pengajuan')
                                ->description('Periksa kembali sebelum menyimpan.')
                                ->icon(Heroicon::OutlinedClipboardDocumentCheck)
                                ->compact()
                                ->schema([
                                    Grid::make(3)->schema([
                                        TextEntry::make('r_barang')
                                            ->label('Barang')
                                            ->state(fn (Get $get) => $get('nama_barang') ?: '-'),
                                        TextEntry::make('r_kekurangan')
                                            ->label('Kekurangan')
                                            ->state(fn (Get $get) => ($get('kekurangan') ?? 0) . ' ' . ($get('satuan') ?? ''))
                                            ->badge()
                                            ->color('warning'),
                                        TextEntry::make('r_total')
                                            ->label('Total Biaya')
                                            ->state(fn (Get $get) => 'Rp ' . number_format((float) ($get('total') ?? 0), 0, ',', '.'))
                                            ->badge()
                                            ->color('success'),
                                    ]),
                                ])
                                ->columnSpanFull(),
                        ]),
                ])
                    ->submitAction(new HtmlString(Blade::render(<<<'BLADE'
                        <x-filament::button type="submit" icon="heroicon-o-check" color="success">
                            Simpan RKBU
                        </x-filament::button>
                    BLADE)))
                    ->persistStepInQueryString()
                    ->columnSpanFull(),
            ])
            ->statePath('data')
            ->model(RKBU::class);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $data = $this->mutateFormDataBeforeCreate($data);

        RKBU::create($data);

        Notification::make()
            ->title('Data RKBU berhasil disimpan')
            ->success()
            ->send();

        $this->mount();
    }
}