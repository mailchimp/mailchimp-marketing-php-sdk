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

namespace Mailchimp\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;

/**
 * The script used to connect your site with Mailchimp.
 */
class ECommerceStoreConnectedSiteSiteScript extends JsonSerializableType
{
    /**
     * @var ?string $fragment A pre-built script that you can copy-and-paste into your site to integrate it with Mailchimp.
     */
    #[JsonProperty('fragment')]
    public ?string $fragment;

    /**
     * @var ?string $url The URL used for any integrations that offer built-in support for connected sites.
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @param array{
     *   fragment?: ?string,
     *   url?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->fragment = $values['fragment'] ?? null;
        $this->url = $values['url'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
