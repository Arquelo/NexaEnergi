<?php

namespace App\Services\Cotizaciones;

use App\Models\Cotizaciones\Cliente;
use App\Services\Agentes\AgentModelResolver;
use App\Services\Agentes\AgentQueryOptions;
use App\Services\Agentes\AppliesAgentQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Gestiona el catálogo de clientes.
 *
 * Incluye listado con filtros, CRUD, subida de instalación prevista
 * y respuesta del archivo almacenado.
 */
class ClienteService
{
    use AppliesAgentQuery;

    public const AGENT_SORT_COLUMNS = [
        'id',
        'nombre',
        'correo',
        'telefono',
        'created_at',
        'updated_at',
        'fecha_expiracion',
    ];

    public function __construct(
        protected AgentModelResolver $agentModelResolver
    ) {}

    /**
     * Lista clientes aplicando filtros opcionales.
     *
     * @param string|null $nombre Filtro parcial por nombre.
     * @param string|null $correo Filtro parcial por correo.
     * @param string|null $telefono Filtro parcial por teléfono.
     * @param string|null $servicioCfe Filtro parcial por servicio CFE.
     * @return Collection<int, Cliente>
     */
    public function listar(
        ?string $nombre = null,
        ?string $correo = null,
        ?string $telefono = null,
        ?string $servicioCfe = null
    ): Collection {
        return Cliente::query()
            ->nombre($nombre)
            ->correo($correo)
            ->telefono($telefono)
            ->servicioCfe($servicioCfe)
            ->get();
    }

    /**
     * Listado acotado para el API de agentes (limit/sort/fechas).
     *
     * @param array<string, mixed> $filtros
     * @return Collection<int, Cliente>
     */
    public function buscarParaAgente(array $filtros): Collection
    {
        $options = AgentQueryOptions::fromArray($filtros, self::AGENT_SORT_COLUMNS);
        $query = $this->baseAgentQuery($filtros);

        return $this->applyAgentQuery($query, $options)->get();
    }

    /**
     * Resuelve exactamente un cliente por criterios del agente.
     *
     * @param array<string, mixed> $criterios
     */
    public function resolverUnicoParaAgente(array $criterios): Cliente
    {
        /** @var Cliente */
        return $this->agentModelResolver->resolveUniqueOrFail(
            $this->baseAgentQuery($criterios),
            'cliente'
        );
    }

    /**
     * @param array<string, mixed> $filtros
     */
    protected function baseAgentQuery(array $filtros): Builder
    {
        $query = Cliente::query();

        if (! empty($filtros['id'])) {
            $query->where('id', $filtros['id']);
        }

        $nombre = $filtros['buscar_nombre'] ?? $filtros['nombre'] ?? null;
        $correo = $filtros['buscar_correo'] ?? $filtros['correo'] ?? null;
        $telefono = $filtros['buscar_telefono'] ?? $filtros['telefono'] ?? null;
        $servicioCfe = $filtros['buscar_servicio_cfe'] ?? $filtros['servicio_cfe'] ?? null;

        return $query
            ->nombre($nombre)
            ->correo($correo)
            ->telefono($telefono)
            ->servicioCfe($servicioCfe);
    }

    /**
     * Crea un cliente y opcionalmente sube la imagen de instalación prevista.
     *
     * @param array<string, mixed> $datos Campos validados sin el archivo.
     * @param UploadedFile|null $instalacionPrevista Imagen opcional a guardar.
     * @return Cliente Cliente creado.
     *
     * @throws RuntimeException Si no se pudo crear el registro.
     */
    public function crear(array $datos, ?UploadedFile $instalacionPrevista = null): Cliente
    {
        $cliente = Cliente::create(collect($datos)->except('instalacion_prevista')->toArray());

        if (!$cliente) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }

        if ($instalacionPrevista) {
            $ruta = $cliente->subirInstalacionPrevista($instalacionPrevista);
            $cliente->update(['instalacion_prevista' => $ruta]);
        }

        return $cliente;
    }

    /**
     * Actualiza un cliente y opcionalmente reemplaza la imagen.
     *
     * @param Cliente $cliente Cliente a actualizar.
     * @param array<string, mixed> $datos Campos validados.
     * @param UploadedFile|null $instalacionPrevista Nueva imagen opcional.
     * @return void
     */
    public function actualizar(Cliente $cliente, array $datos, ?UploadedFile $instalacionPrevista = null): void
    {
        $cliente->update(collect($datos)->except('instalacion_prevista')->toArray());

        if ($instalacionPrevista) {
            $ruta = $cliente->subirInstalacionPrevista($instalacionPrevista);
            $cliente->update(['instalacion_prevista' => $ruta]);
        }
    }

    /**
     * Devuelve la respuesta HTTP del archivo de instalación prevista.
     *
     * @param Cliente $cliente Cliente dueño del archivo.
     * @return StreamedResponse Respuesta del disco local.
     */
    public function responderInstalacionPrevista(Cliente $cliente): StreamedResponse
    {
        if (!$cliente->instalacion_prevista || !Storage::disk('local')->exists($cliente->instalacion_prevista)) {
            abort(404);
        }

        return Storage::disk('local')->response($cliente->instalacion_prevista);
    }

    /**
     * Elimina la imagen asociada (si existe) y el cliente.
     *
     * @param Cliente $cliente Cliente a eliminar.
     * @return void
     *
     * @throws RuntimeException Si falla la eliminación.
     */
    public function eliminar(Cliente $cliente): void
    {
        if ($cliente->instalacion_prevista && Storage::disk('local')->exists($cliente->instalacion_prevista)) {
            Storage::disk('local')->delete($cliente->instalacion_prevista);
        }

        if (!$cliente->delete()) {
            throw new RuntimeException('Hubo un problema al momento de realizar la operación');
        }
    }
}
