<?php
declare(strict_types=1);

namespace HagglerStudio\Preloader\Model;

use HagglerStudio\Preloader\Model\Config\Source\Animation;
use HagglerStudio\Preloader\Model\Config\Source\DisplayOn;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Typed access to the preloader settings. Invalid stored values fall back to safe defaults.
 */
class Config
{
    public const XML_PATH_ENABLED = 'hagglerstudio_preloader/general/enabled';
    public const XML_PATH_DISPLAY_ON = 'hagglerstudio_preloader/general/display_on';
    public const XML_PATH_MAX_WAIT = 'hagglerstudio_preloader/general/max_wait';
    public const XML_PATH_ANIMATION = 'hagglerstudio_preloader/appearance/animation';
    public const XML_PATH_OVERLAY_COLOR = 'hagglerstudio_preloader/appearance/overlay_color';
    public const XML_PATH_ACCENT_COLOR = 'hagglerstudio_preloader/appearance/accent_color';

    public const DEFAULT_MAX_WAIT = 5000;
    public const MIN_MAX_WAIT = 500;
    public const MAX_MAX_WAIT = 30000;
    public const DEFAULT_OVERLAY_COLOR = '#ffffff';
    public const DEFAULT_ACCENT_COLOR = '#1979c3';

    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig
    ) {
    }

    /**
     * Whether the preloader is enabled for the current store
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_ENABLED, ScopeInterface::SCOPE_STORE);
    }

    /**
     * Whether the preloader is limited to the home page
     *
     * @return bool
     */
    public function isHomePageOnly(): bool
    {
        return $this->getValue(self::XML_PATH_DISPLAY_ON) === DisplayOn::HOME_PAGE;
    }

    /**
     * Longest time in milliseconds that the preloader may stay visible
     *
     * @return int
     */
    public function getMaxWait(): int
    {
        $value = $this->getValue(self::XML_PATH_MAX_WAIT);
        if (!ctype_digit($value)) {
            return self::DEFAULT_MAX_WAIT;
        }

        return max(self::MIN_MAX_WAIT, min(self::MAX_MAX_WAIT, (int)$value));
    }

    /**
     * Animation code, always one of the Animation source constants
     *
     * @return string
     */
    public function getAnimation(): string
    {
        $value = $this->getValue(self::XML_PATH_ANIMATION);

        return in_array($value, [Animation::SPINNER, Animation::DOTS, Animation::BAR], true)
            ? $value
            : Animation::SPINNER;
    }

    /**
     * Overlay background as a hex color
     *
     * @return string
     */
    public function getOverlayColor(): string
    {
        return $this->getColor(self::XML_PATH_OVERLAY_COLOR, self::DEFAULT_OVERLAY_COLOR);
    }

    /**
     * Animation color as a hex color
     *
     * @return string
     */
    public function getAccentColor(): string
    {
        return $this->getColor(self::XML_PATH_ACCENT_COLOR, self::DEFAULT_ACCENT_COLOR);
    }

    /**
     * Read a color and reject anything that is not a 3 or 6 digit hex value
     *
     * @param string $path
     * @param string $default
     * @return string
     */
    private function getColor(string $path, string $default): string
    {
        $value = $this->getValue($path);

        return preg_match('/^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/iD', $value) ? $value : $default;
    }

    /**
     * Read a trimmed store-scoped value
     *
     * @param string $path
     * @return string
     */
    private function getValue(string $path): string
    {
        return trim((string)$this->scopeConfig->getValue($path, ScopeInterface::SCOPE_STORE));
    }
}
