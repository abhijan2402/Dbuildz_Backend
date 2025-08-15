<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MaterialCostsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;
    
    public function __construct($data)
    {
        $this->data = $data;
    }
    
    public function collection()
    {
        $items = collect();
        
        foreach ($this->data->categories as $category) {
            foreach ($category['items'] as $item) {
                $items->push([
                    'category' => $category['category_name'],
                    'date' => $item->date_added,
                    'site' => $item->site->site_name,
                    'name' => $item->material_name,
                    'quantity' => $item->quantity,
                    'unit' => $item->unit,
                    'amount' => $item->amount_spent
                ]);
            }
        }
        
        return $items;
    }
    
    public function headings(): array
    {
        return [
            'Category',
            'Date',
            'Site',
            'Material Name',
            'Quantity',
            'Unit',
            'Amount Spent'
        ];
    }
    
    public function map($item): array
    {
        return [
            $item['category'],
            $item['date'],
            $item['site'],
            $item['name'],
            $item['quantity'],
            $item['unit'],
            $item['amount']
        ];
    }
}