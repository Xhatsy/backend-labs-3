<?php

namespace Database\Seeders;

use App\Models\Subscriber;
use App\Models\Subscription;
use Illuminate\Database\Seeder;

class SubscriptionSeeder extends Seeder
{
    public function run(): void
    {
        $subscribers = Subscriber::all();
        
        foreach ($subscribers as $subscriber) {
            Subscription::factory(rand(1, 5))->create([
                'subscriber_id' => $subscriber->id,
            ]);
        }
        
        $totalSubscriptions = Subscription::count();
        echo "Создано $totalSubscriptions подписок\n";
    }
}