<?php

/**
 * Custom BSZ Koha authentication module.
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
 * @package  Auth
 * @author   Cornelius Hertfelder <cornelius.hertfelder@bsz-bw.de>
 * @author   Sebastian Sahli <sebastian.sahli@bsz-bw.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://www.bsz-bw.de/boss.html
 */

namespace Boss\Auth;

use Laminas\Http\Client;
use Laminas\Http\Client as HttpClient;
use VuFind\Config\Feature\SecretTrait;
use VuFind\Exception\Auth as AuthException;

/**
 * Custom BSZ Koha authentication module.
 *
 * @category BOSS
 * @package  Auth
 * @author   Cornelius Hertfelder <cornelius.hertfelder@bsz-bw.de>
 * @author   Sebastian Sahli <sebastian.sahli@bsz-bw.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://www.bsz-bw.de/boss.html
 */
class Koha extends \VuFind\Auth\AbstractBase
{
    use SecretTrait;

    /**
     * @throws AuthException
     * @throws \Exception
     */
    public function authenticate($request)
    {
        $username = trim($request->getPost()->get('username'));
        $password = trim($request->getPost()->get('password'));

        if ($username == '' || $password == '') {
            throw new AuthException('authentication_error_blank');
        }

        $data = [
            'user' => $username,
            'password' => $password,
            'service' => $this->getConfigKey('serviceid'),
        ];
        $json = json_encode($data);

        $client = new HttpClient();
        $client->setEncType(Client::ENC_URLENCODED);
        $client->setAdapter('\Laminas\Http\Client\Adapter\Curl')
            ->setUri($this->getConfigKey('url'))
            ->setMethod('POST')
            ->setOptions(['timeout' => 30])
            ->setHeaders([
                'accept' => 'application/json',
                'Content-Type' => 'application/json',
                'X-API-Key' => $this->getSecretFromConfig(
                    $this->config->Koha,
                    $this->getConfigKey('apikey')
                ),
            ])
            ->setRawBody($json);
        $response = $client->send();

        $json_response = $response->getContent();
        $data_response = json_decode($json_response);

        if ($response->getStatusCode() === 403) {
            throw new AuthException(
                'Invalid API token: ' . $data_response->detail
            );
        } elseif ($response->getStatusCode() !== 200 || !$data_response->auth) {
            throw new AuthException($data_response->message);
        }

        $user = $this->getOrCreateUserByUsername($username);
        $this->getUserService()->persistEntity($user);
        return $user;
    }

    /**
     * Check if the configuration is valid
     *
     * @return void
     * @throws AuthException
     */
    public function validateConfig(): void
    {
        if (!isset($this->config->Koha)) { 
            throw new AuthException(
                "Koha section is missing in your config.ini!"
            );
        }
        $requiredKeys = ['url', 'serviceid', 'apikey'];
        $secretKeys = ['apikey'];
        foreach (['url', 'serviceid', 'apikey'] as $prefix) {
            $requiredKey = $this->getConfigKey($prefix);
            if (
                !$this->hasConfigKey($requiredKey)
                && (!in_array($requiredKey, $secretKeys)
                    || !$this->hasConfigKey($requiredKey . '_file'))
            ) {
                throw new AuthException(
                    "Your Koha config is missing the required key "
                    . $requiredKey
                    . '.'
                );
            }
        }
    }

    public function hasConfigKey(string $key): bool
    {
        return isset($this->config->Koha->$key)
            && !empty($this->config->Koha->$key);
    }

    protected function getConfigKey(string $prefix): string
    {
        return $prefix;
    }

    protected function getApiKeyFromSecret(): string
    {
        return $this->getSecretFromConfig($this->config->Koha, 'apikey');
    }
}
