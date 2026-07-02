<?php

namespace App\Filament\Resources\ShortLinkResource\Pages;

use App\Filament\Resources\ShortLinkResource;
use Filament\Actions;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewShortLink extends ViewRecord
{
    protected static string $resource = ShortLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Информация о ссылке')
                    ->schema([
                        TextEntry::make('original_url')
                            ->label('Оригинальный URL')
                            ->copyable(),
                        TextEntry::make('short_url')
                            ->label('Короткая ссылка')
                            ->copyable(),
                        TextEntry::make('clicks_count')
                            ->label('Всего переходов')
                            ->state(fn ($record) => $record->clicks()->count()),
                        TextEntry::make('created_at')
                            ->label('Создана')
                            ->dateTime('d.m.Y H:i'),
                    ])
                    ->columns(2),
            ]);
    }
}
