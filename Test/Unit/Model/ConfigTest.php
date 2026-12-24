<?php
declare(strict_types=1);

namespace HagglerStudio\Preloader\Test\Unit\Model;

use HagglerStudio\Preloader\Model\Config;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ConfigTest extends TestCase
{
    /**
     * @param bool $flag
     */
    #[DataProvider('enabledProvider')]
    public function testIsEnabledReadsStoreScope(bool $flag): void
    {
        $scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $scopeConfig->expects($this->once())
            ->method('isSetFlag')
            ->with(Config::XML_PATH_ENABLED, ScopeInterface::SCOPE_STORE)
            ->willReturn($flag);

        $this->assertSame($flag, (new Config($scopeConfig))->isEnabled());
    }

    public static function enabledProvider(): array
    {
        return ['enabled' => [true], 'disabled' => [false]];
    }

    #[DataProvider('displayOnProvider')]
    public function testIsHomePageOnly(?string $stored, bool $expected): void
    {
        $this->assertSame($expected, $this->config(Config::XML_PATH_DISPLAY_ON, $stored)->isHomePageOnly());
    }

    public static function displayOnProvider(): array
    {
        return ['home' => ['home', true], 'all' => ['all', false], 'missing' => [null, false]];
    }

    #[DataProvider('maxWaitProvider')]
    public function testGetMaxWait(?string $stored, int $expected): void
    {
        $this->assertSame($expected, $this->config(Config::XML_PATH_MAX_WAIT, $stored)->getMaxWait());
    }

    public static function maxWaitProvider(): array
    {
        return [
            'valid' => ['3000', 3000],
            'surrounding spaces' => [' 3000 ', 3000],
            'below minimum' => ['0', 500],
            'above maximum' => ['999999', 30000],
            'negative' => ['-1', 5000],
            'not a number' => ['1);alert(1', 5000],
            'missing' => [null, 5000],
        ];
    }

    #[DataProvider('animationProvider')]
    public function testGetAnimation(?string $stored, string $expected): void
    {
        $this->assertSame($expected, $this->config(Config::XML_PATH_ANIMATION, $stored)->getAnimation());
    }

    public static function animationProvider(): array
    {
        return [
            'spinner' => ['spinner', 'spinner'],
            'dots' => ['dots', 'dots'],
            'bar' => ['bar', 'bar'],
            'unknown' => ['confetti', 'spinner'],
            'missing' => [null, 'spinner'],
        ];
    }

    #[DataProvider('colorProvider')]
    public function testColorsRejectInvalidValues(?string $stored, ?string $expected): void
    {
        $this->assertSame(
            $expected ?? Config::DEFAULT_OVERLAY_COLOR,
            $this->config(Config::XML_PATH_OVERLAY_COLOR, $stored)->getOverlayColor()
        );
        $this->assertSame(
            $expected ?? Config::DEFAULT_ACCENT_COLOR,
            $this->config(Config::XML_PATH_ACCENT_COLOR, $stored)->getAccentColor()
        );
    }

    public static function colorProvider(): array
    {
        return [
            'six digits' => ['#A1b2C3', '#A1b2C3'],
            'three digits' => ['#abc', '#abc'],
            'no hash' => ['abcdef', null],
            'four digits' => ['#abcd', null],
            'markup' => ['#fff}</style><script>', null],
            'missing' => [null, null],
        ];
    }

    private function config(string $path, ?string $value): Config
    {
        $scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $scopeConfig->expects($this->once())
            ->method('getValue')
            ->with($path, ScopeInterface::SCOPE_STORE)
            ->willReturn($value);

        return new Config($scopeConfig);
    }
}
