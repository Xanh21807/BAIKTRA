<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'email' => 'admin@restaurant.com',
                'password' => Hash::make('admin123'),
                'full_name' => 'Admin User',
                'phone_number' => '0901234567',
                'address' => '123 Admin Street, HCMC',
                'is_admin' => true,
                'loyalty_points' => 0,
            ],
            [
                'email' => 'nguyen.vana@email.com',
                'password' => Hash::make('password123'),
                'full_name' => 'Nguyễn Văn A',
                'phone_number' => '0912345678',
                'address' => '45 Nguyễn Huệ, Q1, HCMC',
                'loyalty_points' => 1500,
            ],
            [
                'email' => 'tran.thib@email.com',
                'password' => Hash::make('password123'),
                'full_name' => 'Trần Thị B',
                'phone_number' => '0923456789',
                'address' => '78 Lê Lợi, Q1, HCMC',
                'loyalty_points' => 2000,
            ],
            [
                'email' => 'le.vanc@email.com',
                'password' => Hash::make('password123'),
                'full_name' => 'Lê Văn C',
                'phone_number' => '0934567890',
                'address' => '12 Trần Hưng Đạo, Q5, HCMC',
                'loyalty_points' => 500,
            ],
            [
                'email' => 'pham.thid@email.com',
                'password' => Hash::make('password123'),
                'full_name' => 'Phạm Thị D',
                'phone_number' => '0945678901',
                'address' => '90 Võ Văn Tần, Q3, HCMC',
                'loyalty_points' => 3000,
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}
