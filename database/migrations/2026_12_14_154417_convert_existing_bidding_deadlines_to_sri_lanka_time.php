<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->convertDeadlines('UTC', 'Asia/Colombo');
    }

    public function down(): void
    {
        $this->convertDeadlines('Asia/Colombo', 'UTC');
    }

    private function convertDeadlines(string $fromTimezone, string $toTimezone): void
    {
        DB::table('products')->whereNotNull('bidding_ends_at')->orderBy('id')->chunkById(200, function ($products) use ($fromTimezone, $toTimezone): void {
            foreach ($products as $product) {
                $deadline = Carbon::parse($product->bidding_ends_at, $fromTimezone)->setTimezone($toTimezone)->format('Y-m-d H:i:s');
                DB::table('products')->where('id', $product->id)->update(['bidding_ends_at' => $deadline]);
            }
        });
    }
};
