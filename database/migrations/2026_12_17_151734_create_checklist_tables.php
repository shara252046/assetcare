<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('checklist_templates', function (Blueprint $table) {
            $table->id();
            $table->string('category', 20)->index();
            $table->string('label', 150);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('ticket_checklist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->string('label', 150);
            $table->boolean('is_done')->default(false);
            $table->timestamps();
        });

        $defaults = [
            'AC' => ['Filter cleaned', 'Gas pressure checked', 'Electrical connection checked', 'Cooling tested', 'Maintenance completed'],
            'Computer' => ['Dust cleaned', 'Disk & RAM health checked', 'OS & antivirus updated', 'Cables & ports checked', 'Performance tested'],
            'Printer' => ['Toner / cartridge level checked', 'Rollers & paper path cleaned', 'Test page printed', 'Drivers & firmware checked'],
            'Vehicle' => ['Engine oil & filter checked', 'Tires & brakes inspected', 'Lights & indicators tested', 'Fluid levels topped up', 'Test drive completed'],
        ];
        $now = now();
        foreach ($defaults as $category => $labels) {
            foreach ($labels as $i => $label) {
                DB::table('checklist_templates')->insert([
                    'category' => $category, 'label' => $label, 'sort_order' => $i + 1,
                    'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_checklist_items');
        Schema::dropIfExists('checklist_templates');
    }
};