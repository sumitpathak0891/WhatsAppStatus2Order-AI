<?php

namespace App\Http\Controllers;

use App\Services\N8nWorkflowService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class N8nWorkflowController extends Controller
{
    public function __construct(private readonly N8nWorkflowService $service) {}

    public function index(): View
    {
        $workflows = $this->service->all();

        return view('automation.index', compact('workflows'));
    }

    public function download(string $id): BinaryFileResponse|Response
    {
        $workflow = $this->service->find($id);

        if (! $workflow) {
            abort(404);
        }

        $path = $this->service->getJsonPath($workflow['file']);

        if (! file_exists($path)) {
            return response("Workflow file not found.", 404);
        }

        return response()->download($path, $workflow['file'], [
            'Content-Type' => 'application/json',
        ]);
    }

    public function preview(string $id): JsonResponse
    {
        $workflow = $this->service->find($id);

        if (! $workflow) {
            return response()->json(['error' => 'Workflow not found.'], 404);
        }

        $data = $this->service->preview($workflow['file']);

        if (! $data) {
            return response()->json(['error' => 'Workflow file not found.'], 404);
        }

        return response()->json($data);
    }
}
