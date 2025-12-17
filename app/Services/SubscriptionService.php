<?php

namespace App\Services;

use App\Models\Subscription;
use Illuminate\Pagination\LengthAwarePaginator;

class SubscriptionService
{
    public function getAll(array $params): LengthAwarePaginator
    {
        $perPage = $params['per_page'] ?? 15;
        $sortBy = $params['sort_by'] ?? 'created_at';
        $order = $params['order'] ?? 'desc';
        
        $query = Subscription::with('subscriber');
        
        if (isset($params['expired_before'])) {
            $query->where('expired_at', '<=', $params['expired_before']);
        }
        
        if (isset($params['expired_after'])) {
            $query->where('expired_at', '>=', $params['expired_after']);
        }
        
        return $query->orderBy($sortBy, $order)->paginate($perPage);
    }
    
    public function getById(string $id): Subscription
    {
        return Subscription::with('subscriber')->findOrFail($id);
    }
    
    public function create(array $data): Subscription
    {
        return Subscription::create($data);
    }
    
    public function update(string $id, array $data): Subscription
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->update($data);
        return $subscription->fresh()->load('subscriber');
    }
    
    public function delete(string $id): bool
    {
        $subscription = Subscription::findOrFail($id);
        return $subscription->delete();
    }
}