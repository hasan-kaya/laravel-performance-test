<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class PerformanceTestController extends Controller
{
    public function test()
    {
        $startTime = microtime(true);

        DB::connection()->disableQueryLog();

        echo '<pre>';

        echo "Step 1: Fetching 1,000,000 members from database:\n";
        $fetchStart = microtime(true);
        $members = DB::select('SELECT id, name, surname, birthdate FROM members ORDER BY id');
        $fetchEnd = microtime(true);
        $fetchDuration = $fetchEnd - $fetchStart;
        echo "Members fetched\n\n";

        echo "Step 2: Calculating ages for all members in PHP\n";
        $ageCalcStart = microtime(true);
        $today = new \DateTime('today');
        $totalAge = 0;
        $memberCount = count($members);
        $ages = array_fill(0, $memberCount, 0);
        foreach ($members as $i => $member) {
            $birthdate = new \DateTime($member->birthdate);
            $age = $today->diff($birthdate)->y;
            $totalAge += $age;
            $ages[$i] = $age;
        }
        $ageCalcEnd = microtime(true);
        $ageCalcDuration = $ageCalcEnd - $ageCalcStart;
        echo "Ages calculated\n\n";

        echo "Step 3: Calculating average age\n";
        $averageAge = $totalAge / $memberCount;
        echo "Average age: " . number_format($averageAge, 2) . "\n\n";

        echo "Step 4: Selecting 50 random members\n";
        $randomStart = microtime(true);
        $randomIds = array_map(fn() => mt_rand(1, 1_000_000), range(1, 50));
        $memberMap = array_column($members, null, 'id');
        echo "Selected members:\n";
        $output = '';
        foreach ($randomIds as $id) {
            if (isset($memberMap[$id])) {
                $member = $memberMap[$id];
                $output .= $member->name . ' ' . $member->surname . "\n";
            }
        }
        echo $output . "\n";
        $randomEnd = microtime(true);
        $randomDuration = $randomEnd - $randomStart;

        $endTime = microtime(true);

        $totalDuration = $endTime - $startTime;

        echo "PERFORMANCE TEST RESULTS:\n";
        echo "Total time: " . number_format($totalDuration, 2) . " seconds\n";
        echo "\nBreakdown:\n";
        echo "- Database fetch: " . number_format($fetchDuration, 2) . "s (" . number_format(($fetchDuration / $totalDuration) * 100, 1) . "%)\n";
        echo "- Age calculation: " . number_format($ageCalcDuration, 2) . "s (" . number_format(($ageCalcDuration / $totalDuration) * 100, 1) . "%)\n";
        echo "- Random selection: " . number_format($randomDuration, 4) . "s (" . number_format(($randomDuration / $totalDuration) * 100, 1) . "%)\n";

        echo '</pre>';

        return;
    }
}
