<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SiteInformation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SiteInformationController extends Controller
{
    public function show(): JsonResponse
    {
        $information = SiteInformation::query()->find(1);

        return response()->json([
            'data' => $information ? [
                'articles' => $information->articles ?? [],
                'runningText' => $information->running_text,
                'speed' => $information->speed,
            ] : null,
            'updated_at' => $information?->updated_at?->toISOString(),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'articles' => ['present', 'array'],
            'articles.*.id' => ['required', 'integer'],
            'articles.*.category' => ['required', 'string', 'max:100'],
            'articles.*.title' => ['required', 'string', 'max:500'],
            'articles.*.summary' => ['required', 'string', 'max:10000'],
            'articles.*.date' => ['required', 'string', 'max:100'],
            'articles.*.image' => ['nullable', 'string', 'max:2000000'],
            'runningText' => ['nullable', 'string', 'max:5000'],
            'speed' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $information = SiteInformation::query()->firstOrNew(['id' => 1]);
        $information->articles = $validated['articles'];
        $information->running_text = $validated['runningText'] ?? '';
        $information->speed = $validated['speed'];
        $information->save();

        return response()->json([
            'message' => 'Informasi berhasil diperbarui.',
            'updated_at' => $information->updated_at?->toISOString(),
        ]);
    }
}
