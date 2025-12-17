<?php

namespace App\Http\Controllers;

use App\Services\SubscriptionService;
use App\Http\Requests\StoreSubscriptionRequest;
use App\Http\Requests\UpdateSubscriptionRequest;
use Illuminate\Http\JsonResponse;

class SubscriptionController extends Controller
{
    public function __construct(
        private SubscriptionService $service
    ) {}
    
    public function index(): JsonResponse
    {
        $subscriptions = $this->service->getAll(request()->all());
        
        return response()->json([
            'data' => $subscriptions->items(),
            'meta' => [
                'current_page' => $subscriptions->currentPage(),
                'from' => $subscriptions->firstItem(),
                'last_page' => $subscriptions->lastPage(),
                'per_page' => $subscriptions->perPage(),
                'to' => $subscriptions->lastItem(),
                'total' => $subscriptions->total(),
            ],
            'links' => [
                'first' => $subscriptions->url(1),
                'last' => $subscriptions->url($subscriptions->lastPage()),
                'prev' => $subscriptions->previousPageUrl(),
                'next' => $subscriptions->nextPageUrl(),
            ]
        ]);
    }
    
    public function store(StoreSubscriptionRequest $request): JsonResponse
    {
        $subscription = $this->service->create($request->validated());
        
        return response()->json([
            'message' => 'Subscription created successfully',
            'data' => $subscription->load('subscriber')
        ], 201);
    }
    
    public function show(string $id): JsonResponse
    {
        $subscription = $this->service->getById($id);
        
        return response()->json([
            'data' => $subscription
        ]);
    }
    
    public function update(UpdateSubscriptionRequest $request, string $id): JsonResponse
    {
        $subscription = $this->service->update($id, $request->validated());
        
        return response()->json([
            'message' => 'Subscription updated successfully',
            'data' => $subscription
        ]);
    }
    
    public function destroy(string $id): JsonResponse
    {
        $this->service->delete($id);
        
        return response()->json(null, 204);
    }
}