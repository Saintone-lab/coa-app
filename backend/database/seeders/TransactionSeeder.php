<?php

namespace Database\Seeders;

use App\Models\ChartOfAccount;
use App\Models\Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    { {
            $data = [
                ['code' => '401', 'desc' => 'Gaji Di Perusahaan A', 'debit' => 0, 'credit' => 5000000, 'date' => '2026-01-01'],
                ['code' => '402', 'desc' => 'Gaji Ketum', 'debit' => 0, 'credit' => 7000000, 'date' => '2026-01-02'],
                ['code' => '602', 'desc' => 'Bensin Anak', 'debit' => 25000, 'credit' => 0, 'date' => '2026-01-10'],
            ];

            foreach ($data as $item) {
                $coa = ChartOfAccount::where('code', $item['code'])->first();

                Transaction::create([
                    'chart_of_account_id' => $coa->id,
                    'desc' => $item['desc'],
                    'debit' => $item['debit'],
                    'credit' => $item['credit'],
                    'date' => $item['date'],
                ]);
            }
        }
    }
}
