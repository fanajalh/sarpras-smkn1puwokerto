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
        return $this->rows;
    }

    /**
     * @return list<string>
     */
    public function headings(): array
    {
        return $this->headings;
    }

    public function title(): string
    {
        return substr($this->sheetTitle, 0, 31);
    }
}
