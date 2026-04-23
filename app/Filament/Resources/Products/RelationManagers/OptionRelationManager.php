<?php
 
namespace App\Filament\Resources\Products\RelationManagers;
 
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Illuminate\Database\Eloquent\Builder;
 
abstract class OptionRelationManager extends RelationManager
{
    protected static string $relationship = 'options';
 
    abstract protected function getOptionType(): string;
 
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label($this->getOptionType() . ' Name')
                    ->required(),
                TextInput::make('price_adjustment')
                    ->label('Price Adjustment')
                    ->numeric()
                    ->prefix('EGP')
                    ->default(0),
                // Hidden field to set the type automatically
                TextInput::make('type')
                    ->default($this->getOptionType())
                    ->hidden(),
            ]);
    }
 
    public function table(Table $table): Table
    {
        return $table
            ->heading($this->getOptionType() . 's')
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->label($this->getOptionType() . ' Value')
                    ->searchable(),
                TextColumn::make('price_adjustment')
                    ->money('EGP', divideBy: 100)
                    ->sortable(),
            ])
            ->modifyQueryUsing(fn (Builder $query) => $query->where('type', $this->getOptionType()))
            ->headerActions([
                CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['type'] = $this->getOptionType();
                        return $data;
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
