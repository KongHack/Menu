<?php
namespace GCWorld\Menu\Core;

use GCWorld\Menu\Menu;
use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;
use Twig\Loader\FilesystemLoader;

/**
 * Class Twig
 */
class Twig
{
    public const TWIG_NAMESPACE = 'GCMenu';
    public const TWIG_NAMESPACES = [Menu::MENU_MODE_BOOTSTRAP_3, Menu::MENU_MODE_BOOTSTRAP_5];

    /** @param array<string,mixed> $context */
    public static function renderMenu(string $template, array $context): string
    {
        $mode = Menu::getMenuMode();
        $namespace = $mode === Menu::MENU_MODE_BOOTSTRAP_3 ? self::TWIG_NAMESPACE : self::TWIG_NAMESPACE.'_'.$mode;

        return self::render('@'.$namespace.'/'.$template, $context);
    }

    protected static ?Environment $twig = null;
    protected static ?FilesystemLoader $loader = null;

    /**
     * @param FilesystemLoader $filesystem
     *
     * @return void
     */
    public static function attachPath(FilesystemLoader $filesystem): void
    {
        $root = self::getTwigDir().DIRECTORY_SEPARATOR;
        $filesystem->addPath($root.Menu::MENU_MODE_BOOTSTRAP_3, self::TWIG_NAMESPACE);
        foreach (self::TWIG_NAMESPACES as $mode) {
            $filesystem->addPath($root.$mode, self::TWIG_NAMESPACE.'_'.$mode);
        }
    }

    /**
     * @param Environment $environment
     * @return void
     */
    public static function mapAll(Environment $environment): void
    {
        $loader = $environment->getLoader();
        if ($loader instanceof FilesystemLoader) {
            self::attachPath($loader);
        }
    }

    /**
     * @return Environment
     */
    public static function get(): Environment
    {
        if (null == self::$twig) {
            $loader     = self::getLoader();
            $twig       = new Environment($loader, [
                'auto_reload' => true,
                'autoescape'  => false,
            ]);
            self::mapAll($twig);
            self::$twig = $twig;
        }

        return self::$twig;
    }

    /**
     * @return FilesystemLoader
     */
    public static function getLoader(): FilesystemLoader
    {
        if (null == self::$loader) {
            $loader       = new FilesystemLoader(self::getTwigDir());
            $loader->addPath(self::getTwigDir().DIRECTORY_SEPARATOR.Menu::MENU_MODE_BOOTSTRAP_3);
            self::$loader = $loader;
        }

        return self::$loader;
    }

    /**
     * @return string
     */
    protected static function getTwigDir(): string
    {
        $directory = dirname(__DIR__, 2).DIRECTORY_SEPARATOR.'twig';

        if (!is_dir($directory)) {
            throw new \RuntimeException('Menu Twig directory not found: '.$directory);
        }

        return $directory;
    }

    /**
     * @param string     $name
     * @param array<string,mixed>|null $context
     *
     * @throws SyntaxError
     * @throws LoaderError
     * @throws RuntimeError|\Throwable
     *
     * @return string
     */
    public static function render(string $name, ?array $context = null): string
    {
        try {
            if (null == $context) {
                return self::get()->render($name);
            }

            return self::get()->render($name, $context);
        } catch (SyntaxError|LoaderError $e) {
            if(function_exists('d')) {
                d($e);
            }

            throw $e;
        } catch (RuntimeError $e) {
            $previous = $e->getPrevious();
            if (\is_object($previous)) {
                throw $previous;
            }

            throw $e;
        }
    }
}
