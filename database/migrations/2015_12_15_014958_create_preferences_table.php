<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreatePreferencesTable extends Migration
{

  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('preferences', function (Blueprint $table) {
      $table->increments('id');
      $table->string('key')->unique();
      $table->text('value');
    });

    $presets = [
      'img' => [
        [
          'key' => 'front page',
          'value' => 'true',
        ],
        [
          'key' => 'shared title',
          'value' => 'true',
        ],
        [
          'key' => 'medium',
          'value' => 'watercolor',
        ],
        [
          'key' => 'year',
          'value' => '2015',
        ],
        [
          'key' => 'height',
          'value' => '50',
        ],
        [
          'key' => 'width',
          'value' => '75',
        ],
      ],
      'text' => [
        [
          'key' => 'align',
          'value' => 'left',
        ],
      ],
    ];

    DB::table('preferences')->insert([
      'key' => 'field_presets',
      'value' => json_encode($presets),
    ]);
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::drop('preferences');
  }
}
