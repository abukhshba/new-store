<?php
 
namespace App\Filament\Resources\Products\RelationManagers;
 
class SizeRelationManager extends OptionRelationManager
{
    protected static ?string $title = 'Sizes';
 
    protected function getOptionType(): string
    {
        return 'Size';
    }
}
