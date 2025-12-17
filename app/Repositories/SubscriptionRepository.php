<?php

namespace App\Repositories;

use App\Models\Subscription;

class SubscriptionRepository
{
    protected $model;
    
    public function __construct(Subscription $subscription)
    {
        $this->model = $subscription;
    }
    
    public function getAllPaginated(int $perPage = 15, string $sortBy = 'created_at', string $order = 'desc')
    {
        return $this->model->with('subscriber')
            ->orderBy($sortBy, $order)
            ->paginate($perPage);
    }
    
    public function findById(string $id): ?Subscription
    {
        return $this->model->with('subscriber')->find($id);
    }
    
    public function findByIdOrFail(string $id): Subscription
    {
        return $this->model->with('subscriber')->findOrFail($id);
    }
    
    public function create(array $data): Subscription
    {
        return $this->model->create($data);
    }
    
    public function update(string $id, array $data): bool
    {
        $subscription = $this->findByIdOrFail($id);
        return $subscription->update($data);
    }
    
    public function delete(string $id): bool
    {
        $subscription = $this->findByIdOrFail($id);
        return $subscription->delete();
    }
    
    public function getBySubscriberId(string $subscriberId)
    {
        return $this->model->where('subscriber_id', $subscriberId)
            ->with('subscriber')
            ->get();
    }
}