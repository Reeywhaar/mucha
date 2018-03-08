<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Post;
use App\Models\Tag;
use App\Models\Category;
use App\Models\User;
use App\Models\Preferences;

class JSONDump extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'json-dump';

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
		$posts = Post::with(['user', 'tags', 'categories'])->orderByDesc('published_at')->get();
		$posts = $posts
		->map(function($x){
			$x->tags = $x->tags->pluck('name');
			$x->categories = $x->categories->pluck('name');
			$x->custom = $x->custom->toArray();
			return $x;
		});
		// dd(\json_encode($posts[0], \JSON_PRETTY_PRINT));
		$tags = Tag::all();
		$categories = Category::all();
		$users = User::all();
		$preferences = Preferences::all();
		echo \json_encode([
			'posts' => $posts,
			'tags' => $tags,
			'categories' => $categories,
			'users' => $users,
			'preferences' => $preferences,
		], \JSON_PRETTY_PRINT)."\n";
	}
}
