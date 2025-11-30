<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Cliente;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    /**
     * Consulta pública de pedidos
     * 
     * @param string $numero Número de pedido
     * @param string $cliente Identificador del cliente (ID, email o documento)
     * @return \Illuminate\Http\JsonResponse
     */
    public function consultaPublica($numero, $cliente)
    {
        try {
            // Primero intentamos encontrar el cliente
            $clienteModel = Cliente::where('id', $cliente)
                ->orWhere('email', $cliente)
                ->orWhere('documento', $cliente)
                ->first();

            if (!$clienteModel) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cliente no encontrado',
                    'data' => null
                ], 404);
            }

            // Buscar el pedido por número y cliente
            $pedido = Pedido::where('numero_pedido', $numero)
                          ->where('cliente_id', $clienteModel->id)
                          ->first();

            if (!$pedido) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pedido no encontrado para este cliente',
                    'data' => null
                ], 404);
            }

            // Formatear la respuesta
            $response = [
                'success' => true,
                'message' => 'Pedido encontrado',
                'data' => [
                    'id' => $pedido->id,
                    'numero_pedido' => $pedido->numero_pedido,
                    'fecha_pedido' => $pedido->fecha_pedido->format('d-m-Y'),
                    'fecha_entrega' => $pedido->fecha_entrega ? $pedido->fecha_entrega->format('d-m-Y') : null,
                    'estado' => $pedido->estado,
                    'total' => (float) $pedido->total,
                    'observaciones' => $pedido->observaciones,
                    'cliente' => [
                        'id' => $clienteModel->id,
                        'nombre' => $clienteModel->nombre,
                        'email' => $clienteModel->email,
                        'telefono' => $clienteModel->telefono,
                        'documento' => $clienteModel->documento,
                    ]
                ]
            ];

            return response()->json($response);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error en el servidor: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    /**
     * Versión alternativa que acepta parámetros por query string
     * Ejemplo: /api/consulta?numero=PED-20231201-0001&cliente=123
     */
    public function consultaPorQuery(Request $request)
    {
        try {
            $numero = $request->get('numero');
            $cliente = $request->get('cliente');

            if (!$numero || !$cliente) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parámetros incompletos. Se requieren "numero" y "cliente"',
                    'data' => null
                ], 400);
            }

            // Reutilizar la lógica del método principal
            return $this->consultaPublica($numero, $cliente);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error en el servidor: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }
}