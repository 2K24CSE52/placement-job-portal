<?php

namespace App\Http\Controllers;

use App\Http\Requests\OpportunityRequest;
use App\Models\Opportunity;
use App\Services\OpportunityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class OpportunityController extends Controller
{
    public function __construct(private OpportunityService $service) {}

    public function index(): JsonResponse
    {
        return response()->json(Opportunity::active()->with(['company', 'skills'])->latest()->paginate(15));
    }

    public function show(Opportunity $opportunity): JsonResponse
    {
        Gate::authorize('view', $opportunity);

        return response()->json($opportunity->load(['company', 'skills']));
    }

    public function store(OpportunityRequest $request): JsonResponse
    {
        return response()->json($this->service->create($request->user()->company, $request->validated()), 201);
    }

    public function update(OpportunityRequest $request, Opportunity $opportunity): JsonResponse
    {
        return response()->json($this->service->update($opportunity, $request->validated()));
    }

    public function destroy(Opportunity $opportunity): Response
    {
        Gate::authorize('delete', $opportunity);
        $opportunity->delete();

        return response()->noContent();
    }
}
