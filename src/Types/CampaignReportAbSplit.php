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
 * General stats about different groups of an A/B Split campaign. Does not return information about Multivariate Campaigns.
 */
class CampaignReportAbSplit extends JsonSerializableType
{
    /**
     * @var ?CampaignReportAbSplitA $a Stats for Campaign A.
     */
    #[JsonProperty('a')]
    public ?CampaignReportAbSplitA $a;

    /**
     * @var ?CampaignReportAbSplitB $b Stats for Campaign B.
     */
    #[JsonProperty('b')]
    public ?CampaignReportAbSplitB $b;

    /**
     * @param array{
     *   a?: ?CampaignReportAbSplitA,
     *   b?: ?CampaignReportAbSplitB,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->a = $values['a'] ?? null;
        $this->b = $values['b'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
