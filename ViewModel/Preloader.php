<?php
declare(strict_types=1);

namespace HagglerStudio\Preloader\ViewModel;

use HagglerStudio\Preloader\Model\Config;
use Magento\Framework\App\Request\Http;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class Preloader implements ArgumentInterface
{
    private const HOME_PAGE_ACTION = 'cms_index_index';

    /**
     * @param Config $config
     * @param Http $request
     */
    public function __construct(
        private readonly Config $config,
        private readonly Http $request
    ) {
    }

    /**
     * Whether the preloader should be rendered on the current page
     *
     * @return bool
     */
    public function canShow(): bool
    {
        if (!$this->config->isEnabled()) {
            return false;
        }

        return !$this->config->isHomePageOnly()
            || $this->request->getFullActionName() === self::HOME_PAGE_ACTION;
    }

    /**
     * Animation code used as a CSS modifier
     *
     * @return string
     */
    public function getAnimation(): string
    {
        return $this->config->getAnimation();
    }

    /**
     * Longest time in milliseconds that the preloader may stay visible
     *
     * @return int
     */
    public function getMaxWait(): int
    {
        return $this->config->getMaxWait();
    }

    /**
     * CSS rule that passes the configured colors to the stylesheet
     *
     * @return string
     */
    public function getColorCss(): string
    {
        return sprintf(
            '.hs-preloader{--hs-preloader-overlay:%s;--hs-preloader-accent:%s}',
            $this->config->getOverlayColor(),
            $this->config->getAccentColor()
        );
    }
}
