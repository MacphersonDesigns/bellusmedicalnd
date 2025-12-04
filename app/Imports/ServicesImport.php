<?php
namespace App\Imports;

use App\Models\Service;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ServicesImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Clean up the row data to ensure only necessary keys are included
        $row = array_filter($row, function ($value, $key) {
            return in_array($key, ['service_name', 'description']); // Only keep the necessary columns
        }, ARRAY_FILTER_USE_BOTH);
    
    
        return Service::create([
            'name' => $row['service_name'], 
            'description' => $row['description'],
        ]);
    }
}