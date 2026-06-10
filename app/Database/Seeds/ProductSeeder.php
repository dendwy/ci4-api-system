<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'        => 'Laptop Gaming Asus ROG',
                'description' => 'Laptop gaming dengan performa tinggi dan RTX 4080',
                'price'       => 25000000.00,
                'stock'       => 15,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Mouse Wireless Logitech MX Master 3',
                'description' => 'Mouse nirkabel ergonomis untuk produktivitas maksimal',
                'price'       => 1500000.00,
                'stock'       => 50,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Keyboard Mekanikal Keychron K2',
                'description' => 'Keyboard mekanikal wireless dengan desain ringkas',
                'price'       => 1200000.00,
                'stock'       => 30,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ]
        ];

        $this->db->table('products')->insertBatch($data);
    }
}
