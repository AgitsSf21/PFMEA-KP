<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToArray;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DfmeaExcelImport implements ToArray
{
    /**
     * Parse Excel sheet rows into a PHP array.
     * 
     * @param array $array
     * @return array
     */
    public function array(array $array)
    {
        return $array;
    }
}
