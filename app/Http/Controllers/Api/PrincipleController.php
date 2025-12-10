<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Principle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PrincipleController extends Controller
{
    /**
     * GET /principles
     * Urutkan berdasarkan sort_order untuk konsistensi tampilan.
     */
    public function index(): JsonResponse
    {
        $principles = Principle::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return $this->successResponse($principles, 'Daftar principle berhasil diambil.');
    }

    /**
     * GET /principles/{principle}
     */
    public function show(Principle $principle): JsonResponse
    {
        return $this->successResponse($principle, 'Detail principle berhasil diambil.');
    }

    /**
     * POST /principles
     */
    public function store(Request $request): JsonResponse
    {
        $data = $this->validateData($request);
        $sanitized = $this->sanitizeInput($data);
        $principle = Principle::create($sanitized);

        return $this->successResponse($principle, 'Principle berhasil dibuat.', 201);
    }

    /**
     * PUT/PATCH /principles/{principle}
     */
    public function update(Request $request, Principle $principle): JsonResponse
    {
        $data = $this->validateData($request, $principle->id);
        $sanitized = $this->sanitizeInput($data);

        $principle->update($sanitized);

        return $this->successResponse($principle, 'Principle berhasil diperbarui.');
    }

    /**
     * DELETE /principles/{principle}
     */
    public function destroy(Principle $principle): JsonResponse
    {
        $principle->delete();

        return $this->successResponse(null, 'Principle berhasil dihapus.');
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => [
                $request->isMethod('post') ? 'required' : 'sometimes',
                'string',
                'max:255',
                Rule::unique('principles', 'title')->ignore($ignoreId),
            ],
            'image_url' => [
                $request->isMethod('post') ? 'required' : 'sometimes',
                'url',
                'max:2048',
            ],
            'icon_svg' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]);
    }

    /**
     * Sanitasi ringan untuk mencegah script injection.
     */
    private function sanitizeInput(array $data): array
    {
        $data['title'] = strip_tags($data['title']);
        $data['description'] = isset($data['description'])
            ? Str::of($data['description'])->stripTags()->value()
            : null;

        // Batasi icon_svg hanya ke konten SVG agar preview tetap aman
        if (isset($data['icon_svg'])) {
            $svg = trim($data['icon_svg']);
            $data['icon_svg'] = Str::contains($svg, '<svg') ? $svg : null;
        }

        return $data;
    }

    private function successResponse(mixed $data, string $message, int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }
}
