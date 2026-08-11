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
        // 1. Create ticket_customers table
        Schema::create('ticket_customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('type')->default('1 chiều')->comment('1 chiều, khứ hồi');
            $table->string('email')->nullable();
            $table->string('gender')->nullable();
            $table->string('id_card')->nullable();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('source')->nullable();
            $table->string('status')->default('Đang chờ xử lý');
            $table->dateTime('departure_time')->nullable();
            $table->string('departure_location')->nullable();
            $table->string('destination_location')->nullable();
            $table->text('note')->nullable();
            $table->text('evaluation')->nullable();
            $table->string('address')->nullable();
            $table->text('call_description')->nullable();
            $table->dateTime('contact_date')->nullable();
            $table->timestamps();
        });

        // 2. Create tour_customers table
        Schema::create('tour_customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->foreignId('tour_id')->nullable()->constrained('tours')->nullOnDelete();
            $table->string('email')->nullable();
            $table->string('gender')->nullable();
            $table->string('id_card')->nullable();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('source')->nullable();
            $table->string('status')->default('Đang chờ xử lý');
            $table->dateTime('departure_time')->nullable();
            $table->string('departure_location')->nullable();
            $table->string('destination_location')->nullable();
            $table->text('note')->nullable();
            $table->text('evaluation')->nullable();
            $table->string('address')->nullable();
            $table->text('call_description')->nullable();
            $table->dateTime('contact_date')->nullable();
            $table->timestamps();
        });

        // 3. Migrate data if old table exists
        if (Schema::hasTable('potential_customers')) {
            $customers = DB::table('potential_customers')->get();
            foreach ($customers as $customer) {
                if ($customer->type == 'ticketing') {
                    DB::table('ticket_customers')->insert([
                        'name' => $customer->name,
                        'phone' => $customer->phone,
                        'type' => '1 chiều',
                        'email' => $customer->email,
                        'gender' => $customer->gender,
                        'id_card' => $customer->id_card,
                        'department_id' => $customer->department_id,
                        'user_id' => $customer->user_id,
                        'source' => $customer->source,
                        'status' => $customer->status,
                        'departure_time' => $customer->departure_time,
                        'departure_location' => $customer->departure_location,
                        'destination_location' => $customer->destination_location,
                        'note' => $customer->note,
                        'evaluation' => $customer->evaluation,
                        'address' => $customer->address,
                        'call_description' => $customer->call_description,
                        'contact_date' => $customer->contact_date,
                        'created_at' => $customer->created_at,
                        'updated_at' => $customer->updated_at,
                    ]);
                } else {
                    DB::table('tour_customers')->insert([
                        'name' => $customer->name,
                        'phone' => $customer->phone,
                        'tour_id' => $customer->tour_id,
                        'email' => $customer->email,
                        'gender' => $customer->gender,
                        'id_card' => $customer->id_card,
                        'department_id' => $customer->department_id,
                        'user_id' => $customer->user_id,
                        'source' => $customer->source,
                        'status' => $customer->status,
                        'departure_time' => $customer->departure_time,
                        'departure_location' => $customer->departure_location,
                        'destination_location' => $customer->destination_location,
                        'note' => $customer->note,
                        'evaluation' => $customer->evaluation,
                        'address' => $customer->address,
                        'call_description' => $customer->call_description,
                        'contact_date' => $customer->contact_date,
                        'created_at' => $customer->created_at,
                        'updated_at' => $customer->updated_at,
                    ]);
                }
            }
            Schema::dropIfExists('potential_customers');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_customers');
        Schema::dropIfExists('tour_customers');
        // Note: recreating potential_customers is complex due to data split, 
        // usually we don't need a perfect reverse with data for structural splits unless required.
    }
};
