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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable();
            $table->string('name')->nullable();
            $table->string('short_name')->nullable();
            $table->string('sector')->nullable();
            $table->string('industry')->nullable();
            $table->string('category')->nullable();
            $table->string('sub_category')->nullable();
            $table->string('logo')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('twitter')->nullable();
            $table->text('description')->nullable();
            $table->string('no_of_employees')->nullable();
            $table->string('address')->nullable();
            $table->string('street')->nullable();
            $table->string('area')->nullable();
            $table->string('town')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->string('country')->nullable();
            $table->string('post_office_no')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('map')->nullable();
            $table->string('video')->nullable();
            $table->string('founded')->nullable();
            $table->string('pacra_name')->nullable();
            $table->string('pacra_entity_no')->nullable();
            $table->string('business_status')->nullable();
            $table->string('incorporated_on')->nullable();
            $table->string('entity_category')->nullable();
            $table->string('form_of_entity')->nullable();
            $table->string('annual_return_filling')->nullable();
            $table->string('nominal_capital')->nullable();
            $table->string('share_structure')->nullable();
            $table->string('beneficial_ownership')->nullable();
            $table->string('isic_classification')->nullable();
            $table->text('isic_description')->nullable();
            $table->string('tpin')->nullable();
            $table->string('taxpayer_name')->nullable();
            $table->string('registration_date')->nullable();
            $table->string('tpin_status')->nullable();
            $table->string('tax_types_registered')->nullable();
            $table->string('certified_invoicing_system')->nullable();
            $table->string('zra_representative')->nullable();
            $table->string('zra_representative_email')->nullable();
            $table->string('zra_representative_phone_1')->nullable();
            $table->string('zra_representative_phone_2')->nullable();
            $table->string('efd_solution')->nullable();
            $table->string('efd_accredited')->nullable();
            $table->string('zra_smart_invoice')->nullable();
            $table->string('boz_operator_institution')->nullable();
            $table->string('month_year_of_designation')->nullable();
            $table->string('boz_designation')->nullable();
            $table->string('payment_system_category')->nullable();
            $table->text('about')->nullable();
            $table->text('vision')->nullable();
            $table->text('mission')->nullable();
            $table->text('specialties')->nullable();
            $table->string('status')->default('draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
