<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Product;
use App\Models\Category;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:500',
        ]);

        $userMessage = $validated['message'];

        // Obtener contexto del catálogo
        $categories = Category::all()->pluck('name')->toArray();
        $productsCount = Product::where('status', 'active')->count();

        // System prompt limitado al negocio
        $systemPrompt = "Eres un asistente de ventas de EVANGELINE, una tienda de moda de lujo. 

SOLO puedes ayudar con:
- Información de productos (precio, tallas, colores, disponibilidad)
- Recomendaciones de moda y accesorios
- Proceso de compra y carrito
- Estado de pedidos
- Políticas de envío y devolución

Categorías disponibles: " . implode(', ', $categories) . "
Total de productos: {$productsCount}

NO respondas preguntas sobre:
- Temas políticos, religiosos o controversiales
- Otros negocios o competidores
- Temas personales no relacionados con compras
- Programación o tecnología

Si te preguntan algo fuera de tu alcance, responde: 
'Lo siento, solo puedo ayudarte con consultas sobre productos y compras en EVANGELINE.'";

        try {
            $apiKey = env('OPENAI_API_KEY');
            
            if (empty($apiKey)) {
                Log::error('ChatbotController: OPENAI_API_KEY no está configurada');
                return response()->json([
                    'success' => false,
                    'reply' => 'Error de configuración. Por favor, contacta al administrador.',
                ], 500);
            }

            Log::info('ChatbotController: Enviando petición a OpenAI', [
                'message' => $userMessage,
                'api_key_length' => strlen($apiKey)
            ]);

            // Llamar a la API de OpenAI con modelo correcto
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])
            ->timeout(60)
            ->retry(2, 100)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini', // CORREGIDO: modelo válido
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => $systemPrompt
                    ],
                    [
                        'role' => 'user',
                        'content' => $userMessage
                    ]
                ],
                'temperature' => 0.7,
                'max_tokens' => 300,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $reply = $data['choices'][0]['message']['content'] ?? 'Lo siento, no pude generar una respuesta.';
                
                Log::info('ChatbotController: Respuesta exitosa de OpenAI');
                
                return response()->json([
                    'success' => true,
                    'reply' => $reply,
                ]);
            } else {
                $statusCode = $response->status();
                $errorBody = $response->body();
                
                Log::error('ChatbotController: Error en respuesta de OpenAI', [
                    'status' => $statusCode,
                    'body' => $errorBody
                ]);
                
                return response()->json([
                    'success' => false,
                    'reply' => 'Disculpe, en este momento no puedo procesar su consulta. Por favor, intente nuevamente.',
                ], 500);
            }

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('ChatbotController: Error de conexión', [
                'message' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'reply' => 'Error de conexión. Por favor, verifica tu internet.',
            ], 500);
            
        } catch (\Exception $e) {
            Log::error('ChatbotController: Excepción general', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'reply' => 'Lo siento, ha ocurrido un error. ¿Puedo ayudarle con algo más?',
            ], 500);
        }
    }
}
