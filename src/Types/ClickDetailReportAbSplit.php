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
 * A breakdown of clicks by different groups of an A/B Split campaign. Does not return information about Multivariate Campaigns.
 */
class ClickDetailReportAbSplit extends JsonSerializableType
{
    /**
     * @var ?ClickDetailReportAbSplitA $a Stats for Group A.
     */
    #[JsonProperty('a')]
    public ?ClickDetailReportAbSplitA $a;

    /**
     * @var ?ClickDetailReportAbSplitB $b Stats for Group B.
     */
    #[JsonProperty('b')]
    public ?ClickDetailReportAbSplitB $b;

    /**
     * @param array{
     *   a?: ?ClickDetailReportAbSplitA,
     *   b?: ?ClickDetailReportAbSplitB,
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
