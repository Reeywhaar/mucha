<?php

namespace Mucha\Http\Controllers\Api;

use Illuminate\Support\Facades\Config;
use Mucha\Exceptions\ExtException as Error;
use Mucha\Http\Controllers\Api\ApiController;
use Mucha\Lib\RestResponse as Re;
use Mucha\Models\File;
use Illuminate\Support\Facades\Request;

class FileController extends ApiController
{
  private static $rootDirectory;
  private static $tmpDir;

  public static function __init__()
  {
    self::$rootDirectory = File::resolve(getcwd(), Config::get("app.static_path"));
  }

  private static function stripBase($path)
  {
    $rootLength = strlen(self::$rootDirectory);
    $out        = substr($path, $rootLength);
    return $out === "" ? "/" : $out;
  }

  public static function generateSafeName($name)
  {
    $name = strtolower($name);
    $name = trim($name);
    $name = preg_replace('/( |_)+/', "-", $name);
    $name = preg_replace('/-+/', "-", $name);
    $name = preg_replace('/(!|"|\'|@|#|\$|%|\^|&|\*|\(|\))+/', "", $name);
    return $name;
  }

  public static function abs(string ...$paths)
  {
    $fullpath = File::resolve(self::$rootDirectory, ...$paths);
    if (!str_starts_with($fullpath, self::$rootDirectory)) {
      throw new Error("Path out of allowed root");
    }

    return $fullpath;
  }

  private static function toURL(File $file)
  {
    return [
      "name"      => $file->getName(),
      "dir"       => self::stripBase($file->getDir()),
      "extension" => $file->getExtension(),
      "type"      => $file->getType(),
      "modified"  => $file->getModified(),
      "url"       => File::joinURLs(Config::get("app.static_dir_url"), self::stripBase($file->getPath())),
    ];
  }

  /**
   * @ApiDescription(section="File", description="Get File info")
   * @ApiMethod(type="get")
   * @ApiRoute(name="/api/file/")
   * @ApiParams(name="path", type="string", nullable=false, description="File path")
   * @ApiReturnHeaders(sample="HTTP 200 OK")
   */
  public static function getFile()
  {
    try {
      $path = Request::get("path");
      if (!$path) {
        throw new Error("Path required");
      }

      $result = self::_getFile($path);
      return Re::Success($result);
    } catch (Error $e) {
      return Re::BadRequest($e->getFull());
    }
  }

  public static function _getFile(string $path): array
  {
    self::mustBeUser();
    $file = new File(self::abs($path));
    if (!file_exists($file->getPath())) {
      throw new Error("Path not exists");
    }

    return self::toURL($file);
  }

  /**
   * @ApiDescription(section="Directory", description="Get Directory Contents")
   * @ApiMethod(type="get")
   * @ApiRoute(name="/api/directory/")
   * @ApiParams(name="dir", type="string", nullable=false, description="Directory")
   * @ApiReturnHeaders(sample="HTTP 200 OK")
   */
  public static function getDirectory()
  {
    $query = Request::query();
    $dir   = '/';
    if (array_key_exists('dir', $query)) {
      $dir = $query['dir'];
    };

    try {
      $resp = self::_getDirectory($dir, $query);
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case 'Given dir is not exists':
          return Re::NotFound("Directory not found");
        case 'Given dir is not dir':
          return Re::BadRequest("Given directory is not a directory");
        default:
          return Re::BadRequest($e->getFull());
      };
    }
    return Re::Success($resp);
  }

  public static function _getDirectory($dir = '/', $options = [])
  {
    $path = self::abs($dir);

    passes(file_exists($path), new Error("Given dir is not exists"));
    passes(is_dir($path), new Error("Given dir is not dir"));

    $data = File::ls($path)
      ->filter(function ($x) {
        return !($x->getName() === ".DS_Store" || $x->getName() === ".htaccess");
      })
      ->map(function ($x) {
        return self::toURL($x);
      })
      ->toArray();

    usort($data, function ($a, $b) {
      if ($a["modified"] === $b["modified"]) {
        return 0;
      }

      return $a["modified"] > $b["modified"] ? -1 : 1;
    });

    return $data;
  }

  /**
   *
   *
   *
   */
  public static function getDirectoryTree()
  {
    $query = Request::query();
    $dir   = '/';
    if (array_key_exists('dir', $query)) {
      $dir = $query['dir'];
    };

    try {
      return self::_getDirectoryTree($dir);
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case 'Given dir is not exists':
          return Re::BadRequest("Directory not exists");
        default:
          return Re::BadRequest($e->getFull());
      };
    }
  }

  public static function _getDirectoryTree($dir)
  {
    $dir = self::abs($dir);
    return File::tree($dir)
      ->filter(function ($item) use ($dir) {
        return is_dir($item->getPath());
      })
      ->map(function ($item) {
        return self::stripBase($item->getPath());
      })
      ->toArray();
  }

  /**
   * @ApiDescription(section="Directory", description="Create Directory")
   * @ApiMethod(type="post")
   * @ApiRoute(name="/api/directory/")
   * @ApiParams(name="dir", type="string", nullable=false, description="Directory to create")
   * @ApiReturnHeaders(sample="HTTP 200 OK")
   */
  public static function makeDirectory()
  {
    $data = Request::all();

    try {
      passes(array_key_exists('dir', $data), new Error('dir parameter required'));
      $data = self::_makeDirectory($data["dir"]);
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case 'dir parameter required':
          return Re::BadRequest("dir required");
        case 'Wrong Path':
          return Re::BadRequest("Wrong Path");
        case 'Directory exists':
          return Re::Conflict("Directory exists");
        default:
          return Re::BadRequest($e->getFull());
      }
    }

    return Re::Success($data);
  }

  public static function _makeDirectory($dir)
  {
    $dir = self::abs($dir);
    passes(!file_exists($dir), new Error('Directory exists'));

    $oldmask = umask(0);
    mkdir($dir, 0777, true);
    umask($oldmask);
    return self::toURL(new File($dir));
  }

  /**
   * @ApiDescription(section="File", description="Upload File")
   * @ApiMethod(type="post")
   * @ApiRoute(name="/api/file/")
   * @ApiParams(name="dir", type="string", nullable=false, description="Directory to upload")
   * @ApiParams(name="file", type="array", nullable=false, description="Array of files")
   * @ApiReturnHeaders(sample="HTTP 200 OK")
   */
  public static function uploadFile()
  {
    try {
      $path = Request::get("path");
      if (!$path) {
        throw new Error("Path required");
      }

      $name = Request::get("name");
      if (!$name) {
        throw new Error("Name required");
      }

      $size = intval(Request::get("size"), 10);
      if (!$size) {
        throw new Error("Size required");
      }

      $stream = fopen('php://input', 'rb');
      stream_set_blocking($stream, false);
      $result = self::_uploadFile($path, $name, $size, $stream);
      fclose($stream);
      return Re::Success($result);
    } catch (Error $e) {
      return Re::BadRequest($e->getFull());
    }
  }

  public static function _uploadFile(string $path, string $name, int $size, $stream)
  {
    self::mustBeUser();
    $file = new File(self::abs($path, $name));
    if (!is_dir($file->getDir())) {
      throw new Error("Upload directory doesn't exist");
    }

    $uploadResult = File::uploadChunk($file->getPath(), $stream);

    $out = [
      "id"      => $path . "/" . $name,
      "written" => $uploadResult["written"],
      "done"    => false,
    ];

    if ($uploadResult["written"] >= $size) {
      $out["done"] = true;

      $file->setFilename(self::generateSafeName($file->getFilename()));
      $file->setPath(File::generateUniqueName($file->getPath()));

      chmod($uploadResult["path"], 0775);
      if (@\rename($uploadResult["path"], $file->getPath())) {
      } else {
        throw new Error("File wasn't moved");
      }
      if (!is_file($file->getPath())) {
        throw new Error("File wasn't moved");
      }

      $file->refresh();

      $out["file"] = self::toURL($file);
    };

    return $out;
  }

  public static function moveFile()
  {
    $from = Request::json("from");
    $to   = Request::json("to");
    if (!$from) {
      return Re::BadRequest("from required");
    };
    if (!$to) {
      return Re::BadRequest("to required");
    };
    try {
      $resp = self::_moveFile($from, $to);
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case 'Path not exists':
          return Re::BadRequest("Input Path not exists");
        case 'Wrong path':
          return Re::BadRequest($e->getContext());
        default:
          return Re::BadRequest($e->getFull());
      }
    }

    return Re::Success($resp);
  }

  public static function _moveFile(string $from, string $to)
  {
    self::mustBeUser();

    $fromAbs = new File(self::abs($from));
    $toAbs   = new File(self::abs($to));

    passes(file_exists($fromAbs->getPath()), new Error("Path not exists"));
    passes(!file_exists($toAbs->getPath()), new Error("Target exists already"));
    passes(file_exists($toAbs->getDir()), new Error("Target directory doesn't exists"));

    rename($fromAbs->getPath(), $toAbs->getPath());
    $toAbs->refresh();
    return self::toURL($toAbs);
  }

  /**
   * @ApiDescription(section="File", description="Delete File")
   * @ApiMethod(type="delete")
   * @ApiRoute(name="/api/file/")
   * @ApiParams(name="file", type="string", nullable=false, description="Url to remove")
   * @ApiReturnHeaders(sample="HTTP 200 OK")
   */
  public static function deleteFile()
  {
    $data = Request::all();

    try {
      passes(array_key_exists('file', $data), new Error('file parameter required'));
      $data = self::_deleteFile($data["file"]);
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case 'file parameter required':
          return Re::BadRequest($e->getFull());
        case 'File not exists':
          return Re::Conflict($e->getFull());
        default:
          return Re::BadRequest($e->getFull());
      }
    }

    return Re::Fullfilled();
  }

  public static function _deleteFile($file)
  {
    $file = self::abs($file);
    passes(file_exists($file), new Error('File not exists'));

    unlink($file);
    return;
  }

  /**
   * @ApiDescription(section="Directory", description="Delete Directory")
   * @ApiMethod(type="delete")
   * @ApiRoute(name="/api/directory/")
   * @ApiParams(name="dir", type="string", nullable=false, description="Directory remove")
   * @ApiReturnHeaders(sample="HTTP 200 OK")
   */
  public static function rmDirectory()
  {
    $data = Request::all();

    try {
      passes(array_key_exists('dir', $data), new Error('dir parameter required'));
      $data = self::_rmDirectory($data["dir"]);
    } catch (Error $e) {
      switch ($e->getMessage()) {
        case 'Wrong Path':
          return Re::BadRequest($e->getFull());
        case 'Given argument is not directory':
          return Re::BadRequest('Wrong Path');
        case 'Directory not exists':
          return Re::Conflict($e->getFull());
        default:
          return Re::BadRequest($e->getFull());
      }
    }

    return Re::Fullfilled(null);
  }

  public static function _rmDirectory($dir)
  {
    $dir = self::abs($dir);
    passes(file_exists($dir), new Error('Directory not exists'));

    self::rrmdir($dir);
    return;
  }

  private static function rrmdir($dir)
  {
    passes(is_dir($dir), new Error('Given argument is not directory'));
    $objects = scandir($dir);
    foreach ($objects as $object) {
      if ($object != "." && $object != "..") {
        $file = File::resolve($dir, $object);
        if (is_dir($file)) {
          self::rrmdir($file);
        } else {
          unlink($file);
        }
      }
    }
    rmdir($dir);
  }
}

FileController::__init__();
