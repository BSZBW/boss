<?php

/**
 * Factory for the deduplication checkbox Ajax handler.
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

use Laminas\ServiceManager\Exception\ServiceNotFoundException;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;

/**
 * Factory for the deduplication checkbox Ajax handler.
 *
 * @category BOSS
 * @package  AjaxHandler
 * @author   Sebastian Sahli <sebastian.sahli@bsz-bw.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://www.bsz-bw.de/boss.html
 */
class DedupCheckboxFactory implements FactoryInterface
{
    /**
     * @throws ContainerExceptionInterface
     * @throws ServiceNotFoundException
     * @throws \Exception
     */
    public function __invoke(
        ContainerInterface $container,
        $requestedName,
        ?array $options = null
    ) {
        if (!empty($options)) {
            throw new \Exception('Unexpected options sent to factory!');
        }

        return new $requestedName(
            $container->get('Boss\Session\Storage')
        );
    }
}
