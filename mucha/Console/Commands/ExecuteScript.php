<?php
namespace Mucha\Console\Commands;

use Illuminate\Console\Command;

class ExecuteScript extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'execute-script';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Executes Script located in root';

  /**
   * Create a new command instance.
   *
   * @return void
   */
  public function __construct()
  {
    parent::__construct();
  }

  /**
   * Execute the console command.
   *
   * @return mixed
   */
  public function handle()
  {
    $this->info("Done!");
  }
}
