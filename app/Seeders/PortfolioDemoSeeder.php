<?php

namespace App\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortfolioDemoSeeder extends Seeder
{
    public function run(): void
    {
        $allowed = app()->environment('testing') ? ':memory:' : database_path('p5_demo.sqlite');
        if (!app()->environment('local', 'testing') || DB::getDriverName() !== 'sqlite' || DB::getDatabaseName() !== $allowed) {
            throw new \RuntimeException('Only the isolated portfolio SQLite database is allowed.');
        }
        $password = app()->environment('testing') ? 'demo-test-only' : env('P5_DEMO_PASSWORD');
        if (!$password) {
            throw new \RuntimeException('Set P5_DEMO_PASSWORD before running the demo seeder.');
        }
        DB::transaction(function () use ($password): void {
            DB::table('account')->updateOrInsert(['username' => 'demo'], [
                'nama' => 'Admin Demo', 'pass' => bcrypt($password), 'kategori' => 'owner',
            ]);
            $menu = [
                ['Kopi susu aren', 23000, 'Kopi'],
                ['Americano dingin', 18000, 'Kopi'],
                ['Latte kayu manis', 28000, 'Kopi'],
                ['Teh persik', 21000, 'Teh'],
                ['Matcha kelapa', 27000, 'Teh'],
                ['Roti pisang', 17000, 'Pastri'],
                ['Kukis cokelat', 14000, 'Pastri'],
            ];
            foreach ($menu as $i => [$name, $price, $category]) {
                DB::table('menu')->updateOrInsert(['id' => $i + 1], [
                    'name' => $name, 'price' => $price, 'category' => $category, 'image' => "demo-$category.svg", 'tipe' => in_array($i, [0, 1, 3, 6], true) ? 'best seller' : null,
                ]);
            }
            DB::table('announcement')->updateOrInsert(['id' => 1], [
                'title' => 'Jam kedai', 'text' => 'Selasa–Minggu · 08.00–20.00',
            ]);
            foreach ([3 => 'Senar Senja', 8 => 'Layar Akhir Pekan'] as $days => $name) {
                DB::table('event')->updateOrInsert(['id' => $days === 3 ? 1 : 2], [
                    'name' => $name, 'category' => $days === 3 ? 'Live Music' : 'Nobar', 'image' => "demo-$days.svg",
                    'time' => today()->addDays($days)->setTime(16, 0),
                ]);
            }
        });
    }
}
