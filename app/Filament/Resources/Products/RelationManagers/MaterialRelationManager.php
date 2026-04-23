<?php
 
namespace App\Filament\Resources\Products\RelationManagers;
 
class MaterialRelationManager extends OptionRelationManager
{
    protected static ?string $title = 'Materials';
 
    protected function getOptionType(): string
    {
        return 'Material';
    }
}
