<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        // $admin = User::where('email', 'admin@example.com')->first();
        // $employee = User::where('email', 'employee@example.com')->first();

        // $demoCustomers = [
        //     ['name' => 'محمد أحمد - معرض الهواتف الذكية', 'phone' => '0599123456'],
        //     ['name' => 'سامر خليل - متجر الجوال', 'phone' => '0598765432'],
        //     ['name' => 'أبو يوسف للاتصالات', 'phone' => null],
        //     ['name' => 'شركة النور للجوالات', 'phone' => '0597001122'],
        //     ['name' => 'مكتب الرازي للهاتف', 'phone' => '0596543210'],
        // ];

        // foreach ($demoCustomers as $i => $data) {
        //     $customer = Customer::create([
        //         'name' => $data['name'],
        //         'phone' => $data['phone'],
        //         'notes' => 'زبون تجريبي تم إنشاؤه عبر Seeder',
        //         'created_by' => $admin?->id,
        //     ]);

        //     // حركات توريد على عدة أيام مختلفة
        //     for ($d = 0; $d < 3; $d++) {
        //         Transaction::create([
        //             'customer_id' => $customer->id,
        //             'user_id' => $d % 2 === 0 ? $admin?->id : $employee?->id,
        //             'phone_count' => $count = rand(2, 10),
        //             'phone_price' => $price = rand(80, 250),
        //             'amount' => $count * $price,
        //             'transaction_date' => now()->subDays($d * 3 + $i),
        //             'notes' => 'توريد دفعة هواتف',
        //         ]);
        //     }

        //     // دفعة سداد جزئية
        //     Payment::create([
        //         'customer_id' => $customer->id,
        //         'user_id' => $admin?->id,
        //         'amount' => rand(100, 500),
        //         'payment_date' => now()->subDays($i),
        //         'notes' => 'دفعة سداد جزئية',
        //     ]);
        // }
    }
}