<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add foreign keys if they don't exist
        Schema::table('employees', function (Blueprint $table) {
            if (!Schema::hasColumn('employees', 'department_id')) {
                $table->foreignId('department_id')->nullable()->after('marital')->constrained('departments')->nullOnDelete();
            }
            if (!Schema::hasColumn('employees', 'designation_id')) {
                $table->foreignId('designation_id')->nullable()->after('department_id')->constrained('designations')->nullOnDelete();
            }
        });

        // 2. Data Migration
        $employees = DB::table('employees')->get();
        foreach ($employees as $emp) {
            if (isset($emp->department) && isset($emp->designation)) {
                $dept = DB::table('departments')->where('name', $emp->department)->first();
                $desg = DB::table('designations')->where('title', $emp->designation)->first();

                DB::table('employees')->where('id', $emp->id)->update([
                    'department_id' => $dept ? $dept->id : null,
                    'designation_id' => $desg ? $desg->id : null,
                ]);
            }
        }

        // 3. Drop old columns
        Schema::table('employees', function (Blueprint $table) {
            if (Schema::hasColumn('employees', 'department')) {
                $table->dropColumn(['department', 'designation']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Add string columns back
        Schema::table('employees', function (Blueprint $table) {
            $table->string('department')->nullable();
            $table->string('designation')->nullable();
        });

        // 2. Reverse Data Migration
        $employees = DB::table('employees')->get();
        foreach ($employees as $emp) {
            $dept = DB::table('departments')->where('id', $emp->department_id)->first();
            $desg = DB::table('designations')->where('id', $emp->designation_id)->first();

            DB::table('employees')->where('id', $emp->id)->update([
                'department' => $dept ? $dept->name : null,
                'designation' => $desg ? $desg->title : null,
            ]);
        }

        // 3. Drop foreign keys
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropForeign(['designation_id']);
            $table->dropColumn(['department_id', 'designation_id']);
        });
    }
};
