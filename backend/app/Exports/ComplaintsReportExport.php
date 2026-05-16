<?php

namespace App\Exports;

use App\Models\Complaint;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ComplaintsReportExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @param  Collection<int, Complaint>  $complaints
     */
    public function __construct(protected Collection $complaints) {}

    public function collection(): Collection
    {
        return $this->complaints;
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'ID',
            'Title',
            'Status',
            'Client',
            'Agent',
            'Category',
            'Created at',
        ];
    }

    /**
     * @param  Complaint  $complaint
     * @return array<int, string|int|null>
     */
    public function map($complaint): array
    {
        return [
            $complaint->id,
            $complaint->title,
            $complaint->status,
            $complaint->client?->name,
            $complaint->agent?->name,
            $complaint->category?->name,
            $complaint->created_at?->format('Y-m-d H:i'),
        ];
    }
}
