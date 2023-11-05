<?php

namespace Mucha\Models;

use Error;
use Exception;
use Illuminate\Support\Facades\Config;
use Mucha\Lib\Generator;
use Mucha\Lib\Path;

class File implements \JsonSerializable
{
  private $path;
  private $type;
  private $name;
  private $filename;
  private $dir;
  private $extension;
  private $modified;
  private $size;

  public function __construct(string ...$paths)
  {
    $this->setPath(...$paths);
  }

  private function stat()
  {
    try {
      $finfo = lstat($this->path);
    } catch (\Throwable $e) {
      $finfo = [
        'mtime' => null,
        'size'  => null,
      ];
    }
    $pinfo = pathinfo($this->path);

    try {
      $this->type = filetype($this->path);
    } catch (\Throwable $e) {
      $this->type = "nonexistent";
    }
    $this->name      = $pinfo["basename"];
    $this->filename  = $pinfo["filename"];
    $this->dir       = $pinfo["dirname"];
    $this->extension = array_key_exists("extension", $pinfo) ? $pinfo["extension"] : "";
    $this->modified  = $finfo['mtime'];
    $this->size      = $finfo['size'];
  }

  public function refresh()
  {
    $this->stat();
  }

  public function getPath(): string
  {
    return $this->path;
  }

  public function setPath(string ...$paths)
  {
    $this->path = self::resolve(...$paths);
    $this->stat();
  }

  public function getType(): ?string
  {
    return $this->type;
  }

  public function getName(): ?string
  {
    return $this->name;
  }

  public function setName(string $name)
  {
    $this->setPath($this->dir, $name);
  }

  public function getFilename(): ?string
  {
    return $this->filename;
  }

  public function setFilename(string $name)
  {
    $name = empty($this->extension) ? $name : $name . "." . $this->extension;
    $this->setPath($this->dir, $name);
  }

  public function getDir(): ?string
  {
    return $this->dir;
  }

  public function setDir(string ...$dir)
  {
    $this->setPath(...array_merge($dir, [$this->name]));
  }

  public function getExtension(): ?string
  {
    return $this->extension;
  }

  public function setExtension(string $extension)
  {
    $name = empty($this->extension) ? $this->filename : $this->filename . "." . $extension;
    $this->setPath($this->dir, $name);
  }

  public function getModified(): ?int
  {
    return $this->modified;
  }

  public function getSize(): ?int
  {
    return $this->size;
  }

  public function exists(): bool
  {
    return $this->type !== "nonexistent";
  }

  public function toArray(): array
  {
    return [
      "path"      => $this->path,
      "type"      => $this->type,
      "name"      => $this->name,
      "filename"  => $this->filename,
      "dir"       => $this->dir,
      "extension" => $this->extension,
      "modified"  => $this->modified,
      "size"      => $this->size,
    ];
  }

  public function jsonSerialize(): array
  {
    return $this->toArray();
  }

  public static function ls(string $path): Generator
  {
    $path = self::resolve($path);
    if (!is_dir($path)) {
      throw new Error("ls available only on directory type");
    }

    return (new Generator(scandir($path)))
      ->filter(function ($path) {
        return !($path === "." || $path === "..");
      })
      ->map(function ($item) use ($path) {
        return new self(self::resolve($path, $item));
      });
  }

  public static function tree(string $path): Generator
  {
    $path = self::resolve($path);
    if (!is_dir($path)) {
      throw new Error("ls available only on directory type");
    }

    $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path));
    return (new Generator($iterator))
      ->filter(function ($item) {
        if (!is_dir($item->getPathname())) {
          return true;
        }

        return is_dir($item->getPathname()) && !preg_match("/\/\.\.$/", $item->getPathname());
      })
      ->map(function ($item) {
        if (!is_dir($item->getPathname())) {
          return new self($item->getPathname());
        }

        return new self(substr($item->getPathname(), 0, -2));
      });
  }

  private static function trimSlashes($str)
  {
    return preg_replace('!\/{2,}!', '/', $str);
  }

  public static function resolve(...$parts)
  {
    $chunks = [];
    foreach ($parts as $part) {
      $chunks = array_merge($chunks, explode(DIRECTORY_SEPARATOR, $part));
    }
    $processed = [];
    if ($chunks[0] === "") {
      $processed[0] = "/";
      array_shift($chunks);
    } else {
      $processed = array_merge($processed, explode(DIRECTORY_SEPARATOR, base_path()));
    }
    foreach ($chunks as $chunk) {
      if ($chunk === "") {
        continue;
      }

      if ($chunk === ".") {
        continue;
      }

      if ($chunk === "..") {
        array_pop($processed);
        continue;
      };
      array_push($processed, $chunk);
    }
    return self::trimSlashes(implode(DIRECTORY_SEPARATOR, $processed));
  }

  public static function joinPaths(...$paths)
  {
    return self::trimSlashes(implode(DIRECTORY_SEPARATOR, $paths));
  }

  public static function joinURLs(...$paths)
  {
    return self::trimSlashes(implode("/", $paths));
  }

  public static function abs(string ...$paths)
  {
    return call_user_func(["self", "resolve"], "./", ...$paths);
  }

  public static function uploadChunk(string $path, $stream)
  {
    $path    = self::resolve($path);
    $hash    = md5($path);
    $tmpfile = self::resolve(Config::get("app.tmp"), "laravel-{$hash}");
    $handle  = fopen($tmpfile, 'a+');

    stream_copy_to_stream($stream, $handle);
    fclose($handle);
    return [
      "path"    => $tmpfile,
      "written" => filesize($tmpfile),
    ];
  }

  public static function generateUniqueName(string $path): string
  {
    $file = new self($path);
    if (!is_file($file->path)) {
      return $file->getPath();
    }

    if (preg_match('/^\d+$/', $file->getFilename())) {
      $counter = intval($file->getFilename(), 10);

      while ($file->exists()) {
        ++$counter;
        $file->setFilename("{$counter}");
      }

      return $file->getPath();
    }

    $matches = [];
    $match   = preg_match('/(?P<name>.*?)(?P<counter>\d+)$/', $file->getFilename(), $matches);
    if ($match) {
      $name    = $matches["name"];
      $counter = intval($matches["counter"], 10);
      while ($file->exists()) {
        $file->setFilename($name . $counter);
        ++$counter;
      }
      return $file->getPath();
    }

    $counter = 2;
    $name    = $file->getFilename();
    while ($file->exists()) {
      $file->setFilename($name . "-" . $counter);
      ++$counter;
    }

    return $file->getPath();
  }

  public static function removeDirectory($dir)
  {
    system('rm -rf -- ' . escapeshellarg(Path::resolve($dir)), $retval);
    if ($retval !== 0) {
      throw new Exception("Can't remove directory");
    }
  }

  private static function fromPath($path)
  {
    return new self($path);
  }
}
