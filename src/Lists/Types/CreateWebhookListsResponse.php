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

namespace Mailchimp\Lists\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Traits\ListWebhooks;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Types\ListWebhooksLinksItem;
use Mailchimp\Types\ListWebhooksEvents;
use Mailchimp\Types\ListWebhooksSources;

class CreateWebhookListsResponse extends JsonSerializableType
{
    use ListWebhooks;

    /**
     * @var ?string $signingSecret The HMAC signing secret. Returned exactly once at creation. This should be stored securely; if lost, delete and recreate the webhook to obtain a new secret.
     */
    #[JsonProperty('signing_secret')]
    public ?string $signingSecret;

    /**
     * @param array{
     *   links?: ?array<ListWebhooksLinksItem>,
     *   events?: ?ListWebhooksEvents,
     *   id?: ?string,
     *   listId?: ?string,
     *   signingEnabled?: ?bool,
     *   sources?: ?ListWebhooksSources,
     *   url?: ?string,
     *   signingSecret?: ?string,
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
        $this->signingSecret = $values['signingSecret'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
