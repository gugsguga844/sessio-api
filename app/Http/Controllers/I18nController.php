<?php

namespace App\Http\Controllers;

use App\Models\CategoryTranslation;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;

class I18nController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/i18n/dictionary",
     *     summary="Obter dicionário i18n para o usuário autenticado",
     *     tags={"I18n"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="locale",
     *         in="query",
     *         required=false,
     *         description="Locale desejado (ex: pt-BR)",
     *         @OA\Schema(type="string", example="pt-BR")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Dicionário i18n mesclado (global + categoria do usuário)",
     *         @OA\JsonContent(
     *             @OA\Property(property="category_id", type="integer", example=1),
     *             @OA\Property(property="locale", type="string", example="pt-BR"),
     *             @OA\Property(property="updated_at", type="string", format="date-time"),
     *             @OA\Property(
     *                 property="dictionary",
     *                 type="object",
     *                 additionalProperties=true,
     *                 example={"entities": {"client": {"singular": "Paciente", "plural": "Pacientes"}}}
     *             )
     *         )
     *     )
     * )
     */
    public function dictionary(Request $request)
    {
        $user = $request->user();
        $locale = $request->query('locale', 'pt-BR');

        $global = CategoryTranslation::query()
            ->whereNull('category_id')
            ->where('locale', $locale)
            ->first();

        $category = CategoryTranslation::query()
            ->where('category_id', $user->category_id)
            ->where('locale', $locale)
            ->first();

        $dictionary = $this->arrayMergeRecursiveDistinct(
            $global?->dictionary ?? [],
            $category?->dictionary ?? []
        );

        $updatedAt = $category?->updated_at ?? $global?->updated_at;

        return response()->json([
            'category_id' => $user->category_id,
            'locale' => $locale,
            'updated_at' => $updatedAt,
            'dictionary' => $dictionary,
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/i18n/public-dictionary",
     *     summary="Obter dicionário i18n público para uma categoria específica",
     *     tags={"I18n"},
     *     @OA\Parameter(
     *         name="category_id",
     *         in="query",
     *         required=true,
     *         description="ID da categoria/nicho",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="locale",
     *         in="query",
     *         required=false,
     *         description="Locale desejado (ex: pt-BR)",
     *         @OA\Schema(type="string", example="pt-BR")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Dicionário i18n para a categoria informada",
     *         @OA\JsonContent(
     *             @OA\Property(property="category_id", type="integer", example=1),
     *             @OA\Property(property="locale", type="string", example="pt-BR"),
     *             @OA\Property(property="updated_at", type="string", format="date-time"),
     *             @OA\Property(
     *                 property="dictionary",
     *                 type="object",
     *                 additionalProperties=true,
     *                 example={"entities": {"client": {"singular": "Cliente", "plural": "Clientes"}}}
     *             )
     *         )
     *     )
     * )
     */
    public function publicDictionary(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'locale' => 'sometimes|string|max:10',
        ]);

        $locale = $validated['locale'] ?? 'pt-BR';
        $categoryId = (int) $validated['category_id'];

        $global = CategoryTranslation::query()
            ->whereNull('category_id')
            ->where('locale', $locale)
            ->first();

        $category = CategoryTranslation::query()
            ->where('category_id', $categoryId)
            ->where('locale', $locale)
            ->first();

        $dictionary = $this->arrayMergeRecursiveDistinct(
            $global?->dictionary ?? [],
            $category?->dictionary ?? []
        );

        $updatedAt = $category?->updated_at ?? $global?->updated_at;

        return response()->json([
            'category_id' => $categoryId,
            'locale' => $locale,
            'updated_at' => $updatedAt,
            'dictionary' => $dictionary,
        ]);
    }

    private function arrayMergeRecursiveDistinct(array $base, array $replacements): array
    {
        foreach ($replacements as $key => $value) {
            if (is_array($value) && isset($base[$key]) && is_array($base[$key])) {
                $base[$key] = $this->arrayMergeRecursiveDistinct($base[$key], $value);
            } else {
                $base[$key] = $value;
            }
        }

        return $base;
    }
}
