<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Ramsey\Uuid\Uuid;

class CreateUsersTable extends Migration
{

  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    if (DB::connection() instanceof Illuminate\Database\SQLiteConnection) {
      DB::statement('PRAGMA foreign_keys=1');
    };
    Schema::create('users', function (Blueprint $table) {
      $table->increments('id');
      $table->string('name')->unique();
      $table->string('password');
      $table->string('email')->unique();
      $table->string('uid')->unique();
      $table->rememberToken();
    });

    $pass = (Uuid::uuid4())->toString();

    DB::table('users')->insert([
      "name"     => "master",
      "password" => Hash::make($pass),
      "email"    => "master@mucha",
      "uid"      => (Uuid::uuid4())->toString(),
    ]);

    if (env("APP_ENV") !== "testing") {
      echo <<<EOD
      #######################################################
      # - Created user master (master@mucha) with password: #
      #   "{$pass}"            #
      # - Change it immediately in dashboard                #
      #######################################################
      EOD;
    }
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('users');
  }
}
