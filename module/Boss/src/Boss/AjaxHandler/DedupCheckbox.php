<?php

/**
 * Ajax handler for toggling the deduplication checkbox.
 *
 * PHP version 8
 *
 * Copyright (C) Bibliotheksservice-Zentrum Baden-Württemberg 2026.
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License version 2,
 * as published by the Free Software Foundation.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, see
 * <https://www.gnu.org/licenses/>.
 *
 * @category BOSS
 * @package  AjaxHandler
 * @author   Sebastian Sahli <sebastian.sahli@bsz-bw.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://www.bsz-bw.de/boss.html
 */

namespace Boss\AjaxHandler;

use Boss\Session\Storage;
use Laminas\Mvc\Controller\Plugin\Params;

/**
 * Ajax handler for toggling the deduplication checkbox.
 *
 * @category BOSS
 * @package  AjaxHandler
 * @author   Sebastian Sahli <sebastian.sahli@bsz-bw.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://www.bsz-bw.de/boss.html
 */
class DedupCheckbox extends \VuFind\AjaxHandler\AbstractBase
{
    protected Storage $storage;

    public function __construct(Storage $storage)
    {
        $this->storage = $storage;
    }


    public function handleRequest(Params $params): array
    {
        $status = $params->fromPost('status') == 'true';
        $this->storage->set('group', $status);
        return $this->formatResponse([], 200);
    }
}
