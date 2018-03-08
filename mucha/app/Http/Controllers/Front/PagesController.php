<?php namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Front\PostsController;
use App\Models\Page;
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
