<?php

namespace App\Services;

use App\Models\Subscriber;
use Illuminate\Pagination\LengthAwarePaginator;

class SubscriberService
{
    public function getAll(array $params): LengthAwarePaginator
    {
        $perPage = $params['per_page'] ?? 15;
        $sortBy = $params['sort_by'] ?? 'created_at';
        $order = $params['order'] ?? 'desc';
        
        return Subscriber::with('subscriptions')
            ->orderBy($sortBy, $order)
            ->paginate($perPage);
    }
    
    public function getById(string $id): Subscriber
    {
        return Subscriber::with('subscriptions')->findOrFail($id);
    }
    
    public function create(array $data): Subscriber
    {
        return Subscriber::create($data);
    }
    
    public function update(string $id, array $data): Subscriber
    {
        $subscriber = Subscriber::findOrFail($id);
        $subscriber->update($data);
        return $subscriber->fresh()->load('subscriptions');
    }
    
    public function delete(string $id): bool
    {
        $subscriber = Subscriber::findOrFail($id);
        return $subscriber->delete();
    }
}