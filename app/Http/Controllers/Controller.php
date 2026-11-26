<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    // Mensajes genericos
    public $msg_success = 'Se realizo la operación de forma exitosa';
    public $msg_create = 'El registro se ha creado de forma exitosa';
    public $msg_update = 'El registro se ha actualizado de forma exitosa';
    public $msg_delete = 'El registro se ha eliminado de forma exitosa';
    public $msg_error = 'Hubo un problema al momento de realizar la operación';
    public $msg_error_data = 'Error al procesar los datos';
    public $msg_permission = 'No cuentas con permisos';
    public $msg_create_report = 'El reporte se ha generado de forma exitosa';
    // Mensajes genericos de validator
    public $msg_v_required = 'Es requerido el dato ';
    public $msg_v_unique = 'Ya existe un registro con el mismo valor ';
    public $msg_v_exists = 'Hubo un problema al procesar los datos ';
    public $msg_v_min = 'Hubo un problema al procesar los valores ';
    public $msg_v_max = 'Hubo un problema al procesar los valores ';
    public $msg_v_email = 'El dato registro no tiene formato de correo ';
    public $msg_v_regex = 'Formato no valido ';
    public $msg_v_image = 'El archivo registrado debe de ser de formato imagen ';
    public $msg_v_integer = 'El dato debe de ser un valor numerico ';
    public $msg_v_in = 'El dato debe de ser uno de los valores permitidos ';
    public $msg_v_generic_error = 'Upps, hubo un problema al procesar los datos, intente recargar la pagina.';

    public function validateOrFail($validator)
    {
        if ($validator->fails()) {
            return response()->json([
                'message' => $this->msg_error_data,
                'details' => implode("<br>", $validator->errors()->all())
            ], 400);
        }

        return $validator->validated();
    }
}
