<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('i_c_t_assets', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable();
            $table->integer('asset_id')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('anydesk')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('color')->nullable();
            $table->string('operating_system')->nullable();
            $table->string('operating_system_state')->nullable();
            $table->string('office_packages')->nullable();
            $table->string('office_packages_state')->nullable();
            $table->string('rom')->nullable();
            $table->string('rom_state')->nullable();
            $table->string('ram')->nullable();
            $table->string('ram_state')->nullable();
            $table->string('processor')->nullable();
            $table->string('processor_state')->nullable();
            $table->string('processor_generation')->nullable();
            $table->string('antivirus')->nullable();
            $table->string('backup')->nullable();
            $table->string('antivirus_state')->nullable();
            $table->string('backup_state')->nullable();
            $table->string('backup_update_at')->nullable();
            $table->string('hardware_casing_state')->nullable();
            $table->string('server_purpose')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('i_c_t_assets');
    }
};
