<?php

declare(strict_types=1);

namespace KaririCode\Autoload\Tests;

use KaririCode\Autoload\Autoloader;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Autoloader::class)]
final class AutoloaderTest extends TestCase
{
    private string $directory;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir() . '/kariricode-autoload-' . bin2hex(random_bytes(6));
        mkdir($this->directory . '/classes', 0o775, true);
        $this->resetAutoloader();
    }

    protected function tearDown(): void
    {
        Autoloader::unregister();
        $this->resetAutoloader();
        $this->removeDirectory($this->directory);
    }

    public function testLoadsAClassUnderARegisteredPrefix(): void
    {
        Autoloader::register($this->directory . '/cache/autoload.php');
        Autoloader::addNamespacePrefix('KaririCode\\', __DIR__ . '/Fixtures');

        $this->assertTrue(class_exists(\KaririCode\Hello::class));
        $this->assertTrue(class_exists(\KaririCode\TestTwo::class));
    }

    // The cache file sits in a directory that does not exist yet: it is
    // created, instead of file_put_contents() failing with a warning.
    public function testWritesTheClassMapToTheCacheFile(): void
    {
        $class = $this->writeClass('Cached');
        $cacheFile = $this->directory . '/cache/nested/autoload.php';

        Autoloader::register($cacheFile);
        Autoloader::addNamespacePrefix('AutoloadFixture', $this->directory . '/classes');

        $this->assertTrue(class_exists($class));
        $this->assertFileExists($cacheFile);
        $this->assertSame([$class => $this->directory . '/classes/' . explode('\\', $class)[1] . '/Cached.php'], require $cacheFile);
    }

    public function testLoadsAClassFromAnExistingCacheFile(): void
    {
        $class = $this->writeClass('FromCache');
        $cacheFile = $this->directory . '/autoload.php';
        $file = $this->directory . '/classes/' . explode('\\', $class)[1] . '/FromCache.php';
        file_put_contents($cacheFile, '<?php return ' . var_export([$class => $file], true) . ';');

        Autoloader::register($cacheFile);

        $this->assertTrue(class_exists($class));
    }

    public function testLeavesAnUnknownClassToTheNextAutoloader(): void
    {
        Autoloader::register($this->directory . '/autoload.php');
        Autoloader::addNamespacePrefix('AutoloadFixture', $this->directory . '/classes');

        $this->assertFalse(class_exists('AutoloadFixture\\Missing' . bin2hex(random_bytes(4))));
    }

    public function testUnregisterRemovesTheCallback(): void
    {
        Autoloader::register($this->directory . '/autoload.php');
        $this->assertContains([Autoloader::class, 'loadClass'], spl_autoload_functions());

        Autoloader::unregister();

        $this->assertNotContains([Autoloader::class, 'loadClass'], spl_autoload_functions());
    }

    /**
     * Writes a class under a namespace unique to the test run, in the
     * directory the prefix AutoloadFixture maps to, and returns its name.
     */
    private function writeClass(string $baseName): string
    {
        $run = 'Run' . bin2hex(random_bytes(4));
        mkdir($this->directory . '/classes/' . $run, 0o775, true);
        file_put_contents(
            $this->directory . '/classes/' . $run . '/' . $baseName . '.php',
            "<?php\n\nnamespace AutoloadFixture\\{$run};\n\nfinal class {$baseName}\n{\n}\n",
        );

        return 'AutoloadFixture\\' . $run . '\\' . $baseName;
    }

    private function resetAutoloader(): void
    {
        $reflection = new \ReflectionClass(Autoloader::class);
        $reflection->setStaticPropertyValue('prefixes', []);
        $reflection->setStaticPropertyValue('classMap', []);
        $reflection->setStaticPropertyValue('cacheFile', null);
        $reflection->setStaticPropertyValue('cacheLoaded', false);
    }

    private function removeDirectory(string $path): void
    {
        if (! is_dir($path)) {
            return;
        }
        $items = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST,
        );
        foreach ($items as $item) {
            \assert($item instanceof \SplFileInfo);
            $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
        }
        rmdir($path);
    }
}
