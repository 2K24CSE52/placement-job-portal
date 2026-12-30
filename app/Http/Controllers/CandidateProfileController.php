<?php

namespace App\Http\Controllers;

use App\Http\Requests\CandidateProfileRequest;
use App\Services\CandidateProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CandidateProfileController extends Controller
{
    public function __construct(private CandidateProfileService $service) {}

    public function show(Request $request): JsonResponse
    {
        abort_unless($request->user()->role === 'candidate', 403);

        return response()->json($request->user()->candidateProfile()->with('skills')->firstOrFail());
    }

    public function store(CandidateProfileRequest $request): JsonResponse
    {
        return response()->json($this->service->save($request->user(), $request->validated()), 201);
    }

    public function update(CandidateProfileRequest $request): JsonResponse
    {
        return response()->json($this->service->save($request->user(), $request->validated()));
    }

    public function destroy(Request $request): Response
    {
        abort_unless($request->user()->role === 'candidate', 403);
        $request->user()->candidateProfile()->firstOrFail()->delete();

        return response()->noContent();
    }
}
