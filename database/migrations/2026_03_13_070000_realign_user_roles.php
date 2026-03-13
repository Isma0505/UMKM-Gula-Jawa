<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->where('role', 'admin')->update(['role' => 'owner']);
        DB::table('users')->where('role', 'owner')->whereNotIn('email', ['admin@jongolosari.com'])->update(['role' => 'user']);
        DB::table('users')->whereNull('role')->update(['role' => 'user']);
    }

    public function down(): void
    {
        DB::table('users')->where('role', 'user')->update(['role' => 'owner']);
        DB::table('users')->where('email', 'admin@jongolosari.com')->update(['role' => 'admin']);
    }
};