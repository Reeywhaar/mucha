<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class RealSeeder extends Seeder
{
  public function run()
  {
    Model::unguard();
    $file = realpath("../../mysql/prod.sql");
    DB::unprepared(file_get_contents($file));
  }
}
