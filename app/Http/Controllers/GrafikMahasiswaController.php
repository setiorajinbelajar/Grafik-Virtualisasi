<?php

namespace App\Http\Controllers;


use App\Models\PerformaMahasiswa;


class GrafikMahasiswaController extends Controller
{


public function index()
{


$dataset = PerformaMahasiswa::all();



$total=$dataset->count();



$lulus=$dataset
->where('tepat_waktu','Ya')
->count();



$tidak=$dataset
->where('tepat_waktu','Tidak')
->count();



return view('eda',
compact(
'dataset',
'total',
'lulus',
'tidak'
));


}


}