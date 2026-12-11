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
 * The possible sources of any events that can trigger the webhook and whether they are enabled.
 */
class ListWebhooksSources extends JsonSerializableType
{
    /**
     * @var ?bool $admin Whether the webhook is triggered by admin-initiated actions in the web interface.
     */
    #[JsonProperty('admin')]
    public ?bool $admin;

    /**
     * @var ?bool $api Whether the webhook is triggered by actions initiated via the API.
     */
    #[JsonProperty('api')]
    public ?bool $api;

    /**
     * @var ?bool $user Whether the webhook is triggered by subscriber-initiated actions.
     */
    #[JsonProperty('user')]
    public ?bool $user;

    /**
     * @param array{
     *   admin?: ?bool,
     *   api?: ?bool,
     *   user?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->admin = $values['admin'] ?? null;
        $this->api = $values['api'] ?? null;
        $this->user = $values['user'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
