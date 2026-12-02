<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Hanya izin milik auth-ep. Tambahkan izin project di sini, mis. 'event' => ['create', 'read'].
     *
     * @var array<string, array<int, string>> resource => actions
     */
    private const CATALOG = [
        'permission' => ['read'],
        'role' => ['create', 'delete', 'read', 'update'],
        'user' => ['create', 'delete', 'read', 'update'],
    ];

    public function run(): void
    {
        foreach (self::CATALOG as $resource => $actions) {
            foreach ($actions as $action) {
                Permission::firstOrCreate(['name' => "{$resource}.{$action}"]);
            }
        }
    }
}
