<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Expense;
use App\Models\Product;
use App\Models\User;
use App\Services\SaleService;
use App\Services\StockService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(SaleService $sales, StockService $stock): void
    {
        $user = User::updateOrCreate(
            ['email' => 'demo@bukuwaroeng.test'],
            ['name' => 'Warung Bu Sari', 'password' => Hash::make('password'), 'email_verified_at' => now()],
        );
        Auth::setUser($user); // semua data demo menjadi milik akun ini

        if (Product::exists()) {
            return; // sudah pernah di-seed
        }

        $cats = collect(['Sembako', 'Minuman', 'Jajanan', 'Kebutuhan rumah'])
            ->mapWithKeys(fn ($n) => [$n => Category::create(['name' => $n])->id]);

        // nama, kategori, satuan, beli, jual, stok awal, minimum
        $rows = [
            ['Beras 5 kg', 'Sembako', 'karung', 62000, 68000, 20, 5],
            ['Minyak goreng 1 L', 'Sembako', 'botol', 16500, 18500, 30, 8],
            ['Gula pasir 1 kg', 'Sembako', 'kg', 15000, 17000, 25, 6],
            ['Telur ayam', 'Sembako', 'kg', 26000, 29000, 20, 5],
            ['Mi instan', 'Sembako', 'bungkus', 2800, 3500, 120, 30],
            ['Kopi sachet', 'Minuman', 'sachet', 1200, 2000, 150, 40],
            ['Teh botol', 'Minuman', 'botol', 3500, 5000, 48, 12],
            ['Air mineral 600 ml', 'Minuman', 'botol', 2200, 3500, 72, 24],
            ['Keripik singkong', 'Jajanan', 'bungkus', 4500, 6500, 40, 10],
            ['Sabun cuci piring', 'Kebutuhan rumah', 'botol', 7000, 9500, 15, 5],
        ];

        $products = collect($rows)->map(function ($r) use ($cats, $stock) {
            $p = Product::create([
                'category_id' => $cats[$r[1]], 'name' => $r[0], 'unit' => $r[2],
                'buy_price' => $r[3], 'sell_price' => $r[4], 'stock' => 0, 'min_stock' => $r[6],
            ]);
            $stock->move($p->id, StockService::IN, $r[5], 'Stok awal');

            return $p;
        });

        // 25 hari penjualan contoh.
        mt_srand(2026);
        for ($d = 24; $d >= 0; $d--) {
            $date = today()->subDays($d)->toDateString();
            for ($t = 0, $n = mt_rand(2, 5); $t < $n; $t++) {
                $items = [];
                foreach ($products->random(mt_rand(1, 3)) as $p) {
                    $qty = mt_rand(1, 4);
                    if ($p->fresh()->stock >= $qty) {
                        $items[] = ['product_id' => $p->id, 'quantity' => $qty];
                    }
                }
                if ($items) {
                    $sales->create($items, $date);
                }
            }
            if ($d % 6 === 0) {
                Expense::create(['spent_on' => $date, 'category' => 'Belanja barang', 'description' => 'Kulakan pasar', 'amount' => mt_rand(8, 15) * 50000]);
            }
        }
        Expense::create(['spent_on' => today()->startOfMonth()->toDateString(), 'category' => 'Listrik, air, gas', 'description' => 'Token listrik', 'amount' => 150000]);
        Expense::create(['spent_on' => today()->toDateString(), 'category' => 'Transport', 'description' => 'Ongkos ke pasar', 'amount' => 25000]);

        // Stok opname: beberapa barang ternyata hampir habis, supaya peringatan stok langsung terlihat.
        foreach (['Telur ayam' => 3, 'Gula pasir 1 kg' => 4, 'Teh botol' => 6] as $name => $actual) {
            $stock->move($products->firstWhere('name', $name)->id, StockService::ADJUSTMENT, $actual, 'Stok opname');
        }
    }
}
