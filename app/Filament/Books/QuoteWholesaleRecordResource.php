<?php

namespace App\Filament\Books;

use App\Filament\Books\QuoteWholesaleRecordResource\Pages;
use App\Models\QuoteWholesaleRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QuoteWholesaleRecordResource extends Resource
{
    protected static ?string $model = QuoteWholesaleRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Quote Wholesale';

    protected static ?string $modelLabel = 'Quote Wholesale';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('quote_no')->label('Quote number')->required()->maxLength(180),
                Forms\Components\TextInput::make('prospect_name')->label('Prospect')->required()->maxLength(180),
                Forms\Components\TextInput::make('margin_pct')->label('Margin percent')->numeric(),
                Forms\Components\Textarea::make('pick_note')->label('Pick note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('handler_name')->label('Handler')->required()->maxLength(180),
                Forms\Components\TextInput::make('balance_due')->label('Balance')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('quote_no')->label('Quote number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('prospect_name')->label('Prospect')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('margin_pct')->label('Margin percent')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('pick_note')->label('Pick note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('handler_name')->label('Handler')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('balance_due')->label('Balance')->searchable()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
