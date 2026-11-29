<?php

declare(strict_types=1);

namespace Webenergy\Magstyleimages\Updates;

#[\TYPO3\CMS\Core\Attribute\UpgradeWizard('webenergyMagstyleimagesCTypeMigration')]
final class WebenergyMagstyleimagesCTypeMigration extends \TYPO3\CMS\Core\Upgrades\AbstractListTypeToCTypeUpdate
{
    public function getTitle(): string
    {
        return 'Migrate "Webenergy Magstyleimages" plugins to content elements.';
    }

    public function getDescription(): string
    {
        return 'The "Webenergy Magstyleimages" plugins are now registered as content element. Update migrates existing records and backend user permissions.';
    }

    /**
     * @return array<string, string>
     */
    protected function getListTypeToCTypeMapping(): array
    {
        return [
            'magstyleimages_images' => 'magstyleimages_images',
        ];
    }
}
