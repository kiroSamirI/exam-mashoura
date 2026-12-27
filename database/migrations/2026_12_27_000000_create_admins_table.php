<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL can leave the table behind if creating its unique index fails.
        if (Schema::hasTable('admins')) {
            if (DB::connection()->getDriverName() === 'mysql') {
                $indexes = DB::select("SHOW INDEX FROM `admins` WHERE Key_name = 'admins_username_unique'");

                if (empty($indexes)) {
                    $tooLong = DB::table('admins')->whereRaw('CHAR_LENGTH(username) > 191')->exists();
                    if ($tooLong) {
                        throw new RuntimeException('An existing admin username exceeds 191 characters.');
                    }

                    $column = DB::selectOne("
                        SELECT CHARACTER_SET_NAME AS charset_name, COLLATION_NAME AS collation_name
                        FROM information_schema.COLUMNS
                        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'admins' AND COLUMN_NAME = 'username'
                    ");
                    $charset = preg_replace('/[^a-zA-Z0-9_]/', '', $column->charset_name);
                    $collation = preg_replace('/[^a-zA-Z0-9_]/', '', $column->collation_name);

                    DB::statement("ALTER TABLE `admins` MODIFY `username` VARCHAR(191) CHARACTER SET {$charset} COLLATE {$collation} NOT NULL");
                    Schema::table('admins', function (Blueprint $table) {
                        $table->unique('username');
                    });
                }

                return;
            }

            throw new RuntimeException('The admins table already exists.');
        }

        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            // 191 utf8mb4 characters fit within the 767-byte index limit of older MySQL.
            $table->string('username', 191)->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
