<?php

declare(strict_types=1);
namespace Webenergy\Magstyleimages\ViewHelpers\Math;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Math: Round
 *
 * Rounds off $a which can be either an array-accessible
 * value (Iterator+ArrayAccess || array) or a raw numeric
 * value.
 */
class RoundViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        parent::initializeArguments();
        $this->registerArgument('a', 'mixed', 'First number for calculation');
        $this->registerArgument('decimals', 'integer', 'Number of decimals', false, 0);
    }

    /**
     * @SuppressWarnings("PHPMD.UnusedFormalParameter")
     */
    public function render(): float|int
    {
        $value = $this->renderChildren();
        return $this->calculate($value);
    }

    /**
     * @param float|int|string|iterable|array $value
     * @return int|float
     */
    protected function calculate($value): int|float
    {
        if (!is_scalar($value)) {
            return 0;
        }

        /** @var int|float|string $value */
        return round((float)$value, $this->arguments['decimals']);
    }
}
