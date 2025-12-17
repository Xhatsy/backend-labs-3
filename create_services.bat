# 1. Создать Services
docker exec laravel-php bash -c "mkdir -p app/Services && cat > app/Services/SubscriberService.php << 'EOF'
<?php
namespace App\Services;
use App\Models\Subscriber;
use Illuminate\Pagination\LengthAwarePaginator;
class SubscriberService {
    public function getAll(array \$params): LengthAwarePaginator {
        \$perPage = \$params['per_page'] ?? 15;
        \$sortBy = \$params['sort_by'] ?? 'created_at';
        \$order = \$params['order'] ?? 'desc';
        return Subscriber::with('subscriptions')
            ->orderBy(\$sortBy, \$order)
            ->paginate(\$perPage);
    }
    public function getById(string \$id): Subscriber {
        return Subscriber::with('subscriptions')->findOrFail(\$id);
    }
    public function create(array \$data): Subscriber {
        return Subscriber::create(\$data);
    }
    public function update(string \$id, array \$data): Subscriber {
        \$subscriber = Subscriber::findOrFail(\$id);
        \$subscriber->update(\$data);
        return \$subscriber->fresh()->load('subscriptions');
    }
    public function delete(string \$id): bool {
        \$subscriber = Subscriber::findOrFail(\$id);
        return \$subscriber->delete();
    }
}
EOF"

# 2. Создать SubscriptionService
docker exec laravel-php bash -c "cat > app/Services/SubscriptionService.php << 'EOF'
<?php
namespace App\Services;
use App\Models\Subscription;
use Illuminate\Pagination\LengthAwarePaginator;
class SubscriptionService {
    public function getAll(array \$params): LengthAwarePaginator {
        \$perPage = \$params['per_page'] ?? 15;
        \$sortBy = \$params['sort_by'] ?? 'created_at';
        \$order = \$params['order'] ?? 'desc';
        \$query = Subscription::with('subscriber');
        if (isset(\$params['expired_before'])) {
            \$query->where('expired_at', '<=', \$params['expired_before']);
        }
        if (isset(\$params['expired_after'])) {
            \$query->where('expired_at', '>=', \$params['expired_after']);
        }
        return \$query->orderBy(\$sortBy, \$order)->paginate(\$perPage);
    }
    public function getById(string \$id): Subscription {
        return Subscription::with('subscriber')->findOrFail(\$id);
    }
    public function create(array \$data): Subscription {
        return Subscription::create(\$data);
    }
    public function update(string \$id, array \$data): Subscription {
        \$subscription = Subscription::findOrFail(\$id);
        \$subscription->update(\$data);
        return \$subscription->fresh()->load('subscriber');
    }
    public function delete(string \$id): bool {
        \$subscription = Subscription::findOrFail(\$id);
        return \$subscription->delete();
    }
}
EOF"

# 3. Проверить создание
docker exec laravel-php ls -la app/Services/