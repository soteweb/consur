<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $fullSchedule = 'Lunes a Viernes: 7:00 a 12:00 • 14:00 a 17:30 | Sábados: 7:30 a 12:00';
        $weekdaysSchedule = 'Lunes a Viernes: 7:00 a 12:00 • 14:00 a 17:30';
        $saturdaySchedule = 'Sábados: 7:30 a 12:00';

        if (Schema::hasTable('settings') && Schema::hasColumn('settings', 'key') && Schema::hasColumn('settings', 'value')) {
            DB::table('settings')
                ->where('key', 'schedule_info')
                ->update(['value' => $fullSchedule]);
        }

        if (Schema::hasTable('branches')) {
            $branchUpdates = [];
            if (Schema::hasColumn('branches', 'schedule_weekdays')) {
                $branchUpdates['schedule_weekdays'] = $weekdaysSchedule;
            }
            if (Schema::hasColumn('branches', 'schedule_saturday')) {
                $branchUpdates['schedule_saturday'] = $saturdaySchedule;
            }
            if ($branchUpdates !== []) {
                DB::table('branches')->update($branchUpdates);
            }
        }

        $replacements = [
            'Lunes a Viernes: 7:00 a 12:00 • 14:00 a 17:00 | Sábados: 7:30 a 12:00' => $fullSchedule,
            'Lunes a Viernes: 7:00 a 12:00 • 14:00 a 17:00' => $weekdaysSchedule,
            '14:00 a 17:00' => '14:00 a 17:30',
        ];

        $targets = [
            'pages' => ['content'],
            'site_sections' => ['content'],
            'settings' => ['value'],
            'posts' => ['content'],
        ];

        foreach ($targets as $table => $columns) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'id')) {
                continue;
            }

            $validColumns = array_values(array_filter(
                $columns,
                static fn (string $col): bool => Schema::hasColumn($table, $col)
            ));

            if ($validColumns === []) {
                continue;
            }

            $rows = DB::table($table)->select(array_merge(['id'], $validColumns))->get();

            foreach ($rows as $row) {
                $updates = [];

                foreach ($validColumns as $column) {
                    $original = $row->{$column};
                    if (! is_string($original) || $original === '') {
                        continue;
                    }

                    $updated = str_replace(array_keys($replacements), array_values($replacements), $original);
                    if ($updated !== $original) {
                        $updates[$column] = $updated;
                    }
                }

                if ($updates !== []) {
                    DB::table($table)->where('id', $row->id)->update($updates);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Non-destructive schedule text update.
    }
};
