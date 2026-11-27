<?php

declare(strict_types=1);

namespace KaririCode\Autoload;

class Autoloader
{
    private const ROOT_DIR = __DIR__ . DIRECTORY_SEPARATOR . '..';

    /** @var Array<string> */
    private static array $prefixes = [];

    /** @var Array<string> */
    private static array $classMap = [];

    private static ?string $cacheFile = null;
    private static bool $cacheLoaded = false;

    public static function register(?string $cacheFile = null): void
    {
        self::$cacheFile = $cacheFile ?: self::ROOT_DIR . '/storage/autoload.cache';
        spl_autoload_register([self::class, 'loadClass']);
        self::loadCache();
    }

    public static function addNamespacePrefix(string $prefix, string $baseDir): void
    {
        $prefix = trim($prefix, '\\') . '\\';
        $baseDir = rtrim($baseDir, '/') . '/';
        self::$prefixes[$prefix] = $baseDir;
    }

    /**
     * The callback spl_autoload_register() calls. Public, as an autoloader's
     * callback must be for spl_autoload_unregister() to find it again.
     */
    public static function loadClass(string $className): void
    {
        if (isset(self::$classMap[$className])) {
            require_once self::$classMap[$className];

            return;
        }

        $fileName = self::getFileNameForClass($className);

        if ($fileName !== null && file_exists($fileName)) {
            self::$classMap[$className] = $fileName;
            require_once $fileName;
            self::saveCache();

            return;
        }

        self::fallbackToDefaultAutoloader($className);
    }

    private static function getFileNameForClass(string $className): ?string
    {
        foreach (self::$prefixes as $prefix => $baseDir) {
            $relativeClass = substr($className, \strlen($prefix));
            if (str_starts_with($className, $prefix)) {
                $fileName = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
                if (file_exists($fileName)) {
                    return $fileName;
                }
            }
        }

        return null;
    }

    private static function loadCache(): void
    {
        if (self::$cacheFile !== null && file_exists(self::$cacheFile) && is_readable(self::$cacheFile)) {
            self::$classMap = require self::$cacheFile;
            self::$cacheLoaded = true;
        }
    }

    private static function saveCache(): void
    {
        if (! self::$cacheLoaded && self::$cacheFile !== null) {
            $directory = \dirname(self::$cacheFile);
            if (! is_dir($directory) && ! mkdir($directory, 0o775, true) && ! is_dir($directory)) {
                return;
            }
            file_put_contents(self::$cacheFile, '<?php return ' . var_export(self::$classMap, true) . ';');
        }
    }

    private static function fallbackToDefaultAutoloader(string $className): void
    {
        $relativePath = str_replace('\\', '/', $className) . '.php';
        $directories = explode('/', \dirname($relativePath));
        $fileName = strtolower(end($directories));
        $baseDir = self::ROOT_DIR . '/vendor/' . implode('/', array_map('strtolower', \array_slice($directories, 0, -1)));
        $file = $baseDir . '/' . $fileName . '/' . basename($relativePath);

        if (file_exists($file)) {
            require_once $file;

            return;
        }
    }

    public static function unregister(): void
    {
        spl_autoload_unregister([self::class, 'loadClass']);
    }
}
