<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class WeeklyPayoutsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;
    
    public function __construct($data)
    {
        $this->data = $data;
    }
    
    public function collection()
    {
        return collect($this->data->weekly_breakdown);
    }
    
    public function headings(): array
    {
        return [
            'Week Start',
            'Week End',
            'Total Wages',
            'Total Advances',
            'Net Payout'
        ];
    }
    
    public function map($week): array
    {
        return [
            $week['week_start'],
            $week['week_end'],
            $week['total_wages'],
            $week['total_advances'],
            $week['net_payout']
        ];
    }
}