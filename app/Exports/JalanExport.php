<?php

namespace App\Exports;

use App\Models\JalanKondisi;
use Maatwebsite\Excel\Concerns\FromCollection;

class JalanExport implements FromCollection
{
    public function collection()
    {
        return JalanKondisi::all();
    }
}

