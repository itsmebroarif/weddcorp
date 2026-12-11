<?php

namespace App\Modules\Leads\Http\Controllers\Api;

use App\Core\Http\Controllers\Controller;
use App\Modules\Leads\Http\Requests\IncomingLeadRequest;
use App\Modules\Leads\Services\LeadAutomationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

/**
 * Endpoint webhook lead `POST /api/v1/leads/incoming` (prd.md B4/M1-11).
 *
 * - duplikat → 200, lead baru → 201, validasi gagal → 422, gagal total → 500
 *   (tanpa stack trace).
 */
class LeadWebhookController extends Controller
{
    public function __construct(private readonly LeadAutomationService $leads) {}

    public function store(IncomingLeadRequest $request): JsonResponse
    {
        try {
            $result = $this->leads->handle($request->validated());
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json(['message' => 'Kesalahan internal server.'], 500);
        }

        $statusCode = ($result['duplicate'] ?? false) === true ? 200 : 201;

        return response()->json([
            'success' => true,
            'data' => $result,
        ], $statusCode);
    }
}
