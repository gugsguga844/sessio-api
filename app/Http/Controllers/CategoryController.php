<?php

namespace App\Http\Controllers;

use App\Models\Category;
use OpenApi\Annotations as OA;

class CategoryController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/categories",
     *     summary="Listar categorias/nichos disponíveis",
     *     tags={"Meta"},
     *     @OA\Response(
     *         response=200,
     *         description="Lista de categorias",
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="categories",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="name", type="string", example="Saúde/Psicologia"),
     *                     @OA\Property(property="slug", type="string", example="health-psychology")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function index()
    {
        return response()->json([
            'categories' => Category::query()
                ->orderBy('id')
                ->get(['id', 'name', 'slug']),
        ]);
    }
}
