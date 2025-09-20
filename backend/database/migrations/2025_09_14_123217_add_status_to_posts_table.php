<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
          
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->after('tags');
            $table->unsignedInteger('likes')->default(0)->after('status');
           

            
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropColumn('likes');
           
        });
    }
};
