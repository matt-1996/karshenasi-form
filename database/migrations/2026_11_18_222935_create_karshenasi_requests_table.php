<?php

use App\Models\Neighborhood;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('karshenasi_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name', 70);
            $table->string('phone_number',11);
            $table->date('date');
            $table->time('time');
            $table->foreignIdFor(Neighborhood::class);
            $table->text('address');
            $table->foreignIdFor(\App\Models\Brand::class);
            $table->foreignIdFor(App\Models\BrandModel::class);
            $table->string('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karshenasi_requests');
    }
};
