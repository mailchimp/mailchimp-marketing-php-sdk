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
 * Configure a webhook for the given list.
 */
class AddWebhook extends JsonSerializableType
{
    /**
     * @var ?AddWebhookEvents $events The events that can trigger the webhook and whether they are enabled.
     */
    #[JsonProperty('events')]
    public ?AddWebhookEvents $events;

    /**
     * @var ?AddWebhookSources $sources The possible sources of any events that can trigger the webhook and whether they are enabled.
     */
    #[JsonProperty('sources')]
    public ?AddWebhookSources $sources;

    /**
     * @var ?string $url A valid URL for the Webhook.
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @param array{
     *   events?: ?AddWebhookEvents,
     *   sources?: ?AddWebhookSources,
     *   url?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->events = $values['events'] ?? null;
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
