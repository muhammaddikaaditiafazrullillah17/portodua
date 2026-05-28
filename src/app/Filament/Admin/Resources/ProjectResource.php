<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationGroup = 'Portfolio';

    protected static ?string $navigationLabel = 'Projects';

    protected static ?string $modelLabel = 'Project';

    protected static ?string $pluralModelLabel = 'Projects';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Project')
                    ->description('Data utama yang tampil di halaman showcase project.')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Project')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, ?string $state): void {
                                if (filled($state)) {
                                    $set('slug', Str::slug($state));
                                }
                            }),

                        Forms\Components\TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Forms\Components\Textarea::make('short_description')
                            ->label('Deskripsi Singkat')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\RichEditor::make('description')
                            ->label('Deskripsi Detail')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Laporan Awal Project Akhir')
                    ->description('Isi bagian ini khusus untuk project akhir. Data akan tampil dinamis di halaman detail project.')
                    ->schema([
                        Forms\Components\RichEditor::make('problem_analysis')
                            ->label('Analisis Masalah')
                            ->columnSpanFull(),

                        Forms\Components\RichEditor::make('system_requirements')
                            ->label('Kebutuhan Sistem')
                            ->columnSpanFull(),

                        Forms\Components\RichEditor::make('architecture_explanation')
                            ->label('Arsitektur & Tech Stack')
                            ->columnSpanFull(),

                        Forms\Components\RichEditor::make('diagram_description')
                            ->label('Penjelasan Diagram / Flowchart')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('diagram_url')
                            ->label('URL Diagram / ERD / Flowchart')
                            ->url()
                            ->maxLength(255)
                            ->helperText('Isi dengan URL gambar diagram jika ada.'),

                        Forms\Components\TextInput::make('report_file_url')
                            ->label('URL File Laporan PDF')
                            ->url()
                            ->maxLength(255)
                            ->helperText('Isi dengan URL file laporan PDF dari GitHub atau storage jika ada.'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('Tech Stack & Link')
                    ->schema([
                        Forms\Components\TagsInput::make('tech_stack')
                            ->label('Tech Stack')
                            ->placeholder('Laravel')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('repository_url')
                            ->label('Repository URL')
                            ->url()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('demo_url')
                            ->label('Demo URL')
                            ->url()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('thumbnail_url')
                            ->label('Thumbnail URL')
                            ->url()
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Progress Project')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->required()
                            ->options([
                                'planning' => 'Planning',
                                'in_progress' => 'In Progress',
                                'testing' => 'Testing',
                                'completed' => 'Completed',
                            ])
                            ->default('planning'),

                        Forms\Components\TextInput::make('progress_percent')
                            ->label('Progress (%)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->required()
                            ->default(0),

                        Forms\Components\Toggle::make('is_featured')
                            ->label('Tampilkan di Home')
                            ->default(false),

                        Forms\Components\Toggle::make('is_final_project')
                            ->label('Project Akhir')
                            ->default(false),

                        Forms\Components\DatePicker::make('started_at')
                            ->label('Tanggal Mulai'),

                        Forms\Components\DatePicker::make('completed_at')
                            ->label('Tanggal Selesai'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'planning' => 'Planning',
                        'in_progress' => 'In Progress',
                        'testing' => 'Testing',
                        'completed' => 'Completed',
                        default => ucfirst(str_replace('_', ' ', $state)),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'planning' => 'gray',
                        'in_progress' => 'warning',
                        'testing' => 'info',
                        'completed' => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('progress_percent')
                    ->label('Progress')
                    ->suffix('%')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean(),

                Tables\Columns\IconColumn::make('is_final_project')
                    ->label('Project Akhir')
                    ->boolean(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Update')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'planning' => 'Planning',
                        'in_progress' => 'In Progress',
                        'testing' => 'Testing',
                        'completed' => 'Completed',
                    ]),

                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Featured'),

                Tables\Filters\TernaryFilter::make('is_final_project')
                    ->label('Project Akhir'),
            ])
            ->actions([
                Tables\Actions\Action::make('open_frontend')
                    ->label('Lihat Website')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Project $record): string => route('projects.show', $record))
                    ->openUrlInNewTab(),

                Tables\Actions\EditAction::make()
                    ->icon('heroicon-o-pencil-square'),

                Tables\Actions\DeleteAction::make()
                    ->icon('heroicon-o-trash'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->icon('heroicon-o-trash'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}