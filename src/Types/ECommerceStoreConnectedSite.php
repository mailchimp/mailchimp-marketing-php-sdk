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
 * The Connected Site associated with the store.
 */
class ECommerceStoreConnectedSite extends JsonSerializableType
{
    /**
     * @var ?string $siteForeignId The unique identifier for the connected site.
     */
    #[JsonProperty('site_foreign_id')]
    public ?string $siteForeignId;

    /**
     * @var ?ECommerceStoreConnectedSiteSiteScript $siteScript The script used to connect your site with Mailchimp.
     */
    #[JsonProperty('site_script')]
    public ?ECommerceStoreConnectedSiteSiteScript $siteScript;

    /**
     * @param array{
     *   siteForeignId?: ?string,
     *   siteScript?: ?ECommerceStoreConnectedSiteSiteScript,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->siteForeignId = $values['siteForeignId'] ?? null;
        $this->siteScript = $values['siteScript'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
