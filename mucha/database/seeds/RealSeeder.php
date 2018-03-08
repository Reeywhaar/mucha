<?php

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class RealSeeder extends Seeder {
	public function run(){
		\Eloquent::unguard();
		$file = realpath("../../mysql/prod.sql");
		DB::unprepared(file_get_contents($file));
	}
}
