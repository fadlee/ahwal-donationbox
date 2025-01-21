<?php

use App\Models\Box;
use App\Models\Location;
use App\Models\User;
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
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Location::class)
                ->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(Box::class)
                ->nullable()->constrained()->nullOnDelete();
            $table->decimal('amount', 15);
            $table->string('status');

            $table->foreignIdFor(User::class, 'collected_by')
                ->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
