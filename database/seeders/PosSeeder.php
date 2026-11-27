<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\User;

class PosSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['id' => 1, 'full_name' => "Monkey D'Luffey", 'email' => 'monkeey@gmail.com', 'phone' => '+63 999-888-7777'],
            ['id' => 2, 'full_name' => 'Druid Monkey', 'email' => 'druid@yahoo.com', 'phone' => '+63 666-777-8888'],
            ['id' => 3, 'full_name' => 'Monkey Buceneer', 'email' => 'grapes@gmail.com', 'phone' => '+63 111-222-3333'],
            ['id' => 4, 'full_name' => 'Papa Meat', 'email' => 'meat@papa.com', 'phone' => '+63 444-555-6666'],
            ['id' => 5, 'full_name' => 'Mer-Monkey', 'email' => 'water@monkey.com', 'phone' => '+63 777-888-9999'],
        ];
        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        $users = [
            ['id' => 1, 'username' => 'abbythegre4t', 'full_name' => 'Abby Abinuman', 'role' => 'Developer'],
            ['id' => 2, 'username' => 'uradmin', 'full_name' => 'Lotso Toy', 'role' => 'Administrator'],
            ['id' => 3, 'username' => 'ruby_the_cat', 'full_name' => 'Ruby Abinuman', 'role' => 'Network Engineer'],
            ['id' => 4, 'username' => 'btd6_isc00l', 'full_name' => 'Tom Hardy', 'role' => 'Game Designer'],
            ['id' => 5, 'username' => 'daRT_monke', 'full_name' => 'Quincy Monkey', 'role' => 'Primary Monkey'],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}