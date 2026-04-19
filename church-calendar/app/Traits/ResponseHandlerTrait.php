<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

trait ResponseHandlerTrait
{
    protected function respond(Request $request, mixed $data, ?string $inertiaPage = null, int $status = 200): \Illuminate\Http\Response|JsonResponse|Response
    {
        if ($this->isApiRequest($request)) {
            return response()->json($data, $status);
        }

        return Inertia::render($inertiaPage, $data)->withStatus($status);
    }

    protected function respondSuccess(Request $request, string $message, mixed $data = null, ?string $inertiaPage = null): \Illuminate\Http\Response|JsonResponse|Response
    {
        $response = ['message' => $message];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return $this->respond($request, $response, $inertiaPage);
    }

    protected function respondError(Request $request, string $message, int $status = 422, ?string $inertiaPage = null): \Illuminate\Http\Response|JsonResponse|Response
    {
        return $this->respond($request, ['error' => $message], $inertiaPage, $status);
    }

    protected function isApiRequest(Request $request): bool
    {
        return $request->expectsJson() || $request->is('api/*');
    }
}
