<?php
declare(strict_types=1);

namespace HagglerStudio\Preloader\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class DisplayOn implements OptionSourceInterface
{
    public const ALL_PAGES = 'all';
    public const HOME_PAGE = 'home';

    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => self::ALL_PAGES, 'label' => __('All Pages')],
            ['value' => self::HOME_PAGE, 'label' => __('Home Page Only')],
        ];
    }
}
