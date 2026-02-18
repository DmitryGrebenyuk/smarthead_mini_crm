<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketRequest;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    protected TicketService $service;

    public function __construct(TicketService $service)
    {
        $this->service = $service;
    }

    public function index(): JsonResponse
    {
        return response()->json($this->service->listTickets());
    }

    public function store(StoreTicketRequest $request): JsonResponse
    {
        try {
            $ticket = $this->service->createTicket(
                $request->validated(),
                $request->file('files', [])
            );

            return response()->json($ticket, 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function statistics(): JsonResponse
    {
        $stats = $this->service->getStatistics();
        return response()->json($stats);
    }

}
