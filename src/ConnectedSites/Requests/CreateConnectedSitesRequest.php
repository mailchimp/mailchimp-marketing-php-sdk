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

namespace Mailchimp\ConnectedSites\Requests;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;

class CreateConnectedSitesRequest extends JsonSerializableType
{
    /**
     * @var string $domain The connected site domain.
     */
    #[JsonProperty('domain')]
    public string $domain;

    /**
     * @var string $foreignId The unique identifier for the site.
     */
    #[JsonProperty('foreign_id')]
    public string $foreignId;

    /**
     * @var ?string $listId The unique identifier for the list associated with the connected site. Optional on create. Required before enabling the Mailchimp tracking pixel.
     */
    #[JsonProperty('list_id')]
    public ?string $listId;

    /**
     * @param array{
     *   domain: string,
     *   foreignId: string,
     *   listId?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->domain = $values['domain'];
        $this->foreignId = $values['foreignId'];
        $this->listId = $values['listId'] ?? null;
    }
}
