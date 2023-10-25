<?php

namespace Mucha\Tests\Feature;

use Mucha\Lib\Auth;
use Mucha\Models\Post;
use Mucha\Tests\TestCase;

class AliveTest extends TestCase
{
  use \Mucha\Tests\SeedDatabase;

  public static function getPost(): Post
  {
    return Post::allowed()->first();
  }

  public function testBase()
  {
    $call = $this->call('GET', '/');
    $call->assertStatus(200, 'main page unreachable');
  }

  public function testSearch()
  {
    $call = $this->call('GET', '/search?q="tiny"');
    $call->assertStatus(200, 'search unreachable');
  }

  public function testNotFound()
  {
    $call = $this->call('GET', '/sdsgsd');
    $call->assertStatus(404, '404 unreachable');
  }

  public function testRss()
  {
    $call = $this->call('GET', '/rss');
    $call->assertStatus(200, 'rss unreachable');
  }

  public function testCategories()
  {
    $call = $this->call('GET', '/' . self::getPost()->categories[0]->slug);
    $call->assertStatus(200, 'categories unreachable');
  }

  public function testTags()
  {
    $call = $this->call('GET', '/tag/' . self::getPost()->tags[0]->slug);
    $call->assertStatus(200, 'tags unreachable');
  }

  public function testPost()
  {
    $post = self::getPost();
    $call = $this->call('GET', '/' . $post->slug);
    $call->assertStatus(200, 'show post unreachable');
  }

  public function testDraft()
  {
    $post = Post::where("status", "draft")->first();
    $call = $this->call('GET', '/' . $post['slug']);
    $call->assertStatus(404, 'show post unreachable');
  }

  public function testLogin()
  {
    $this->login();
    $this->assertTrue(Auth::check());
  }

  public function testDashboard()
  {
    $this->login();
    $call = $this->call('GET', '/dashboard');
    $call->assertStatus(200, 'dashboard unreachable');
  }

  public function testLogout()
  {
    $this->login();
    $call = $this->call('GET', '/users/logout');
    $this->assertFalse(Auth::check());
  }
}
