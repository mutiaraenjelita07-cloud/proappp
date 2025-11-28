<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Schemas\Schema;

class ArticleForm
{
   public static function schema(Form $form): Form
{
    return $form
        ->schema([
            // isi form di sini (rich editor, upload image, dsb)
        ]);
}

}
