<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah opsi satuan 'gram' pada tabel produk.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE produk MODIFY COLUMN satuan ENUM('kg', 'gram', 'pcs') NOT NULL DEFAULT 'kg'");
            return;
        }

        if ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF');

            Schema::create('produk_temp', function (Blueprint $table) {
                $table->id('id_produk');
                $table->foreignId('id_kategori')->constrained('kategori', 'id_kategori')->onDelete('restrict');
                $table->string('nama_produk');
                $table->text('deskripsi')->nullable();
                $table->enum('satuan', ['kg', 'gram', 'pcs'])->default('kg');
                $table->decimal('harga', 12, 2);
                $table->decimal('stok', 10, 2)->default(0);
                $table->string('gambar')->nullable();
                $table->boolean('aktif')->default(true);
                $table->timestamps();
            });

            DB::statement('INSERT INTO produk_temp (id_produk, id_kategori, nama_produk, deskripsi, satuan, harga, stok, gambar, aktif, created_at, updated_at) SELECT id_produk, id_kategori, nama_produk, deskripsi, satuan, harga, stok, gambar, aktif, created_at, updated_at FROM produk');

            Schema::drop('produk');
            Schema::rename('produk_temp', 'produk');

            DB::statement('PRAGMA foreign_keys = ON');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::table('produk')->where('satuan', 'gram')->update(['satuan' => 'kg']);
            DB::statement("ALTER TABLE produk MODIFY COLUMN satuan ENUM('kg', 'pcs') NOT NULL DEFAULT 'kg'");
            return;
        }

        if ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF');

            Schema::create('produk_temp', function (Blueprint $table) {
                $table->id('id_produk');
                $table->foreignId('id_kategori')->constrained('kategori', 'id_kategori')->onDelete('restrict');
                $table->string('nama_produk');
                $table->text('deskripsi')->nullable();
                $table->enum('satuan', ['kg', 'pcs'])->default('kg');
                $table->decimal('harga', 12, 2);
                $table->decimal('stok', 10, 2)->default(0);
                $table->string('gambar')->nullable();
                $table->boolean('aktif')->default(true);
                $table->timestamps();
            });

            DB::statement("INSERT INTO produk_temp (id_produk, id_kategori, nama_produk, deskripsi, satuan, harga, stok, gambar, aktif, created_at, updated_at) SELECT id_produk, id_kategori, nama_produk, deskripsi, CASE WHEN satuan = 'gram' THEN 'kg' ELSE satuan END, harga, stok, gambar, aktif, created_at, updated_at FROM produk");

            Schema::drop('produk');
            Schema::rename('produk_temp', 'produk');

            DB::statement('PRAGMA foreign_keys = ON');
        }
    }
};
