<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false);
        });
        DB::table('users')->update(['is_admin' => true]);

        Schema::create('annonces_concours', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('type', 50);
            $table->text('description');
            $table->dateTime('published_at')->nullable();
            $table->date('deadline_at')->nullable();
        });
        $source = json_decode(file_get_contents(resource_path('content/insg-source.json')), true, 512, JSON_THROW_ON_ERROR);
        foreach ($source['announcements'] as $announcement) {
            unset($announcement['status']);
            if ($announcement['type'] === 'Concours') {
                $announcement['description'] = 'Concours réservé aux titulaires du baccalauréat.';
            }
            DB::table('annonces_concours')->insert($announcement);
        }

        Schema::create('candidatures', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('formation');
            $table->longText('document');
            $table->string('status', 24)->default('recu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidatures');
        Schema::dropIfExists('annonces_concours');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_admin'));
    }
};
