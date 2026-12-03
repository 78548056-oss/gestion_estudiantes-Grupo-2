<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;


class PaisController extends Controller
{
    public function consultar(Request $request)
    {
        $paisBuscado = trim((string) $request->query('pais', ''));


        if ($paisBuscado === '') {
            return view('paises.consultar', [
                'pais' => null,
                'error' => null
            ]);
        }


        $request->validate([


            'pais' => ['required', 'string', 'max:80'],
        ]);
        
        try {
            // Paso 6: Enviar petición HTTP a REST Countries
            $url = 'https://restcountries.com/v3.1/name/' . rawurlencode($paisBuscado);


            $response = Http
                ->acceptJson()
                ->timeout(10)
                ->get($url);


            // Paso 7: Interpretar el estado HTTP


            if ($response->unauthorized() || $response->forbidden()) {
                return view('paises.consultar', [
                    'pais' => null,
                    'error' => 'Verifica la API Key y los permisos de acceso.'
                ]);
            }


            if ($response->notFound()) {
                return view('paises.consultar', [
                    'pais' => null,
                    'error' => 'No se encontró el país solicitado.'
                ]);
            }


            if (!$response->successful()) {
                return view('paises.consultar', [
                    'pais' => null,
                    'error' => 'El servicio externo no pudo completar la consulta.'
                ]);
            }


            // Paso 8: Procesar la respuesta JSON
            $datos = $response->json();
            $pais = is_array($datos) ? ($datos[0] ?? null) : null;
            if (!$pais) {
                return view('paises.consultar', [
                    'pais' => null,
                    'error' => 'La API no devolvió información utilizable.'
                ]);
            }


            return view('paises.consultar', [
                'pais' => $pais,
                'error' => null
            ]);
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return view('paises.consultar', [
                'pais' => null,
                'error' => 'No fue posible conectar con el servicio. Intenta nuevamente.'
            ]);
        }
    }
}