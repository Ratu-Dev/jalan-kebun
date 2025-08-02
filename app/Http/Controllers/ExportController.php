<?php

namespace App\Http\Controllers;

use App\Exports\JalanExport;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function export()
    {
        return Excel::download(new JalanExport, 'data_jalan.xlsx');
    }
}
