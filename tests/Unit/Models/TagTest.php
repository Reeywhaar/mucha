<?php

namespace Mucha\Tests\Unit\Models;

use Mucha\Models\Tag;
use Mucha\Tests\TestCase;
use Mucha\Tests\Validator as v;
use \Illuminate\Support\Collection;

class TagTest extends TestCase
{
  use \Mucha\Tests\SeedDatabase;

  public function testBasic()
  {
    $t = new Tag([
      "name"        => "Tester",
      "title"       => null,
      "description" => null,
    ]);
    v::assertModel(v::tag(true), $t);
    $this->assertTrue(true);
  }

  public function testNew()
  {
    $t = Tag::create([
      "name" => "Tester",
    ]);
    $t = $t->fresh();
    v::assertModel(v::tag(true), $t);
    $this->assertTrue(true);
  }

  public function testStoredTag()
  {
    $t = Tag::first();
    v::assertModel(v::tag(true), $t);
    $this->assertTrue(true);
  }

  public function testTagsSorting()
  {
    $this->assertInstanceOf(Collection::class, Tag::sortedBy());
    $this->expectExceptionMessage("Invalid sort");
    Tag::sortedBy("blubli");
  }
}
