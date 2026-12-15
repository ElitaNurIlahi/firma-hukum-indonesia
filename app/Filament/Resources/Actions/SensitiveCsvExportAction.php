<?php

namespace App\Filament\Resources\Actions;

use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SensitiveCsvExportAction
{
    /**
     * @param  class-string<Model>  $modelClass
     * @param  list<string>  $columns
     */
    public static function make(
        string $permission,
        string $filename,
        string $modelClass,
        array $columns,
    ): Action {
        return Action::make('exportSensitiveCsv')
            ->label('Export CSV')
            ->icon('heroicon-o-arrow-down-tray')
            ->color('gray')
            ->visible(fn (): bool => auth()->user()?->can($permission) ?? false)
            ->authorize(fn (): bool => auth()->user()?->can($permission) ?? false)
            ->action(fn (): StreamedResponse => response()->streamDownload(
                function () use ($modelClass, $columns): void {
                    $output = fopen('php://output', 'w');
                    if ($output === false) {
                        throw new \RuntimeException('Unable to open the CSV output stream.');
                    }

                    fputcsv($output, $columns, ',', '"', '');

                    $modelClass::query()
                        ->select(array_merge(['id'], $columns))
                        ->orderBy('id')
                        ->chunkById(500, function ($records) use ($output, $columns): void {
                            foreach ($records as $record) {
                                $values = array_map(
                                    fn (string $column): string => self::safeSpreadsheetValue($record->getAttribute($column)),
                                    $columns,
                                );
                                fputcsv($output, $values, ',', '"', '');
                            }
                        });

                    fclose($output);
                },
                $filename,
                ['Content-Type' => 'text/csv; charset=UTF-8'],
            ));
    }

    private static function safeSpreadsheetValue(mixed $value): string
    {
        if ($value instanceof \DateTimeInterface) {
            $value = $value->format(DATE_ATOM);
        } elseif (is_array($value)) {
            $value = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        $value = (string) $value;
        if (preg_match('/^\s*[=+\-@]/', $value) === 1) {
            return "'".$value;
        }

        return $value;
    }
}
