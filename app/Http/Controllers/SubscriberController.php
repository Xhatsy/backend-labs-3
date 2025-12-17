<?php

namespace App\Http\Controllers;

use App\Services\SubscriberService;
use App\Http\Requests\StoreSubscriberRequest;
use App\Http\Requests\UpdateSubscriberRequest;
use Illuminate\Http\JsonResponse;

class SubscriberController extends Controller
{
    public function __construct(
        private SubscriberService $service
    ) {}
    
    public function index(): JsonResponse
    {
        $subscribers = $this->service->getAll(request()->all());
        
        return response()->json([
            'data' => $subscribers->items(),
            'meta' => [
                'current_page' => $subscribers->currentPage(),
                'from' => $subscribers->firstItem(),
                'last_page' => $subscribers->lastPage(),
                'per_page' => $subscribers->perPage(),
                'to' => $subscribers->lastItem(),
                'total' => $subscribers->total(),
            ],
            'links' => [
                'first' => $subscribers->url(1),
                'last' => $subscribers->url($subscribers->lastPage()),
                'prev' => $subscribers->previousPageUrl(),
                'next' => $subscribers->nextPageUrl(),
            ]
        ]);
    }
    
    public function store(StoreSubscriberRequest $request): JsonResponse
    {
        $subscriber = $this->service->create($request->validated());
        
        return response()->json([
            'message' => 'Subscriber created successfully',
            'data' => $subscriber->load('subscriptions')
        ], 201);
    }
    
    public function show(string $id): JsonResponse
    {
        $subscriber = $this->service->getById($id);
        
        return response()->json([
            'data' => $subscriber
        ]);
    }
    
    public function update(UpdateSubscriberRequest $request, string $id): JsonResponse
    {
        $subscriber = $this->service->update($id, $request->validated());
        
        return response()->json([
            'message' => 'Subscriber updated successfully',
            'data' => $subscriber
        ]);
    }
    
    public function destroy(string $id): JsonResponse
    {
        $this->service->delete($id);
        
        return response()->json(null, 204);
    }
}