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
use Mailchimp\Core\Types\ArrayType;
use DateTime;
use Mailchimp\Core\Types\Date;

/**
 * Information about a specific connected site.
 */
class ConnectedSite extends JsonSerializableType
{
    /**
     * @var ?array<ConnectedSiteLinksItem> $links A list of link types and descriptions for the API schema documents.
     */
    #[JsonProperty('_links'), ArrayType([ConnectedSiteLinksItem::class])]
    public ?array $links;

    /**
     * @var ?DateTime $createdAt The date and time the connected site was created in ISO 8601 format.
     */
    #[JsonProperty('created_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdAt;

    /**
     * @var ?string $domain The connected site domain.
     */
    #[JsonProperty('domain')]
    public ?string $domain;

    /**
     * @var ?string $foreignId The unique identifier for the site.
     */
    #[JsonProperty('foreign_id')]
    public ?string $foreignId;

    /**
     * @var ?bool $isPixelEnabled Whether the Mailchimp tracking pixel is enabled for this connected site.
     */
    #[JsonProperty('is_pixel_enabled')]
    public ?bool $isPixelEnabled;

    /**
     * @var ?string $listId The unique identifier for the list associated with the connected site, if any. Required before enabling the Mailchimp tracking pixel.
     */
    #[JsonProperty('list_id')]
    public ?string $listId;

    /**
     * @var ?string $platform The platform of the connected site.
     */
    #[JsonProperty('platform')]
    public ?string $platform;

    /**
     * @var ?ConnectedSiteSiteScript $siteScript The script used to connect your site with Mailchimp.
     */
    #[JsonProperty('site_script')]
    public ?ConnectedSiteSiteScript $siteScript;

    /**
     * @var ?string $storeId The unique identifier for the ecommerce store that's associated with the connected site (if any). The store_id for a specific connected site can't change.
     */
    #[JsonProperty('store_id')]
    public ?string $storeId;

    /**
     * @var ?DateTime $updatedAt The date and time the connected site was last updated in ISO 8601 format.
     */
    #[JsonProperty('updated_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $updatedAt;

    /**
     * @param array{
     *   links?: ?array<ConnectedSiteLinksItem>,
     *   createdAt?: ?DateTime,
     *   domain?: ?string,
     *   foreignId?: ?string,
     *   isPixelEnabled?: ?bool,
     *   listId?: ?string,
     *   platform?: ?string,
     *   siteScript?: ?ConnectedSiteSiteScript,
     *   storeId?: ?string,
     *   updatedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->links = $values['links'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->domain = $values['domain'] ?? null;
        $this->foreignId = $values['foreignId'] ?? null;
        $this->isPixelEnabled = $values['isPixelEnabled'] ?? null;
        $this->listId = $values['listId'] ?? null;
        $this->platform = $values['platform'] ?? null;
        $this->siteScript = $values['siteScript'] ?? null;
        $this->storeId = $values['storeId'] ?? null;
        $this->updatedAt = $values['updatedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
