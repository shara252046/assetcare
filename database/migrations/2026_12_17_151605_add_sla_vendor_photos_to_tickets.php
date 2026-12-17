<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // enum -> string, jate "Critical" priority use kora jay
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('priority', 20)->default('Medium')->change();
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->timestamp('due_at')->nullable()->index();
            $table->string('before_photo')->nullable();
            $table->string('after_photo')->nullable();
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->nullOnDelete();
        });

        foreach (DB::table('tickets')->whereNull('due_at')->get(['id', 'priority', 'created_at']) as $t) {
            $hours = (int) config('assetcare.sla_hours.' . $t->priority, 24);
            DB::table('tickets')->where('id', $t->id)
                ->update(['due_at' => Carbon::parse($t->created_at)->addHours($hours)]);
        }
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropConstrainedForeignId('vendor_id');
            $table->dropColumn(['due_at', 'before_photo', 'after_photo']);
        });
    }
};