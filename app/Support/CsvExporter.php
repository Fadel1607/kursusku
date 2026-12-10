<?php

namespace App\Support;

use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvExporter
{
    /**
     * Stream rows as a UTF-8 BOM CSV download compatible with Excel.
     *
     * @param  array<int, string>  $headers
     * @param  iterable<int, mixed>  $rows
     * @param  callable(mixed): array<int, scalar|null>  $mapRow
     */
    public static function stream(string $filename, array $headers, iterable $rows, callable $mapRow): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows, $mapRow) {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM agar karakter & format tampil rapi saat dibuka di Microsoft Excel
            // Separator ';' dipakai karena setelan regional Windows/Excel Indonesia menggunakan ';'
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headers, ';');

            foreach ($rows as $row) {
                fputcsv($handle, $mapRow($row), ';');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
