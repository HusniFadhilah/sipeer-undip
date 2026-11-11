<?php

use App\Models\ImportColumnSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('import_column_settings', function (Blueprint $table) {
            $table->dropUnique(['column_key']);
            $table->string('context')->default('academic_excel')->after('id');
            $table->unique(['context', 'column_key']);
        });

        $existing = DB::table('import_column_settings')
            ->where('context', 'academic_excel')
            ->get()
            ->keyBy('column_key');

        foreach (ImportColumnSetting::CONTEXTS as $context => $label) {
            foreach (ImportColumnSetting::COLUMNS as $key => $meta) {
                $source = $existing->get($key);

                DB::table('import_column_settings')->updateOrInsert(
                    ['context' => $context, 'column_key' => $key],
                    [
                        'label' => $meta['label'],
                        'sort_order' => $meta['sort_order'],
                        'is_required' => $source ? (bool) $source->is_required : ImportColumnSetting::defaultRequired($key),
                        'created_at' => $source->created_at ?? now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }

    public function down(): void
    {
        DB::table('import_column_settings')
            ->where('context', '!=', 'academic_excel')
            ->delete();

        Schema::table('import_column_settings', function (Blueprint $table) {
            $table->dropUnique(['context', 'column_key']);
            $table->dropColumn('context');
            $table->unique('column_key');
        });
    }
};
