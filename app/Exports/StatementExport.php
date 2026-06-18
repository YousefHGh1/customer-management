<?php

namespace App\Exports;

use App\Models\Customer;
use App\Services\StatementService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StatementExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected Customer $customer,
        protected ?string $from = null,
        protected ?string $to = null,
    ) {}

    public function collection(): Collection
    {
        $statement = StatementService::build($this->customer, $this->from, $this->to);

        return $statement['rows']->map(function ($row) {
            return [
                'التاريخ' => optional($row['date'])->format('Y-m-d'),
                'نوع الحركة' => $row['type_label'],
                'التفاصيل' => $row['details'],
                'مدين (دين)' => $row['debit'] ?: '',
                'دائن (دفعة)' => $row['credit'] ?: '',
                'الرصيد' => $row['balance'],
                'بواسطة' => $row['user'],
            ];
        });
    }

    public function headings(): array
    {
        return ['التاريخ', 'نوع الحركة', 'التفاصيل', 'مدين (دين)', 'دائن (دفعة)', 'الرصيد', 'بواسطة'];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
