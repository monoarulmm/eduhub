<?php

namespace App\Exports;

use App\Models\GuestExam;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GuestExamExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        // Excel e jey data gulo dekhate chan
        return GuestExam::select('admit_code', 'name', 'phone', 'dept', 'total_fee', 'created_at')->get();
    }

    public function headings(): array
    {
        // Excel er column heading
        return ['Admit Code', 'Name', 'Phone', 'Department', 'Total Fee', 'Date'];
    }
}