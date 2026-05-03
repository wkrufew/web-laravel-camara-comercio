<?php

namespace App\Http\Controllers;

use App\Exports\SurveysExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ImportacionController extends Controller
{
    public function index() 
    {
        return view('importacion.index');
    }

    public function export(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'required|date',
            //'fecha_fin' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ]);

        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');


        //guardar con el nombre a;adido la fecha actual
        return Excel::download(new SurveysExport($fechaInicio, $fechaFin), 'encuestas.xlsx');
    }
}
