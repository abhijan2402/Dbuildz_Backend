<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DetailedLogsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;
    
    public function __construct($data)
    {
        $this->data = $data;
    }
    
    public function collection()
    {
        return collect($this->data->logs);
    }
    
    public function headings(): array
    {
        return [
            'Type',
            'Date',
            'Site',
            'Details',
            'Quantity/Count',
            'Unit',
            'Amount'
        ];
    }
    
    public function map($log): array
    {
        switch ($log['type']) {
            case 'labor':
                $details = "Masons: {$log['masons']}, Helpers: {$log['helpers']}, Lady Helpers: {$log['lady_helpers']}";
                $quantity = $log['masons'] + $log['helpers'] + $log['lady_helpers'];
                $unit = 'workers';
                $amount = $log['wage'];
                break;
                
            case 'material':
                $details = "{$log['name']} ({$log['category']})";
                $quantity = $log['quantity'];
                $unit = $log['unit'];
                $amount = $log['amount_spent'];
                break;
                
            case 'advance':
                $details = "Advance to {$log['mason_name']}";
                $quantity = 1;
                $unit = 'advance';
                $amount = $log['amount'];
                break;
        }
        
        return [
            ucfirst($log['type']),
            $log['date'],
            $log['site'],
            $details,
            $quantity,
            $unit,
            $amount
        ];
    }
}