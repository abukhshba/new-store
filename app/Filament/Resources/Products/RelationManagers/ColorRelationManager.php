<?php
 
namespace App\Filament\Resources\Products\RelationManagers;
 
class ColorRelationManager extends OptionRelationManager
{
    protected static ?string $title = 'Colors';
 
    protected function getOptionType(): string
    {
        return 'Color';
    }
}
