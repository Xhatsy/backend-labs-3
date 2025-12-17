<?php

namespace App\Repositories;

use App\Models\Subscriber;
use Illuminate\Pagination\LengthAwarePaginator;

class SubscriberRepository
{
    protected $model;
    
    public function __construct(Subscriber $subscriber)
    {
        $this->model = $subscriber;
    }
    
    public function getAllPaginated(int $perPage = 15, string $sortBy = 'created_at', string $order = 'desc'): LengthAwarePaginator
    {
        return $this->model->with('subscriptions')
            ->orderBy($sortBy, $order)
            ->paginate($perPage);
    }
    
    public function findById(string $id): ?Subscriber
    {
        return $this->model->with('subscriptions')->find($id);
    }
    
    public function findByIdOrFail(string $id): Subscriber
    {
        return $this->model->with('subscriptions')->findOrFail($id);
    }
    
    public function create(array $data): Subscriber
    {
        return $this->model->create($data);
    }
    
    public function update(string $id, array $data): bool
    {
        $subscriber = $this->findByIdOrFail($id);
        return $subscriber->update($data);
    }
    
    public function delete(string $id): bool
    {
        $subscriber = $this->findByIdOrFail($id);
        return $subscriber->delete();
    }
    
    public function getWithSubscriptions(string $id): Subscriber
    {
        return $this->model->with('subscriptions')->findOrFail($id);
    }
}