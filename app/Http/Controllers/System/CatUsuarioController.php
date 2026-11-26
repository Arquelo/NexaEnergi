<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class CatUsuarioController extends Controller
{
    /**
     * Este método obtiene y devuelve la lista de categorías.
     * Si la petición solicita JSON, se aplica filtrado dinámico y se formatea la respuesta
     * mediante un Resource. De lo contrario, se retorna la vista principal del catálogo.
     *
     * @param Request $request
     * @return JsonResponse|\Illuminate\View\View
     */
    public function index(Request $request)
    {
        if ($request->expectsJson()) {
            // Crear la query
            $data = User::query();
            // Filtros
            if ($request->nombre) $data->Where('nombre', 'like', '%' . $request->nombre . '%');
            if ($request->email) $data->Where('email', 'like', '%' . $request->email . '%');
            // Consultamos los datos
            $data = $data->get();
            // Devolvemos los datos a la vista
            return response()->json(['data' => $data]);
        }
        // Devolvemos la vista
        return view('system.catalogos.usuarios.index');
    }

    /**
     * Este método retorna la vista del formulario de creación,
     * incluyendo los tipos de producto disponibles.
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Devolver la vista para la creacion
        return view('system.catalogos.usuarios.create');
    }

    /**
     * Este método valida y registra una nueva categoría en la base de datos.
     * Si ocurre un error de validación, se retorna un JSON con el detalle.
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request)
    {
        try {
            //Arreglo con los campos validados
            $validator = Validator::make($request->all(), [
                'nombre' => ['required', 'string'],
                'email' => ['required', 'string', Rule::unique(User::class, 'email')],
                'password' => ['required', 'string', Password::min(8)->mixedCase()->numbers()->symbols()],
            ]);
            // validar los datos
            $datos_validados = $this->validateOrFail($validator);
            // Si la validación devolvió un JSON, regresarlo inmediatamente
            if ($datos_validados instanceof JsonResponse) return $datos_validados;
            // creación y verificar su creación
            if (User::create($datos_validados)) return response()->json(["message" => $this->msg_create]);
            // respuesta de error
            return response()->json(["message" => $this->msg_error], 400);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Este método retorna la vista de edición para una categoría específica,
     * junto con los tipos de producto disponibles.
     * @param User $usuario
     * @return \Illuminate\View\View
     */
    public function edit(User $usuario)
    {
        // Devolver la vista para la edicion
        return view('system.catalogos.usuarios.edit', compact('usuario'));
    }

    /**
     * Este método valida y actualiza la información de una categoría existente.
     * Utiliza ignore() para permitir que el campo categoría siga siendo único,
     * excepto para el registro que se está editando.
     * @param Request $request
     * @param User $usuario
     * @return JsonResponse
     */
    public function update(Request $request, User $usuario)
    {
        try {
            //Arreglo con los campos validados
            $validator = Validator::make($request->all(), [
                'nombre' => ['required', 'string'],
                'email' => ['required', 'string', Rule::unique(User::class, 'email')->ignore($usuario)],
                'password' => ['nullable', 'string', Password::min(8)->mixedCase()->numbers()->symbols()],
            ]);
            // validar los datos
            $datos_validados = $this->validateOrFail($validator);
            // Si la validación devolvió un JSON, regresarlo inmediatamente
            if ($datos_validados instanceof JsonResponse) return $datos_validados;
            // creación y verificar su creación
            if ($usuario->update($datos_validados)) return response()->json(["message" => $this->msg_update]);
            // respuesta de error
            return response()->json(["message" => $this->msg_error], 400);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }

    /**
     * Este elimina un usuario de forma lógica.
     * Retorna un mensaje de confirmación o error según el resultado.
     * @param User $usuario
     * @return JsonResponse
     */
    public function destroy(User $usuario)
    {
        try {
            // Verificar y eliminar el registro
            if ($usuario->delete()) return response()->json(["message" => $this->msg_delete]);
            // Devolver mensaje de error
            return response()->json(["message" => $this->msg_error]);
        } catch (\Exception $error) {
            return response()->json(["message" => $this->msg_error, "details" => $error->getMessage()], 400);
        }
    }
}
