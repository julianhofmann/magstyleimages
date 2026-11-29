<?php

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') || die();

call_user_func(static function (): void {
    // Adds the content element to the "Type" dropdown
    ExtensionManagementUtility::addTcaSelectItem(
        'tt_content',
        'CType',
        [
            'label' => 'LLL:EXT:magstyleimages/Resources/Private/Language/locallang.xlf:magstyleimages_images.title',
            'description' => 'LLL:EXT:magstyleimages/Resources/Private/Language/locallang.xlf:magstyleimages_images.description',
            'value' => 'magstyleimages_images',
            'icon' => 'ce-magstyleimages',
            'group' => 'default',
        ],
        'textpic',
        'after',
    );
    $GLOBALS['TCA']['tt_content']['ctrl']['typeicon_classes']['magstyleimages_images'] = 'ce-magstyleimages';

    // use the $GLOBALS['TCA'] definition from textpic
    $GLOBALS['TCA']['tt_content']['types']['magstyleimages_images']['showitem'] = $GLOBALS['TCA']['tt_content']['types']['textpic']['showitem'];
    $GLOBALS['TCA']['tt_content']['types']['magstyleimages_images']['columnsOverrides'] ??= [];
    $GLOBALS['TCA']['tt_content']['types']['magstyleimages_images']['columnsOverrides'] = array_merge_recursive(
        $GLOBALS['TCA']['tt_content']['types']['textpic']['columnsOverrides'],
        $GLOBALS['TCA']['tt_content']['types']['magstyleimages_images']['columnsOverrides']
    );
    $GLOBALS['TCA']['tt_content']['types']['magstyleimages_images']['columnsOverrides']['image']['config']['maxitems'] = 8;
    $GLOBALS['TCA']['tt_content']['types']['magstyleimages_images']['columnsOverrides']['image']['config']['minitems'] = 1;
});
