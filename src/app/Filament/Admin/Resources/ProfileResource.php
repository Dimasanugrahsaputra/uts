<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ProfileResource\Pages;
use App\Models\Profile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProfileResource extends Resource
{
    protected static ?string $model = Profile::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    protected static ?string $navigationGroup = 'Portfolio';

    protected static ?string $navigationLabel = 'Profile';

    protected static ?string $modelLabel = 'Profile';

    protected static ?string $pluralModelLabel = 'Profiles';

    protected static ?string $recordTitleAttribute = 'full_name';

    protected static ?int $navigationSort = 1;

    /**
     * Saat menu Profile diklik, langsung buka halaman edit.
     */
    public static function getNavigationUrl(): string
    {
        $profile = Profile::query()->first();

        if ($profile) {
            return static::getUrl('edit', [
                'record' => $profile,
            ]);
        }

        return static::getUrl('create');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Identitas Profil')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('logo_text')
                            ->label('Logo Text')
                            ->placeholder('DA')
                            ->maxLength(10),

                        Forms\Components\TextInput::make('full_name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('display_name')
                            ->label('Nama Tampilan')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('role')
                            ->label('Role')
                            ->placeholder('Mahasiswa')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('headline')
                            ->label('Headline')
                            ->placeholder('Membangun aplikasi web')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('avatar_path')
                            ->label('Foto Profil')
                            ->helperText(
                                'Foto ini akan ditampilkan pada homepage.'
                            )
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '1:1',
                                '4:5',
                            ])
                            ->disk('public')
                            ->directory('profiles')
                            ->visibility('public')
                            ->acceptedFileTypes([
                                'image/jpeg',
                                'image/png',
                                'image/webp',
                            ])
                            ->maxSize(2048)
                            ->imagePreviewHeight('350')
                            ->panelAspectRatio('3:1')
                            ->panelLayout('integrated')
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Bio dan About')
                    ->schema([
                        Forms\Components\Textarea::make('short_bio')
                            ->label('Bio Singkat')
                            ->rows(4)
                            ->required()
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('about')
                            ->label('About')
                            ->rows(8)
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make(
                    'Kontak dan Sosial Media'
                )
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->prefixIcon('heroicon-m-envelope')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('phone')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->prefixIcon('heroicon-m-phone')
                            ->maxLength(30),

                        Forms\Components\TextInput::make('location')
                            ->label('Lokasi')
                            ->prefixIcon('heroicon-m-map-pin')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('github_url')
                            ->label('GitHub')
                            ->url()
                            ->prefixIcon('heroicon-m-link')
                            ->placeholder(
                                'https://github.com/username'
                            )
                            ->maxLength(255),

                        Forms\Components\TextInput::make('instagram_url')
                            ->label('Instagram')
                            ->url()
                            ->prefixIcon('heroicon-m-link')
                            ->placeholder(
                                'https://instagram.com/username'
                            )
                            ->maxLength(255),

                        Forms\Components\TextInput::make('linkedin_url')
                            ->label('LinkedIn')
                            ->url()
                            ->prefixIcon('heroicon-m-link')
                            ->placeholder(
                                'https://linkedin.com/in/username'
                            )
                            ->maxLength(255),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('avatar_path')
                    ->label('Foto')
                    ->disk('public')
                    ->circular()
                    ->size(60),

                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('display_name')
                    ->label('Nama Tampilan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('role')
                    ->label('Role')
                    ->badge(),

                Tables\Columns\TextColumn::make('headline')
                    ->label('Headline')
                    ->limit(50),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function canCreate(): bool
    {
        return ! Profile::query()->exists();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProfiles::route('/'),
            'create' => Pages\CreateProfile::route('/create'),
            'edit' => Pages\EditProfile::route('/{record}/edit'),
        ];
    }
}