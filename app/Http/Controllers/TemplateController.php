<?php

namespace App\Http\Controllers;

use App\Models\SmsTemplate;
use App\Services\TemplateParser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class TemplateController extends Controller
{
    protected TemplateParser $templateParser;

    public function __construct(TemplateParser $templateParser)
    {
        $this->templateParser = $templateParser;
    }

    /**
     * List templates
     */
    public function index(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        $query = SmsTemplate::where('user_id', $user->id);

        if ($request->has('active')) {
            $query->where('is_active', $request->get('active'));
        }

        $perPage = min($request->get('per_page', 20), 100);
        $templates = $query->orderBy('name')->paginate($perPage);

        return response()->json(['templates' => $templates]);
    }

    /**
     * Create template
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'content' => 'required|string|max:1600',
                'is_active' => 'nullable|boolean',
            ]);

            // Extract variables from content
            $variables = $this->templateParser->extractVariables($validated['content']);

            $template = SmsTemplate::create([
                'user_id' => Auth::id(),
                'name' => $validated['name'],
                'content' => $validated['content'],
                'variables' => $variables,
                'is_active' => $validated['is_active'] ?? true,
            ]);

            return response()->json([
                'success' => true,
                'template' => $template,
            ], 201);

        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        }
    }

    /**
     * Show template
     */
    public function show(int $id): JsonResponse
    {
        $user = Auth::user();
        $template = SmsTemplate::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return response()->json(['template' => $template]);
    }

    /**
     * Update template
     */
    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $user = Auth::user();
            $template = SmsTemplate::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            $validated = $request->validate([
                'name' => 'sometimes|string|max:100',
                'content' => 'sometimes|string|max:1600',
                'is_active' => 'nullable|boolean',
            ]);

            // Update variables if content changed
            if (array_key_exists('content', $validated)) {
                $validated['variables'] = $this->templateParser->extractVariables($validated['content']);
            }

            $template->update($validated);

            return response()->json([
                'success' => true,
                'template' => $template,
            ]);

        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        }
    }

    /**
     * Delete template
     */
    public function destroy(int $id): JsonResponse
    {
        $user = Auth::user();
        $template = SmsTemplate::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $template->delete();

        return response()->json(['success' => true]);
    }
}
