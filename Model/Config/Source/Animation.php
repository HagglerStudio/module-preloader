<?php
declare(strict_types=1);

namespace HagglerStudio\Preloader\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Animation implements OptionSourceInterface
{
    public const SPINNER = 'spinner';
    public const DOTS = 'dots';
    public const BAR = 'bar';

    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => self::SPINNER, 'label' => __('Spinner')],
            ['value' => self::DOTS, 'label' => __('Dots')],
            ['value' => self::BAR, 'label' => __('Progress Bar')],
        ];
    }
}
