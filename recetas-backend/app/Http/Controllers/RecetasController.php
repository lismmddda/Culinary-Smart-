<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Receta;
use Illuminate\Support\Facades\Validator;


class RecetasController extends Controller
{
    /**
     * 🔍 Listar todas las recetas con sus ingredientes
     */
    public function index()
    {
        $recetas = Receta::with('ingredientes')->get();
        return response()->json($recetas);
    }

    /**
     * 🚫 Listar recetas seguras según alergias del usuario
     */
    public function filtradasPorAlergia(Request $request)
    {
        $usuario = $request->user();

        $ingredientesProhibidos = $usuario->alergias->pluck('ingrediente_id')->toArray();

        $recetasSeguras = Receta::with('ingredientes')
            ->get()
            ->filter(function ($receta) use ($ingredientesProhibidos) {
                $ids = $receta->ingredientes->pluck('id')->toArray();
                return empty(array_intersect($ids, $ingredientesProhibidos));
            })
            ->values();

        return response()->json($recetasSeguras);
    }

    /**
     * 🔎 Buscar recetas que contengan al menos uno de los ingredientes proporcionados
     */
    public function buscarPorIngredientes(Request $request)
    {
        $ingredientesBuscados = $request->input('ingredientes'); // array de nombres

        if (empty($ingredientesBuscados)) {
            return response()->json(['error' => 'No se especificaron ingredientes'], 400);
        }

        $recetas = Receta::with('ingredientes')
            ->get()
            ->filter(function ($receta) use ($ingredientesBuscados) {
                $ids = $receta->ingredientes->pluck('nombre')->map(fn($i) => strtolower($i))->toArray();
                $buscados = collect($ingredientesBuscados)->map(fn($i) => strtolower($i))->toArray();
                return count(array_intersect($buscados, $ids)) >= 1;
            })
            ->values();

        return response()->json($recetas);
    }
    public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'titulo' => 'required|string|max:255',
        'descripcion' => 'required|string',
        'calorias' => 'nullable|integer|min:0',
        'ingredientes' => 'required|array',
        'ingredientes.*.id' => 'required|integer|exists:ingredientes,id',
        'ingredientes.*.cantidad' => 'required|integer|min:1',
        'ingredientes.*.unidad' => 'nullable|string|max:50',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $usuario = $request->user();

    $receta = Receta::create([
        'titulo' => $request->titulo,
        'descripcion' => $request->descripcion,
        'calorias' => $request->calorias,
        'usuario_id' => $usuario->id,
    ]);

    // Asocia ingredientes con cantidades
    foreach ($request->ingredientes as $item) {
        $receta->ingredientes()->attach($item['id'], [
            'cantidad' => $item['cantidad'],
            'unidad' => $item['unidad'] ?? null,
        ]);
    }

    return response()->json(['message' => 'Receta creada exitosamente', 'receta' => $receta->load('ingredientes')], 201);
}

public function update($id, Request $request)
{
    $usuario = $request->user();
    $receta = Receta::findOrFail($id);

    if ($receta->usuario_id !== $usuario->id) {
        return response()->json(['error' => 'No tienes permiso para modificar esta receta'], 403);
    }

    $validator = Validator::make($request->all(), [
        'titulo' => 'required|string|max:255',
        'descripcion' => 'required|string',
        'calorias' => 'nullable|integer|min:0',
        'ingredientes' => 'required|array',
        'ingredientes.*.id' => 'required|integer|exists:ingredientes,id',
        'ingredientes.*.cantidad' => 'required|integer|min:1',
        'ingredientes.*.unidad' => 'nullable|string|max:50',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $receta->update([
        'titulo' => $request->titulo,
        'descripcion' => $request->descripcion,
        'calorias' => $request->calorias,
    ]);

    // Sincronizar ingredientes
    $syncData = collect($request->ingredientes)->mapWithKeys(function ($item) {
        return [$item['id'] => [
            'cantidad' => $item['cantidad'],
            'unidad' => $item['unidad'] ?? null,
        ]];
    })->toArray();

    $receta->ingredientes()->sync($syncData);

    return response()->json(['message' => 'Receta actualizada', 'receta' => $receta->load('ingredientes')]);
}

public function destroy($id, Request $request)
{
    $usuario = $request->user();
    $receta = Receta::findOrFail($id);

    if ($receta->usuario_id !== $usuario->id) {
        return response()->json(['error' => 'No tienes permiso para eliminar esta receta'], 403);
    }

    $receta->ingredientes()->detach();
    $receta->delete();

    return response()->json(['message' => 'Receta eliminada']);
}

public function misRecetas(Request $request)
{
    $usuario = $request->user();

    $recetas = Receta::with('ingredientes')
        ->where('usuario_id', $usuario->id)
        ->get();

    return response()->json($recetas);
}
public function recomendadas(Request $request)
{
    $usuario = $request->user();
    $ingredientesDisponibles = $request->input('ingredientes'); // array de nombres
    $ingredientesProhibidos = $usuario->alergias->pluck('ingrediente_id')->toArray();

    if (empty($ingredientesDisponibles)) {
        return response()->json(['error' => 'Debes proporcionar al menos un ingrediente disponible'], 400);
    }

    $recetas = Receta::with('ingredientes')
        ->get()
        ->filter(function ($receta) use ($ingredientesDisponibles, $ingredientesProhibidos) {
            $ingredientes = $receta->ingredientes;

            // Excluir recetas con ingredientes prohibidos
            $ids = $ingredientes->pluck('id')->toArray();
            if (!empty(array_intersect($ids, $ingredientesProhibidos))) {
                return false;
            }

            // Filtrar recetas que incluyan al menos uno disponible
            $nombres = $ingredientes->pluck('nombre')->map(fn($i) => strtolower($i))->toArray();
            $disponibles = collect($ingredientesDisponibles)->map(fn($i) => strtolower($i))->toArray();

            return count(array_intersect($nombres, $disponibles)) >= 1;
        })->values();

    return response()->json($recetas);
}
use Illuminate\Support\Facades\DB;

public function populares()
{
    $recetas = Receta::with('ingredientes')
        ->leftJoin('recetas_guardadas', 'recetas.id', '=', 'recetas_guardadas.receta_id')
        ->select('recetas.*', DB::raw('COUNT(recetas_guardadas.id) as total_guardadas'))
        ->groupBy('recetas.id')
        ->orderByDesc('total_guardadas')
        ->take(10)
        ->get()
        ->map(function ($receta) {
            return [
                'id' => $receta->id,
                'titulo' => $receta->titulo,
                'descripcion' => $receta->descripcion,
                'calorias' => $receta->calorias,
                'ingredientes' => $receta->ingredientes,
                'popular' => true,
                'motivo' => 'Más guardada por la comunidad',
            ];
        });

    return response()->json($recetas);
}

public function sugeridas(Request $request)
{
    $usuario = $request->user();
    $ingredientesProhibidos = $usuario->alergias->pluck('ingrediente_id')->toArray();
    $recetasGuardadasIds = $usuario->recetasGuardadas()->pluck('receta_id')->toArray();

    $recetas = Receta::with('ingredientes')
        ->whereNotIn('id', $recetasGuardadasIds)
        ->get()
        ->filter(function ($receta) use ($ingredientesProhibidos) {
            $ids = $receta->ingredientes->pluck('id')->toArray();
            return empty(array_intersect($ids, $ingredientesProhibidos));
        })
        ->shuffle()
        ->take(5)
        ->map(function ($receta) {
            return [
                'id' => $receta->id,
                'titulo' => $receta->titulo,
                'descripcion' => $receta->descripcion,
                'calorias' => $receta->calorias,
                'ingredientes' => $receta->ingredientes,
                'sugerida' => true,
                'motivo' => 'Basado en tus ingredientes y alergias',
            ];
        });

    return response()->json($recetas);
}

use Illuminate\Support\Facades\DB;

public function home(Request $request)
{
    $usuario = $request->user();
    $ingredientesProhibidos = $usuario->alergias->pluck('ingrediente_id')->toArray();
    $recetasGuardadasIds = $usuario->recetasGuardadas()->pluck('receta_id')->toArray();

    // 🔥 Populares
    $populares = Receta::with('ingredientes')
        ->leftJoin('recetas_guardadas', 'recetas.id', '=', 'recetas_guardadas.receta_id')
        ->select('recetas.*', DB::raw('COUNT(recetas_guardadas.id) as total_guardadas'))
        ->groupBy('recetas.id')
        ->orderByDesc('total_guardadas')
        ->take(5)
        ->get()
        ->map(fn($receta) => [
            ...$receta->toArray(),
            'motivo' => 'Más guardada por la comunidad',
            'tipo' => 'popular'
        ]);

    // 🪄 Sugeridas
    $sugeridas = Receta::with('ingredientes')
        ->whereNotIn('id', $recetasGuardadasIds)
        ->get()
        ->filter(fn($receta) =>
            empty(array_intersect(
                $receta->ingredientes->pluck('id')->toArray(),
                $ingredientesProhibidos
            ))
        )
        ->shuffle()
        ->take(5)
        ->map(fn($receta) => [
            ...$receta->toArray(),
            'motivo' => 'Basada en tus alergias y lo que no has guardado',
            'tipo' => 'sugerida'
        ]);

    // 🧠 Recetas seguras
    $seguras = Receta::with('ingredientes')
        ->get()
        ->filter(fn($receta) =>
            empty(array_intersect(
                $receta->ingredientes->pluck('id')->toArray(),
                $ingredientesProhibidos
            ))
        )
        ->take(5)
        ->map(fn($receta) => [
            ...$receta->toArray(),
            'motivo' => 'Receta apta según tus alergias',
            'tipo' => 'segura'
        ]);

    // 👤 Mis recetas
    $mias = Receta::with('ingredientes')
        ->where('usuario_id', $usuario->id)
        ->latest()
        ->take(5)
        ->get()
        ->map(fn($receta) => [
            ...$receta->toArray(),
            'motivo' => 'Receta creada por ti',
            'tipo' => 'personal'
        ]);

    return response()->json([
        'populares' => $populares,
        'sugeridas' => $sugeridas,
        'seguras'   => $seguras,
        'mias'      => $mias,
    ]);
}


}
