<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  System.Schemawebsite
 *
 * @copyright   Copyright (C) 2026 AlterJoomla. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use AlterJoomla\Plugin\System\Schemawebsite\Extension\Schemawebsite;
use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            function (Container $container) {
                $plugin = new Schemawebsite(
                    $container->get(DispatcherInterface::class),
                    (array) PluginHelper::getPlugin('system', 'schemawebsite')
                );
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            }
        );
    }
};
