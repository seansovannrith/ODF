<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('documents')
            ->where('incoming_code', 'like', '%កម/%')
            ->update([
                'incoming_code' => DB::raw("REPLACE(incoming_code, 'កម/', 'org/')"),
            ]);
    }

    public function down(): void
    {
        DB::table('documents')
            ->where('incoming_code', 'like', '%org/%')
            ->update([
                'incoming_code' => DB::raw("REPLACE(incoming_code, 'org/', 'កម/')"),
            ]);
    }
};
