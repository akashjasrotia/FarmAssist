<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	public function up(): void
	{
		Schema::table('crops', function (Blueprint $table) {
			$table->integer('min_n')->default(0);
			$table->integer('max_n')->default(9999);

			$table->integer('min_p')->default(0);
			$table->integer('max_p')->default(9999);

			$table->integer('min_k')->default(0);
			$table->integer('max_k')->default(9999);

			$table->decimal('min_ph', 3, 1)->default(0.0);
			$table->decimal('max_ph', 3, 1)->default(14.0);

			$table->integer('min_rainfall')->default(0);
			$table->integer('max_rainfall')->default(99999);
		});
	}

	public function down(): void
	{
		Schema::table('crops', function (Blueprint $table) {
			$table->dropColumn([
				'min_n','max_n','min_p','max_p','min_k','max_k','min_ph','max_ph','min_rainfall','max_rainfall'
			]);
		});
	}
};

