<?php

namespace Mucha\Http\Controllers\Front;

use Mucha\Http\Controllers\Controller;
use Mucha\Http\Controllers\Front\PostsController;
use Mucha\Models\Page;
use Throwable;

class PagesController extends Controller
{
  public function showPage(string $page)
  {
    try {
      $page = new Page($page);
      return $page->getView();
    } catch (Throwable $e) {
      return PostsController::category($page);
    }
  }
}
