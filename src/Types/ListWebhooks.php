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

/**
 * Webhook configured for the given list.
 */
class ListWebhooks extends JsonSerializableType
{
    /**
     * @var ?array<ListWebhooksLinksItem> $links A list of link types and descriptions for the API schema documents.
     */
    #[JsonProperty('_links'), ArrayType([ListWebhooksLinksItem::class])]
    public ?array $links;

    /**
     * @var ?ListWebhooksEvents $events The events that can trigger the webhook and whether they are enabled.
     */
    #[JsonProperty('events')]
    public ?ListWebhooksEvents $events;

    /**
     * @var ?string $id An string that uniquely identifies this webhook.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $listId The unique id for the list.
     */
    #[JsonProperty('list_id')]
    public ?string $listId;

    /**
     * @var ?bool $signingEnabled Whether outbound deliveries are HMAC-signed.
     */
    #[JsonProperty('signing_enabled')]
    public ?bool $signingEnabled;

    /**
     * @var ?ListWebhooksSources $sources The possible sources of any events that can trigger the webhook and whether they are enabled.
     */
    #[JsonProperty('sources')]
    public ?ListWebhooksSources $sources;

    /**
     * @var ?string $url A valid URL for the Webhook.
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @param array{
     *   links?: ?array<ListWebhooksLinksItem>,
     *   events?: ?ListWebhooksEvents,
     *   id?: ?string,
     *   listId?: ?string,
     *   signingEnabled?: ?bool,
     *   sources?: ?ListWebhooksSources,
     *   url?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->links = $values['links'] ?? null;
        $this->events = $values['events'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->listId = $values['listId'] ?? null;
        $this->signingEnabled = $values['signingEnabled'] ?? null;
        $this->sources = $values['sources'] ?? null;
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
