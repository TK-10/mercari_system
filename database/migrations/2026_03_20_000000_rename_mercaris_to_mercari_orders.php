<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameMercarisToMercariOrders extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::rename('mercaris', 'mercari_orders');

        Schema::table('mercari_orders', function (Blueprint $table) {
            $table->renameColumn('mid', 'mercari_id');
            $table->renameColumn('shorikubun', 'status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mercari_orders', function (Blueprint $table) {
            $table->renameColumn('mercari_id', 'mid');
            $table->renameColumn('status', 'shorikubun');
        });

        Schema::rename('mercari_orders', 'mercaris');
    }
}
