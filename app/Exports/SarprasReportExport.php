<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class SarprasReportExport implements FromCollection, ShouldAutoSize, WithHeadings, WithTitle
{
    /**
     * @param  Collection<int, array<int, string|int|float>>  $rows
     * @param  list<string>  $headings
     */
    public function __construct(
        private readonly Collection $rows,
        private readonly array $headings,
        private readonly string $sheetTitle = 'Laporan E-Sarpras',
    ) {}

    public function collection(): Collection
    {
        return $this->rows->map(fn (array $row): array => array_map(
            fn (mixed $cell): mixed => $this->sanitizeFormulaCell($cell),
            $row,
        ));
    }

    /**
     * @return list<string>
     */
    public function headings(): array
    {
        return array_map(
            fn (string $heading): string => (string) $this->sanitizeFormulaCell($heading),
            $this->headings,
        );
    }

    public function title(): string
    {
        $cleanTitle = preg_replace('/[\\\\\/\?\*\[\]:]/', '-', $this->sheetTitle) ?: 'Laporan E-Sarpras';

        return substr($cleanTitle, 0, 31);
    }

    /**
     * Neutralize spreadsheet formula injection (CSV/DDE) for untrusted text cells.
     */
    private function sanitizeFormulaCell(mixed $value): mixed
    {
        if (! is_string($value) || $value === '' || $value === '-') {
            return $value;
        }

        if (preg_match('/^[\t\r\n]*[=+@]|^[\t\r\n]*-(?!$)/', $value) === 1) {
            return "'".$value;
        }

        return $value;
    }
}
