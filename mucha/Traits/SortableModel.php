<?php namespace Mucha\Traits;

use Error;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

trait SortableModel
{
  private static $allowedSorts = [
    "popularity",
    "name",
  ];

  private static function getSortParams(string $sort): array
  {
    $params = explode(".", $sort);
    if (empty($params[1])) {
      $params[1] = "asc";
    };
    return $params;
  }

  public static function isValidSort($sort): bool
  {
    $sortReg = "/^(" . implode("|", self::$allowedSorts) . ")(\.(asc|desc))?$/i";
    return !!preg_match($sortReg, $sort);
  }

  public function scopeSorted(Builder $query, string $sort = "popularity"): Collection
  {
    if (!self::isValidSort($sort)) {
      throw new Error('$sort must be in "' . implode("|", self::$allowedSorts) . '"');
    }
    $sortParams = self::getSortParams($sort);

    $tags = $query->pluck("name")->toArray();

    switch ($sortParams[0]) {
      case "popularity":
        $counts = array_count_values($tags);
        arsort($counts);
        $tags = array_keys($counts);
      case "name":
        $tags = array_values(array_unique($tags));
        sort($tags);
    }

    if ($sortParams[1] === "desc") {
      $tags = array_reverse($tags);
    };

    return collect($tags);
  }
}
