<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTProductNameHistoryTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('t_product_name_history')) {
            return;
        }

        Schema::create('t_product_name_history', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('id_product');

            // disalin saat perubahan — SKU produk bisa berubah, riwayat harus tetap apa adanya
            $table->string('sku', 50)->nullable();

            $table->string('nama_lama', 200)->nullable();
            $table->string('nama_baru', 200)->nullable();
            $table->string('keterangan', 255)->nullable();

            $table->unsignedBigInteger('changed_by')->nullable();
            $table->string('changed_by_name', 150)->nullable();

            $table->timestamps();

            $table->index(['id_product', 'id'], 'idx_pnh_product');
        });
    }

    public function down()
    {
        Schema::dropIfExists('t_product_name_history');
    }
}
