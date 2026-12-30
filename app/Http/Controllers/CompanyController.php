<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyRequest;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class CompanyController extends Controller
{
    public function __construct(private CompanyService $service) {}

    public function show(Request $request): JsonResponse
    {
        $company = $request->user()->company()->firstOrFail();
        Gate::authorize('view', $company);

        return response()->json($company);
    }

    public function store(CompanyRequest $request): JsonResponse
    {
        return response()->json($this->service->create($request->user(), $request->validated()), 201);
    }

    public function update(CompanyRequest $request): JsonResponse
    {
        return response()->json($this->service->update($request->user()->company, $request->validated()));
    }

    public function destroy(Request $request): Response
    {
        $company = $request->user()->company()->firstOrFail();
        Gate::authorize('delete', $company);
        $company->delete();

        return response()->noContent();
    }
}
