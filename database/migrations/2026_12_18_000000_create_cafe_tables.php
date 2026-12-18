<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The legacy application had no migrations for its own tables.
        // Refuse a partial import before creating any tables on an existing database.
        foreach (['account', 'activity', 'menu', 'event', 'announcement'] as $name) {
            if (Schema::hasTable($name)) {
                throw new RuntimeException("Existing cafe table: {$name}. Use an empty demo database.");
            }
        }

        Schema::create('account', function (Blueprint $table) {
            $table->id('Id'); // Login and the user list read the case-sensitive property Id.
            $table->string('nama');
            $table->string('username')->unique();
            $table->string('pass');
            $table->string('kategori');
        });

        Schema::create('activity', function (Blueprint $table) {
            $table->id();
            $table->string('nama_account');
            $table->text('activity');
            $table->dateTime('date');
        });

        Schema::create('menu', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('price', 14, 2);
            $table->string('category');
            $table->string('image');
            $table->string('tipe')->nullable();
        });

        Schema::create('event', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->dateTime('time');
            $table->string('image');
        });

        Schema::create('announcement', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('text');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        foreach (['announcement', 'event', 'menu', 'activity', 'account'] as $name) {
            Schema::dropIfExists($name);
        }
    }
};
