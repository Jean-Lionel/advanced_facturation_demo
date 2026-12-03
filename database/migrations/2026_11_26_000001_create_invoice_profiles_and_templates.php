<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoiceProfilesAndTemplates extends Migration
{
    public function up()
    {
        Schema::create('invoice_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('trade_name')->nullable();
            $table->string('tin')->nullable();
            $table->string('rc')->nullable();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('logo')->nullable();
            $table->string('country')->default('Burundi');
            $table->string('city')->nullable();
            $table->string('currency')->default('BIF');
            $table->string('bank_name')->nullable();
            $table->string('bank_account')->nullable();
            $table->string('iban')->nullable();
            $table->text('footer')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });
        Schema::create('invoice_template_settings', function (Blueprint $table) {
            $table->id();
            $table->string('template_key')->unique();
            $table->boolean('is_default')->default(false);
            $table->json('options')->nullable();
            $table->timestamps();
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->string('invoice_template')->nullable();
        });
        foreach (['classic', 'modern', 'minimal', 'corporate'] as $key) {
            \Illuminate\Support\Facades\DB::table('invoice_template_settings')->insert(['template_key' => $key, 'is_default' => $key === 'classic', 'created_at' => now(), 'updated_at' => now()]);
        }
    }
    public function down()
    {
        Schema::table('orders', function (Blueprint $table) { $table->dropColumn('invoice_template'); });
        Schema::dropIfExists('invoice_template_settings');
        Schema::dropIfExists('invoice_profiles');
    }
}
