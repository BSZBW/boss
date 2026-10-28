<?php

/**
 * Storage for session variables with optional cookie fallback.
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
 * @package  Session
 * @author   Sebastian Sahli <sebastian.sahli@bsz-bw.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://www.bsz-bw.de/boss.html
 */

namespace Boss\Session;

use Laminas\Session\Container;
use VuFind\Cookie\CookieManager;

/**
 * Storage for session variables with optional cookie fallback.
 *
 * @category BOSS
 * @package  Session
 * @author   Sebastian Sahli <sebastian.sahli@bsz-bw.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://www.bsz-bw.de/boss.html
 */
class Storage
{
    protected CookieManager $cookieManager;
    protected Container $sessionContainer;

    public function __construct(
        Container $sessionContainer,
        CookieManager $cookieManager
    ) {
        $this->sessionContainer = $sessionContainer;
        $this->cookieManager = $cookieManager;
    }

    public function set(
        string $key,
        string $value,
        bool $setCookie = false
    ): void {
        $this->sessionContainer->offsetSet($key, $value);
        if ($setCookie) {
            $this->cookieManager->set($key, $value);
        }
    }

    public function get(string $key): ?string
    {
        if ($this->sessionContainer->offsetExists($key)) {
            return $this->sessionContainer->offsetGet($key);
        } else {
            $value = $this->cookieManager->get($key);
            if ($value) {
                $this->sessionContainer->offsetSet($key, $value);
                return $value;
            }
        }
        return null;
    }

    public function has(string $key): bool
    {
        return $this->sessionContainer->offsetExists($key)
            || $this->cookieManager->get($key);
    }
}
