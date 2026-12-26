<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AbsensiExport implements FromCollection, WithHeadings
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        $no = 1;
    
        return collect($this->data)->map(function ($i) use (&$no) {
            return [
                'No'        => $no++,
                'Nama'      => $i->nama,
                'Sekolah'   => $i->asal_sekolah,
                'Keterangan'=> $i->keterangan,
                'Status'    => $i->status,
                'Tanggal'   => $i->tanggal,
                'Waktu'     => $i->waktu,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'Sekolah',
            'Keterangan',
            'Status',
            'Tanggal',
            'Waktu',
        ];
    }
}
