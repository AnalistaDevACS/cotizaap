<?php

namespace App\Http\Controllers;

use App\Models\pages\Cotizacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class listasController extends Controller
{
    public function listado_mn()
    {
        try {
            $datos = Cotizacion::join("av_usuarios AS ejecutivo", "av_cotizaciones.usuario_ejecutivo_id", "=", "ejecutivo.id")
            ->leftjoin("av_agentes AS controlador", "av_cotizaciones.agente_id_c", "=", "controlador.agente_id")
            ->leftjoin("av_agentes AS agent_origen", "av_cotizaciones.agente_id_o", "=", "agent_origen.agente_id")
            ->leftjoin("av_agentes AS agent_destino", "av_cotizaciones.agente_id_d", "=", "agent_destino.agente_id")
            ->leftjoin("av_sucursal AS sucursal", "av_cotizaciones.sucursal_id", "=", "sucursal.sucursal_id")
            ->leftjoin("av_tipooperacion AS toper", "av_cotizaciones.toper_id", "=", "toper.toper_id")
            ->leftjoin("av_tipocliente AS cliente", "av_cotizaciones.tcliente_id", "=", "cliente.tcliente_id")
            ->leftjoin("av_productos AS productos", "av_cotizaciones.producto_id", "=", "productos.producto_id")
            ->leftjoin("av_tipotransporte AS transporte", "av_cotizaciones.ttrans_id", "=", "transporte.ttrans_id")
            ->leftjoin("av_ciudades AS ciudad_or", "av_cotizaciones.ciudad_id_or", "=", "ciudad_or.ciudad_id")
            ->leftjoin("av_paises AS pais_or", "av_cotizaciones.cod_pais_or", "=", "pais_or.cod")
            ->leftjoin("av_ciudades AS ciudad_ds", "av_cotizaciones.ciudad_id_ds", "=", "ciudad_ds.ciudad_id")
            ->leftjoin("av_paises AS pais_ds", "av_cotizaciones.cod_pais_ds", "=", "pais_ds.cod")
            ->leftjoin("av_usuarios AS realizado", "av_cotizaciones.usuario_realiza_id", "=", "realizado.id")
            ->leftjoin("av_estados AS estado_cot", "av_cotizaciones.estado_id", "=", "estado_cot.estado_id")
            ->whereNotnull('consecutivo_mn')
            ->orderBy('cot_id')->get([
                '*', DB::raw('CONCAT(ejecutivo.nombre," ", ejecutivo.apellidos) as ejec'),
                DB::raw('CONCAT(realizado.nombre," ", realizado.apellidos) as reali'), 'ejecutivo.nombre as NombreE', 'ejecutivo.apellidos as ApellidosE', 'controlador.razon_social as Controlador', 'controlador.codigo as ControladorC',
                'agent_origen.razon_social as AgenteO', 'agent_origen.codigo as AgenteOC', 'agent_destino.codigo as AgenteDC',
                'agent_destino.razon_social as AgenteD', 'ciudad_or.ciudad AS CiudadO', 'pais_or.pais as PaisO', 'ciudad_ds.ciudad AS CiudadD',
                'pais_ds.pais AS PaisD', 'realizado.nombre AS NombreR', 'realizado.apellidos AS ApellidosR', 'estado_cot.estado AS EstadoC'
            ]);
            /* $datos = terceros::leftjoin("ct_tipo_identificacion AS tipo_ide", "ct_terceros.tipo_identificacion_id", "=", "tipo_ide.id")
                ->leftjoin("ct_tipo_sociedad AS tipo_soc", "ct_terceros.tipo_sociedad_id", "=", "tipo_soc.id")
                ->leftjoin("ct_ciudades AS ciudad", "ct_terceros.ciudad_id", "=", "ciudad.id")
                ->leftjoin("ct_departamentos AS dep", "ct_terceros.departamento_id", "=", "dep.id")
                ->leftjoin("ct_actividades_economicas AS ae", "ct_terceros.actividad_economica_id", "=", "ae.id")
                ->leftjoin("ct_paises AS pais", "ciudad.pais_id", "=", "pais.id")
                ->leftjoin("ct_tipo_tercero AS tipo_t", "ct_terceros.tipo_tercero_id", "=", "tipo_t.id")
                ->leftjoin("ct_tipo_sociedad AS tipo_s", "ct_terceros.tipo_sociedad_id", "=", "tipo_s.id")
                ->get([
                    "ct_terceros.*", DB::raw("IF(ct_terceros.correo IS NULL,'',ct_terceros.correo) AS email"),
                    DB::raw("IF(ct_terceros.departamento_id IS NULL,'',dep.departamento) AS departamento"),
                    DB::raw("IF(ct_terceros.direccion IS NULL,'',ct_terceros.direccion) AS direccion"),
                    DB::raw("IF(ct_terceros.telefono IS NULL,'',ct_terceros.telefono) AS telefono"), "tipo_t.tipo_tercero", "tipo_s.tipo_sociedad",
                    "tipo_ide.abreviacion AS TIDE", "tipo_soc.abreviacion AS TSOC", "pais.pais AS PID", "pais.id AS IDP", "ciudad.ciudad",
                    "tipo_ide.tipo_identificacion AS identificacion_t", "tipo_soc.tipo_sociedad AS sociedad_t", 'ae.descripcion AS actividad_economica'
                ]); */
            return DataTables::of($datos)->make(true);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Error al traer el listado de Mercado Natural' . $th], 500);
        }
    }
}
