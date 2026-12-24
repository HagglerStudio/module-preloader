<?php
declare(strict_types=1);

namespace HagglerStudio\Preloader\Test\Unit\ViewModel;

use HagglerStudio\Preloader\Model\Config;
use HagglerStudio\Preloader\ViewModel\Preloader;
use Magento\Framework\App\Request\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PreloaderTest extends TestCase
{
    #[DataProvider('canShowProvider')]
    public function testCanShow(bool $enabled, bool $homeOnly, string $action, bool $expected): void
    {
        $config = $this->createMock(Config::class);
        $config->method('isEnabled')->willReturn($enabled);
        $config->method('isHomePageOnly')->willReturn($homeOnly);
        $request = $this->createMock(Http::class);
        $request->method('getFullActionName')->willReturn($action);

        $this->assertSame($expected, (new Preloader($config, $request))->canShow());
    }

    public static function canShowProvider(): array
    {
        return [
            'disabled' => [false, false, 'cms_index_index', false],
            'all pages' => [true, false, 'catalog_product_view', true],
            'home only, on home' => [true, true, 'cms_index_index', true],
            'home only, elsewhere' => [true, true, 'catalog_product_view', false],
        ];
    }

    public function testGetColorCssContainsBothColors(): void
    {
        $config = $this->createMock(Config::class);
        $config->method('getOverlayColor')->willReturn('#000000');
        $config->method('getAccentColor')->willReturn('#ff0000');

        $this->assertSame(
            '.hs-preloader{--hs-preloader-overlay:#000000;--hs-preloader-accent:#ff0000}',
            (new Preloader($config, $this->createMock(Http::class)))->getColorCss()
        );
    }
}
