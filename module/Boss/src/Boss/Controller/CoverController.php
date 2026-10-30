<?php

/**
 * BOSS implementation of VuFind's cover controller.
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
 * @package  Controller
 * @author   Cornelius Hertfelder <cornelius.hertfelder@bsz-bw.de>
 * @author   Sebastian Sahli <sebastian.sahli@bsz-bw.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://www.bsz-bw.de/boss.html
 */

namespace Boss\Controller;

use Laminas\Http\Response;

/**
 * BOSS implementation of VuFind's cover controller.
 *
 * @category BOSS
 * @package  Controller
 * @author   Cornelius Hertfelder <cornelius.hertfelder@bsz-bw.de>
 * @author   Sebastian Sahli <sebastian.sahli@bsz-bw.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://www.bsz-bw.de/boss.html
 */
class CoverController extends \VuFind\Controller\CoverController
{
    protected function displayImage($type = null, $image = null): Response
    {
        $finalImage = $image ?: $this->loader->getImage();
        $finalType = $type ?: $this->loader->getContentType();

        $base64 = $this->params()->fromQuery('base64');
        if ($base64) {
            $finalImage = base64_encode($finalImage);
            $finalType = 'text/plain';
        }

        return parent::displayImage($finalType, $finalImage);
    }
}
