<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BulkMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('ALTER TABLE members SET UNLOGGED;');
        DB::statement('ALTER TABLE members SET (autovacuum_enabled = false);');

        $startTime = microtime(true);

        DB::connection()->disableQueryLog();

        $totalMembers = 1_000_000;

        $batchSize = 10_000;

        $now = date('Y-m-d H:i:s');

        $batches = ceil($totalMembers / $batchSize);

        for ($batch = 0; $batch < $batches; $batch++) {
            $batchData = [];
            $currentBatchSize = min($batchSize, $totalMembers - ($batch * $batchSize));

            for ($i = 0; $i < $currentBatchSize; $i++) {
                $year = mt_rand(1950, 2010);
                $month = mt_rand(1, 12);
                $day = mt_rand(1, 28);

                $no = (($batch * $batchSize) + $i + 1);

                $batchData[] = [
                    'name' => 'Ad'.$no,
                    'surname' => 'Soyad'.$no,
                    'email' => 'member' . $no . '@test.com',
                    'birthdate' => $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($day, 2, '0', STR_PAD_LEFT),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            DB::table('members')->insert($batchData);

            unset($batchData);

            echo ($batch + 1) * $batchSize . "\n";
        }

        $endTime = microtime(true);

        $duration = $endTime - $startTime;

        echo "Total time: " . number_format($duration, 2) . " seconds\n";

        DB::statement('ALTER TABLE members SET LOGGED;');
        DB::statement('ALTER TABLE members SET (autovacuum_enabled = true);');
        DB::statement('ANALYZE members;');

    }
}
