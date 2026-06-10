<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run()
    {
        $orderData = [
            'user_id'      => 1,
            'status'       => 'pending',
            'total_amount' => 26500000.00, 
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ];

        $this->db->table('orders')->insert($orderData);
        $orderId = $this->db->insertID();

        $orderItemsData = [
            [
                'order_id'   => $orderId,
                'product_id' => 1, 
                'quantity'   => 1,
                'price'      => 25000000.00,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'order_id'   => $orderId,
                'product_id' => 2,
                'quantity'   => 1,
                'price'      => 1500000.00,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]
        ];

        $this->db->table('order_items')->insertBatch($orderItemsData);
    }
}
