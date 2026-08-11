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
        // 1. Add new columns to tour_customers table
        Schema::table('tour_customers', function (Blueprint $table) {
            $table->string('pickup_location')->nullable()->after('tour_id');
            $table->integer('adult_count')->default(1)->after('pickup_location');
            $table->integer('child_count')->default(0)->after('adult_count');
            $table->integer('infant_count')->default(0)->after('child_count');
        });

        // 2. Migrate data from tour_groups to tour_customers
        if (Schema::hasTable('tour_groups')) {
            $groups = Illuminate\Support\Facades\DB::table('tour_groups')->get();
            foreach ($groups as $g) {
                $travelDate = isset($g->travel_date) ? $g->travel_date : null;
                $status = isset($g->status) ? $g->status : 'Đang chờ xử lý';

                Illuminate\Support\Facades\DB::table('tour_customers')->insert([
                    'name' => $g->customer_name,
                    'phone' => $g->phone,
                    'tour_id' => $g->tour_id,
                    'id_card' => $g->id_card,
                    'pickup_location' => $g->pickup_location ?? null,
                    'adult_count' => $g->adult_count ?? 1,
                    'child_count' => $g->child_count ?? 0,
                    'infant_count' => $g->infant_count ?? 0,
                    'departure_time' => $travelDate,
                    'status' => $status,
                    'created_at' => $g->created_at ?? now(),
                    'updated_at' => $g->updated_at ?? now(),
                ]);
            }

            // 3. Drop tour_groups table
            Schema::dropIfExists('tour_groups');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate tour_groups table
        Schema::create('tour_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained('tours')->onDelete('cascade');
            $table->string('customer_name');
            $table->string('phone');
            $table->string('id_card')->nullable();
            $table->string('pickup_location')->nullable();
            $table->integer('adult_count')->default(1);
            $table->integer('child_count')->default(0);
            $table->integer('infant_count')->default(0);
            $table->date('travel_date')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });

        // Remove new columns from tour_customers table
        Schema::table('tour_customers', function (Blueprint $table) {
            $table->dropColumn(['pickup_location', 'adult_count', 'child_count', 'infant_count']);
        });
    }
};
