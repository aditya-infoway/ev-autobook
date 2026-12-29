<?php

// =====================================================
// FILE: app/Http/Controllers/MarketingController.php
// =====================================================

namespace App\Http\Controllers;

use App\Models\Marketingtemplates;
use App\Models\UserCompany;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class MarketingController extends Controller
{
    /** Blade view */
    public function index()
    {
        $companyId = Session::get('companyId');
        $company = UserCompany::where('companyId', $companyId)
            ->whereHas('years', fn ($years) => $years->where('companyyear.id', Session::get('companyyearId')))
            ->first();
        return view('pages.marketing_template', compact('company'));
    }

    /** GET /marketing/templates — list all templates for current user */
    public function list(): JsonResponse
    {
        $companyId = Session::get('companyId');

        $templates = Marketingtemplates::where('companyId', $companyId)
            ->orderByDesc('created')
            ->get(['id', 'name', 'html', 'design_json', 'download_count', 'created', 'updated']);

        $totalDownloads = Marketingtemplates::where('companyId', $companyId)
            ->sum('download_count');

        return response()->json([
            'success'         => true,
            'templates'       => $templates,
            'total_downloads' => $totalDownloads,
        ]);
    }

    /** POST /marketing/templates — create new template */
    public function store(Request $request): JsonResponse
    {
        $companyId = Session::get('companyId');

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'html'        => 'nullable|string',
            'design_json' => 'nullable|string',
        ]);

        $template = Marketingtemplates::create([
            'companyId'   => $companyId,
            'name'        => $validated['name'],
            'html'        => $validated['html'] ?? null,
            'design_json' => $validated['design_json'] ?? null,
        ]);

        return response()->json([
            'success'  => true,
            'message'  => 'Template saved successfully!',
            'template' => $template,
        ], 201);
    }

    /** PUT /marketing/templates/{id} — update existing template */
    public function update(Request $request, $id): JsonResponse
    {
        $companyId = Session::get('companyId');

        $template = Marketingtemplates::where('id', $id)
            ->where('companyId', $companyId)
            ->firstOrFail();

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'html'        => 'nullable|string',
            'design_json' => 'nullable|string',
        ]);

        $template->update([
            'name'        => $validated['name'],
            'html'        => $validated['html'] ?? $template->html,
            'design_json' => $validated['design_json'] ?? $template->design_json,
        ]);

        return response()->json([
            'success'  => true,
            'message'  => 'Template updated successfully!',
            'template' => $template,
        ]);
    }

    /** DELETE /marketing/templates/{id} */
    public function destroy($id): JsonResponse
    {
        $companyId = Session::get('companyId');

        $template = Marketingtemplates::where('id', $id)
            ->where('companyId', $companyId)
            ->firstOrFail();

        $template->delete();

        return response()->json([
            'success' => true,
            'message' => 'Template deleted successfully.',
        ]);
    }

    /** POST /marketing/templates/{id}/download — increment download counter */
    public function incrementDownload($id): JsonResponse
    {
        $companyId = Session::get('companyId');

        $template = Marketingtemplates::where('id', $id)
            ->where('companyId', $companyId)
            ->firstOrFail();

        $template->increment('download_count');

        return response()->json(['success' => true]);
    }
}
