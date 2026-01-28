<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PaymentGateway;
use Illuminate\Support\Str;

class PaymentGatewaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payment_gateways = [
            'Stripe',
            'PayPal',
            'LendMePay',
            'Sampay',
            'Tumeny',
        ];

        foreach ($payment_gateways as $payment_gateway) {
            PaymentGateway::Create([
                'name' => $payment_gateway,
                'slug' => Str::slug($payment_gateway)
            ]);
        }
    }
}
