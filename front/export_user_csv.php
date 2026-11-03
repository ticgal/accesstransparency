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

use Glpi\Exception\Http\NotFoundHttpException;
use GlpiPlugin\Accesstransparency\Csvexport;
use GlpiPlugin\Accesstransparency\Log;

if (!Plugin::isPluginActive('accesstransparency')) {
    throw new NotFoundHttpException();
}

Session::checkRight(Log::$rightname, READ);

$user = new User();
$users_id = (int) ($_GET['id'] ?? 0);
// Same checks as the User tab (core checks can(READ) before loading a tab): the itemtype right, the item scope
// and, since GLPI 12, a recent re-authentication (User requires it, like its form)
$input = null;
$reauth_needed = null;
if ($users_id <= 0 || !$user->can($users_id, READ, $input, $reauth_needed)) {
    if ($reauth_needed) {
        User::redirectToReauthPrompt();
    }
    throw new NotFoundHttpException();
}

$filters = Log::normalizeFilters($_GET['filters'] ?? []);
$sql_filters = Log::convertFiltersValuesToSqlCriteria($filters);

$rows = [];
foreach (Log::getHistoryData($user, 0, Csvexport::MAX_ROWS, $sql_filters) as $log) {
    $rows[] = [
        $log['id'],
        $log['source_type'],
        $log['source_date'],
        $log['message'],
    ];
}
if (countElementsInTable(Log::getTable(), ['users_id' => $users_id] + $sql_filters) > Csvexport::MAX_ROWS) {
    $rows[] = Csvexport::getTruncatedRow(4);
}

return (new Csvexport(
    sprintf('accesstransparency-user-%d.csv', $users_id),
    [__('ID'), __('Source'), _n('Date', 'Dates', 1), __('Message')],
    $rows,
))->toResponse();
