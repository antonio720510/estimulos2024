<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EstimuloController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //

    }

    public function muestraRecepcion1()
    {
        $emps = DB::table('horariosEstimulo2025')
            ->where('estatus', 0)
            ->orderBy('nombre')
            ->get();

        $est1 = DB::table('horariosEstimulo2025')
            ->where('estatus', 1)
            ->selectRaw('COUNT(*) as total')
            ->get();

        return view('recepcion1', compact('emps', 'est1'));
    }

    public function recepcion1(Request $request)
    {
        $request->validate(['empleado' => ['required', 'string']]);

        $empleado = DB::table('horariosEstimulo2025')
            ->where('numEmpleado', $request->empleado)
            ->where('estatus', 0)
            ->first();

        if (!$empleado) {
            return redirect()->route('muestraRecepcion1')->with('error', 'No se encontró un registro pendiente para esta persona.');
        }

        if ((int) $empleado->crucetipo === 1 && $empleado->fechaEntregaTarGas === null) {
            return redirect()->route('mesaEntregaTarGas', ['empleado' => $request->empleado])
                ->with('error', 'Primero debe entregar la tarjeta de gasolina en la mesa correspondiente.');
        }

        DB::table('horariosEstimulo2025')
            ->where('numEmpleado', $request->empleado)
            ->where('estatus', 0)
            ->update(['estatus' => 1, 'fechaRegistro' => now()]);

        return redirect()->route('muestraRecepcion1')->with('success', '¡Registro exitoso!');
    }

    public function mesaEntregaTarGas(Request $request)
    {
        $emps = DB::table('horariosEstimulo2025')
            ->where('crucetipo', 1)
            ->whereNull('fechaEntregaTarGas')
            ->orderBy('nombre')
            ->get();

        $empleadoEntregado = null;
        if ($request->filled('empleado')) {
            $empleadoEntregado = DB::table('horariosEstimulo2025')
                ->where('numEmpleado', $request->empleado)
                ->where('crucetipo', 1)
                ->whereNotNull('fechaEntregaTarGas')
                ->first();
        }

        return view('entregaTarGas', compact('emps', 'empleadoEntregado'));
    }

    public function entregaTarGas(Request $request)
    {
        $request->validate(['empleado' => ['required', 'string']]);

        $actualizados = DB::table('horariosEstimulo2025')
            ->where('numEmpleado', $request->empleado)
            ->where('crucetipo', 1)
            ->whereNull('fechaEntregaTarGas')
            ->update(['fechaEntregaTarGas' => now()]);

        if (!$actualizados) {
            return redirect()->route('mesaEntregaTarGas')
                ->with('error', 'No se pudo registrar la entrega. Verifica que la persona tenga una tarjeta pendiente.');
        }

        return redirect()->route('mesaEntregaTarGas', ['empleado' => $request->empleado])
            ->with('success', 'Tarjeta de gasolina entregada correctamente.');
    }

    public function reporte()
    {
        return view('reporte.estimulos');
    }

    public function reporteEstimulosPeriodo(Request $request)
    {

        $qry = "SELECT  
            numEmpleado, 
            nombre,                          
            DATE_FORMAT(fechaRegistro,'%d/%m/%Y %H:%i:%s') fecha,             
            mesa
            FROM horariosEstimulo2025 tt
            WHERE DATE(fechaRegistro) BETWEEN '$request->fecha1' AND  '$request->fecha2'       
            ORDER BY fecha ASC";

        $fecha1 = $newDate = date("d/m/Y", strtotime($request->fecha1));
        $fecha2 = $newDate = date("d/m/Y", strtotime($request->fecha2));

        $datos = DB::select(DB::raw($qry));

        $qry = "Select count(*) as total from horariosEstimulo2025 where estatus = 1 AND (DATE(fechaRegistro) BETWEEN '$request->fecha1' AND  '$request->fecha2')";
        $est1 = DB::select($qry);

        return view('reporte.repestimulos', compact('datos', 'fecha1', 'fecha2', 'est1'));
    }
}
