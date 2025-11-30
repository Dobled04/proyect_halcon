<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition()
    {
        return [
            'order_number' => $this->faker->unique()->bothify('ORD-#####'),
            'customer_number' => $this->faker->bothify('CUST-###'),
            'status' => $this->faker->randomElement(['pending','processing','shipped','delivered','cancelled']),
            'notes' => $this->faker->optional()->sentence(),
            'total' => $this->faker->randomFloat(2, 10, 500),
        ];
    }
}
