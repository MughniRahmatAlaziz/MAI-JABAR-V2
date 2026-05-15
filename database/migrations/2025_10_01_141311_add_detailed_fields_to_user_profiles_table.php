<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->string('regency')->nullable()->after('address');
            $table->string('business_name')->nullable()->after('species');
            $table->string('institution_name')->nullable()->after('business_name');
            $table->decimal('production_capacity', 15, 2)->nullable()->after('institution_name');
            $table->boolean('is_recommended')->default(false)->after('production_capacity');
        });
    }
    public function down(): void {
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'regency', 
                'business_name', 
                'institution_name', 
                'production_capacity', 
                'is_recommended'
            ]);
        });
    }
};