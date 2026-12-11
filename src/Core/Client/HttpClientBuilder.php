<?php

// Copyright © 2026 Intuit Inc.
//
// Licensed under the Apache License, Version 2.0 (the "License");
// you may not use this file except in compliance with the License.
// You may obtain a copy of the License at
//
//     http://www.apache.org/licenses/LICENSE-2.0
//
// Unless required by applicable law or agreed to in writing, software
// distributed under the License is distributed on an "AS IS" BASIS,
// WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
// See the License for the specific language governing permissions and
// limitations under the License.
//
// SPDX-License-Identifier: Apache-2.0

namespace Mailchimp\Core\Client;

use Http\Discovery\Psr17FactoryDiscovery;
use Http\Discovery\Psr18ClientDiscovery;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

class HttpClientBuilder
{
    /**
     * Builds an HTTP client wrapped with retry and timeout support.
     *
     * @param ?ClientInterface $client
     * @param int $maxRetries
     * @return RetryDecoratingClient
     */
    public static function build(?ClientInterface $client = null, int $maxRetries = 2): RetryDecoratingClient
    {
        $client = self::baseClient($client);
        return new RetryDecoratingClient($client, $maxRetries);
    }

    /**
     * Resolves a PSR-18 client, using discovery if none is provided.
     *
     * @param ?ClientInterface $client
     * @return ClientInterface
     */
    public static function baseClient(?ClientInterface $client = null): ClientInterface
    {
        return $client ?? Psr18ClientDiscovery::find();
    }

    /**
     * Discovers a PSR-17 request factory.
     *
     * @return RequestFactoryInterface
     */
    public static function requestFactory(): RequestFactoryInterface
    {
        return Psr17FactoryDiscovery::findRequestFactory();
    }

    /**
     * Discovers a PSR-17 stream factory.
     *
     * @return StreamFactoryInterface
     */
    public static function streamFactory(): StreamFactoryInterface
    {
        return Psr17FactoryDiscovery::findStreamFactory();
    }
}
