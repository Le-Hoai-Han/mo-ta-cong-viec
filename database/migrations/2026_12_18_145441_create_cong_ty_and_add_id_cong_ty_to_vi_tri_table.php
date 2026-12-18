<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tochuc___cong_ty', function (Blueprint $table) {
            $table->id();
            $table->string('ten_cong_ty');
            $table->string('ten_viet_tat', 20)->unique();
            $table->timestamps();
        });

        DB::table('tochuc___cong_ty')->insert([
            ['ten_cong_ty' => '3D Smart Solutions', 'ten_viet_tat' => '3DS', 'created_at' => now(), 'updated_at' => now()],
            ['ten_cong_ty' => 'TruTech Manufacturing', 'ten_viet_tat' => 'TTM', 'created_at' => now(), 'updated_at' => now()],
            ['ten_cong_ty' => 'Mastercam Vietnam', 'ten_viet_tat' => 'MVN', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Schema::table('tochuc___vi_tri', function (Blueprint $table) {
            $table->unsignedBigInteger('id_cong_ty')->nullable()->after('id');
            $table->foreign('id_cong_ty')->references('id')->on('tochuc___cong_ty')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tochuc___vi_tri', function (Blueprint $table) {
            $table->dropForeign(['id_cong_ty']);
            $table->dropColumn('id_cong_ty');
        });

        Schema::dropIfExists('tochuc___cong_ty');
    }
};

