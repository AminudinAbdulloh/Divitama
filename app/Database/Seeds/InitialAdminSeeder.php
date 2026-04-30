<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialAdminSeeder extends Seeder
{
    public function run()
    {
        $db = db_connect();

        $email = 'admin@divitama.co.id';
        $existing = $db->table('admin_users')->getWhere(['email' => $email])->getRowArray();
        if ($existing) {
            return;
        }

        $builder = $db->table('admin_users');
        $builder->insert([
            'name'          => 'Admin',
            'email'         => $email,
            'password_hash' => password_hash('admin123', PASSWORD_BCRYPT),
            'role'          => 'admin',
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => null,
        ]);
    }
}

