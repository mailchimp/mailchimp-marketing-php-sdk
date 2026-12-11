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

namespace Mailchimp\SearchCampaigns\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Types\Campaigns;
use Mailchimp\Core\Json\JsonProperty;

class ListSearchCampaignsResponseResultsItem extends JsonSerializableType
{
    /**
     * @var ?Campaigns $campaign
     */
    #[JsonProperty('campaign')]
    public ?Campaigns $campaign;

    /**
     * @var ?string $snippet
     */
    #[JsonProperty('snippet')]
    public ?string $snippet;

    /**
     * @param array{
     *   campaign?: ?Campaigns,
     *   snippet?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->campaign = $values['campaign'] ?? null;
        $this->snippet = $values['snippet'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
