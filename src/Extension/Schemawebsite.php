<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  System.Schemawebsite
 *
 * @copyright   Copyright (C) 2026 AlterJoomla. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace AlterJoomla\Plugin\System\Schemawebsite\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Application\CMSApplication;
use Joomla\CMS\Event\Model\PrepareFormEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Uri\Uri;
use Joomla\Event\SubscriberInterface;
use Throwable;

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
     * Adds the Schema WebSite tab to menu items.
     */
    public function onContentPrepareForm(PrepareFormEvent $event): void
    {
        $form = $event->getForm();

        if ($form->getName() !== 'com_menus.item') {
            return;
        }

        $form->loadFile(
            JPATH_PLUGINS . '/system/schemawebsite/forms/menu_website.xml',
            false
        );
    }

    /**
     * Outputs WebSite JSON-LD only on the exact page matching the configured menu item.
     */
    public function onBeforeCompileHead(): void
    {
        $app = $this->getApplication();

        if (!$app instanceof CMSApplication || !$app->isClient('site')) {
            return;
        }

        $menu = $app->getMenu()->getActive();

        if (!$menu) {
            return;
        }

        // The menu item must have a recognizable component query.
        $query = $menu->query ?? null;

        if (!is_array($query) || empty($query['option'])) {
            return;
        }

        $input  = $app->getInput();
        $option = $input->getCmd('option');
        $view   = $input->getCmd('view');
        $id     = $input->getInt('id');

        if ($query['option'] !== $option) {
            return;
        }

        if (isset($query['view']) && $query['view'] !== $view) {
            return;
        }

        if (isset($query['id']) && (int) $query['id'] !== $id) {
            return;
        }

        $params = $menu->getParams();

        if ((int) $params->get('schemawebsite_enabled', 0) !== 1) {
            return;
        }

        // Name is required: without it no JSON-LD is generated.
        $rawName = $params->get('schemawebsite_name', '');
        $name    = is_string($rawName) ? trim($rawName) : '';

        if ($name === '') {
            return;
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type'    => 'WebSite',
            'name'     => $name,
        ];

        $rawAltName    = $params->get('schemawebsite_alternateName', '');
        $alternateName = is_string($rawAltName) ? trim($rawAltName) : '';

        if ($alternateName !== '') {
            $schema['alternateName'] = $alternateName;
        }

        // If URL is omitted, fall back to the root URL configured in Joomla!.
        $rawUrl = $params->get('schemawebsite_url', '');
        $url    = is_string($rawUrl) ? trim($rawUrl) : '';

        if ($url === '') {
            $url = Uri::root();
        }

        if (!$this->isValidHttpUrl($url)) {
            return;
        }

        $schema['url'] = $url;

        // Manual override; otherwise menu item language, then application language.
        $rawLang    = $params->get('schemawebsite_inLanguage', '');
        $inLanguage = is_string($rawLang) ? trim($rawLang) : '';

        if ($inLanguage === '') {
            $menuLanguage = trim((string) ($menu->language ?? ''));

            if ($menuLanguage !== '' && $menuLanguage !== '*') {
                $inLanguage = $menuLanguage;
            } else {
                $inLanguage = $app->getLanguage()->getTag();
            }
        }

        if ($inLanguage !== '') {
            $schema['inLanguage'] = $inLanguage;
        }

        try {
            $json = json_encode(
                $schema,
                JSON_UNESCAPED_SLASHES
                | JSON_UNESCAPED_UNICODE
                | JSON_PRETTY_PRINT
                | JSON_HEX_TAG
                | JSON_HEX_APOS
                | JSON_HEX_AMP
                | JSON_HEX_QUOT
                | JSON_THROW_ON_ERROR
            );
        } catch (Throwable $exception) {
            return;
        }

        $app->getDocument()->addScriptDeclaration(
            $json,
            'application/ld+json'
        );
    }

    private function isValidHttpUrl(string $url): bool
    {
        if ($url === '' || preg_match('/\s/', $url) || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        $parts = parse_url($url);

        if (!is_array($parts) || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
            return false;
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));

        return in_array($scheme, ['http', 'https'], true);
    }
}
