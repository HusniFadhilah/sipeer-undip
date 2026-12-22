<?php

namespace App\Http\Controllers;

use App\Models\NewsletterTemplate;
use App\Services\NewsletterBlockRenderer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;

class NewsletterTemplateController extends Controller
{
    public function store(Request $request, NewsletterBlockRenderer $renderer): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:newsletter_templates,name'],
            'blocks_json' => ['required', 'string', 'max:500000'],
            'style_json' => ['nullable', 'string', 'max:20000'],
        ]);

        try {
            $blocks = $renderer->normalize(json_decode($validated['blocks_json'], true));
        } catch (InvalidArgumentException $exception) {
            return response()->json(['error' => $exception->getMessage()], 422);
        }
        $style = $renderer->normalizeStyle(json_decode((string) ($validated['style_json'] ?? ''), true));

        $template = NewsletterTemplate::create([
            'name' => trim($validated['name']),
            'blocks' => $blocks,
            'style' => $style,
            'is_system' => false,
            'created_by' => Auth::id(),
        ]);

        return response()->json([
            'id' => $template->id,
            'name' => $template->name,
            'blocks' => $template->blocks,
            'style' => $template->style,
        ], 201);
    }

    public function destroy(NewsletterTemplate $newsletterTemplate): JsonResponse
    {
        if ($newsletterTemplate->is_system) {
            return response()->json(['error' => __('app.newsletter_template_system_locked')], 403);
        }

        $newsletterTemplate->delete();

        return response()->json(['ok' => true]);
    }
}
