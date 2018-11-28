<?php
namespace Mucha\Tests\Unit\Models;

use Illuminate\Support\Collection;
use Mucha\Models\Category;
use Mucha\Tests\TestCase;

class CategoryTest extends TestCase
{
  use \Mucha\Tests\SeedDatabase;

  public function testCreate()
  {
    $category = Category::first();
    $this->assertInstanceOf(Category::class, $category);
    $work   = Category::Create(['name' => 'Worker Station']);
    $search = Category::where('slug', 'worker-station')->first();
    $this->assertTrue(!empty($search));
  }

  public function testSlug()
  {
    $category = new Category(["name" => "Worker Station"]);
    $this->assertEquals("worker-station", $category->slug);
  }

  public function testCategoriesSorting()
  {
    $this->assertInstanceOf(Collection::class, Category::sortedBy());
  }

  public function testCategoriesSortingException()
  {
    $this->expectExceptionMessage("Invalid sort");
    $cat = Category::sortedBy("blubli");
  }
}
