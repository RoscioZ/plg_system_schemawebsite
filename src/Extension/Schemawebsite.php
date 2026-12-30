<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  System.Schemawebsite
 *
 * @copyright   (C) 2026 AlterJoomla!. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace AlterJoomla\Plugin\System\Schemawebsite\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Application\CMSApplication;
use Joomla\CMS\Document\HtmlDocument;
use Joomla\CMS\Event\Application\BeforeCompileHeadEvent;
use Joomla\CMS\Event\Model\PrepareFormEvent;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Uri\Uri;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Joomla\Event\SubscriberInterface;
use Joomla\Registry\Registry;

final class Schemawebsite extends CMSPlugin implements SubscriberInterface
{
    protected $autoloadLanguage = true;

    public static function getSubscribedEvents(): array
    {
        return [
            'onContentPrepareForm' => 'onContentPrepareForm',
            'onBeforeCompileHead'  => 'onBeforeCompileHead',
        ];
    }

    /**
     * Aggiunge i campi Schema WebSite esclusivamente alle homepage attive.
     */
    public function onContentPrepareForm(PrepareFormEvent $event): void
    {
        $form = $event->getForm();

        if ($form->getName() !== 'com_menus.item') {
            return;
        }

        $app = $this->getApplication();

        if (!$app instanceof CMSApplication || !$app->isClient('administrator')) {
            return;
        }

        $data   = $event->getData();
        $menuId = is_object($data)
            ? (int) ($data->id ?? 0)
            : (is_array($data) ? (int) ($data['id'] ?? 0) : 0);

        if ($menuId <= 0) {
            $menuId = $app->getInput()->getInt('id', 0);
        }

        if ($menuId <= 0) {
            return;
        }

        /** @var DatabaseInterface $db */
        $db    = Factory::getContainer()->get(DatabaseInterface::class);
        $query = $db->getQuery(true)
            ->select($db->quoteName(['home', 'language']))
            ->from($db->quoteName('#__menu'))
            ->where($db->quoteName('id') . ' = :id')
            ->bind(':id', $menuId, ParameterType::INTEGER);

        $row = $db->setQuery($query)->loadObject();

        if (!$row || (int) $row->home !== 1) {
            return;
        }

        if ((string) $row->language === '*' && PluginHelper::isEnabled('system', 'languagefilter')) {
            return;
        }

        $formPath = JPATH_PLUGINS . '/system/schemawebsite/forms/menu_website.xml';

        if (is_file($formPath)) {
            $form->loadFile($formPath, false);

            $adminDoc = $app->getDocument();

            if ($adminDoc instanceof HtmlDocument) {
                $adminDoc->getWebAssetManager()->addInlineStyle(
                    '#attrib-schemawebsite .hide-aware-inline-help { display: block !important; }'
                );
            }

            $detectedLang = ((string) $row->language !== '' && (string) $row->language !== '*')
                ? (string) $row->language
                : $app->getLanguage()->getTag();

            $form->setFieldAttribute('schemawebsite_inLanguage', 'hint', $detectedLang, 'params');
            $form->setFieldAttribute('schemawebsite_inlanguage', 'hint', $detectedLang, 'params');
        }
    }

    /**
     * Genera il markup JSON-LD WebSite esclusivamente sulla homepage attiva.
     */
    public function onBeforeCompileHead(BeforeCompileHeadEvent $event): void
    {
        $app = $this->getApplication();

        if (!$app instanceof CMSApplication || !$app->isClient('site')) {
            return;
        }

        $doc = $event->getDocument();

        if (!$doc instanceof HtmlDocument) {
            return;
        }

        $menu   = $app->getMenu();
        $active = $menu->getActive();

        if ($active === null || (int) $active->home !== 1) {
            return;
        }

        if ((string) $active->language === '*' && PluginHelper::isEnabled('system', 'languagefilter')) {
            return;
        }

        $menuParams = $active->getParams();

        if (
            !$menuParams instanceof Registry
            || (int) $menuParams->get('schemawebsite_enabled', 0) !== 1
        ) {
            return;
        }

        $siteName = trim((string) $menuParams->get('schemawebsite_name', ''));

        if ($siteName === '') {
            $siteName = trim((string) $app->get('sitename', ''));
        }

        if ($siteName === '') {
            return;
        }

        $canonicalUrl = trim((string) $menuParams->get('schemawebsite_url', ''));

        if ($canonicalUrl === '') {
            $canonicalUrl = rtrim(Uri::root(), '/') . '/';
        } else {
            $canonicalUrl = rtrim($canonicalUrl, '/') . '/';
        }

        $language = trim((string) $menuParams->get(
            'schemawebsite_inlanguage',
            $menuParams->get('schemawebsite_inLanguage', '')
        ));

        if ($language === '') {
            $language = ((string) $active->language !== '' && (string) $active->language !== '*')
                ? (string) $active->language
                : $app->getLanguage()->getTag();
        }

        $schema = [
            '@context'   => 'https://schema.org',
            '@type'      => 'WebSite',
            '@id'        => $canonicalUrl . '#website',
            'url'        => $canonicalUrl,
            'name'       => $siteName,
            'inLanguage' => $language,
        ];

        $alternateName = trim((string) $menuParams->get(
            'schemawebsite_alternatename',
            $menuParams->get('schemawebsite_alternateName', '')
        ));

        if ($alternateName !== '') {
            $schema['alternateName'] = $alternateName;
        }

        $json = json_encode(
            $schema,
            JSON_UNESCAPED_SLASHES
            | JSON_UNESCAPED_UNICODE
            | JSON_PRETTY_PRINT
            | JSON_HEX_TAG
            | JSON_HEX_AMP
            | JSON_HEX_APOS
            | JSON_HEX_QUOT
        );

        if (is_string($json) && $json !== '') {
            $doc->getWebAssetManager()->addInlineScript(
                $json,
                [],
                ['type' => 'application/ld+json']
            );
        }
    }
}
