<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;
use Illuminate\Support\Str;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payment_methods = [
            'Cash',
            'Credit Card',
            'Cheque',
            'Point Of Sale',
            'Automated Teller Machines',
            'Mobile Payment System',
        ];

        foreach ($payment_methods as $payment_method) {
            PaymentMethod::Create([
                'name' => $payment_method,
                'slug' => Str::slug($payment_method)
            ]);
        }
    }
}
