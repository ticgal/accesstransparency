<?php

/**
 * -------------------------------------------------------------------------
 * AccessTransparency plugin for GLPI
 * Copyright (C) 2026 by the TICGAL Team.
 * https://www.tic.gal
 * -------------------------------------------------------------------------
 * LICENSE
 * This file is part of the AccessTransparency plugin.
 * AccessTransparency plugin is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 * AccessTransparency plugin is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 * You should have received a copy of the GNU General Public License
 * along with AccessTransparency. If not, see <http://www.gnu.org/licenses/>.
 * -------------------------------------------------------------------------
 * @package   accesstransparency
 * @author    the TICGAL team
 * @copyright Copyright (c) 2026 TICGAL team
 * @license   AGPL License 3.0 or (at your option) any later version
 *            http://www.gnu.org/licenses/agpl-3.0-standalone.html
 * @link      https://www.tic.gal
 * @since     2026
 * -------------------------------------------------------------------------
 */

use Glpi\Plugin\Hooks;
use GlpiPlugin\Accesstransparency\Config as PluginConfig;
use GlpiPlugin\Accesstransparency\Document as PluginDocument;
use GlpiPlugin\Accesstransparency\Log;
use GlpiPlugin\Accesstransparency\Profile as PluginProfile;

define('PLUGIN_ACCESSTRANSPARENCY_VERSION', '2.0.0-beta.1');
define('PLUGIN_ACCESSTRANSPARENCY_MIN_GLPI', '12.0.0');
// Exclusive upper bound
define('PLUGIN_ACCESSTRANSPARENCY_MAX_GLPI', '12.1.0');

/**
 * Plugin_Version_accesstransparency
 * @return array
 */
function plugin_version_accesstransparency(): array
{
    return [
        'name'          => 'Access Transparency',
        'version'       => PLUGIN_ACCESSTRANSPARENCY_VERSION,
        'author'        => '<a href="https://tic.gal">TICGAL</a>',
        'homepage'      => 'https://tic.gal',
        'license'       => 'AGPLv3+',
        'requirements'  => [
            'glpi' => [
                'min' => PLUGIN_ACCESSTRANSPARENCY_MIN_GLPI,
                'max' => PLUGIN_ACCESSTRANSPARENCY_MAX_GLPI,
            ],
        ],
    ];
}

/**
 * Plugin_Init_Accesstransparency
 * @return void
 */
function plugin_init_accesstransparency(): void
{
    /** @var array $PLUGIN_HOOKS */
    global $PLUGIN_HOOKS;

    Plugin::registerClass(PluginConfig::class, ['addtabon' => Config::class]);
    Plugin::registerClass(PluginProfile::class, ['addtabon' => Profile::class]);
    Plugin::registerClass(Log::class, ['addtabon' => User::class]);
    Plugin::registerClass(PluginDocument::class, ['addtabon' => Document::class]);

    // Document downloads are tracked server-side (see hook.php)
    $PLUGIN_HOOKS[Hooks::POST_INIT]['accesstransparency'] = 'plugin_accesstransparency_track_document_download';

    $PLUGIN_HOOKS[Hooks::ITEM_PURGE]['accesstransparency'] = [
        User::class => [Log::class, 'itemPurge'],
    ];

    $PLUGIN_HOOKS[Hooks::CONFIG_PAGE]['accesstransparency'] = 'front/config.form.php';
}
