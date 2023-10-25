<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Mucha\Models\User;

class UserApiKeys extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('users_api_keys', function (Blueprint $table) {
      $table->increments('id');
      $table->string('user_uid');
      $table->string('key');
      $table->string('description')->nullable();

      $table->foreign('user_uid')->references('uid')->on('users')->onDelete('cascade');
    });

    $users = User::select(["id", "uid"])->get();
    foreach ($users as $user) {
      $apiKey = Hash::make(Str::random(20));
      DB::table("users_api_keys")->insert([
        'user_uid'    => $user->uid,
        'key'         => $apiKey,
        'description' => 'mucha:apikey',
      ]);
    }
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('users_api_keys');
  }
}
