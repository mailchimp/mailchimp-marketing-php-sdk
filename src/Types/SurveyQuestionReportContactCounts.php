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
 * For email question types, how many are new, known, or unknown contacts.
 */
class SurveyQuestionReportContactCounts extends JsonSerializableType
{
    /**
     * @var ?int $known The number of known contacts that responded to this survey.
     */
    #[JsonProperty('known')]
    public ?int $known;

    /**
     * @var ?int $new The number of new contacts that responded to this survey.
     */
    #[JsonProperty('new')]
    public ?int $new;

    /**
     * @var ?int $unknown The number of unknown contacts that responded to this survey.
     */
    #[JsonProperty('unknown')]
    public ?int $unknown;

    /**
     * @param array{
     *   known?: ?int,
     *   new?: ?int,
     *   unknown?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->known = $values['known'] ?? null;
        $this->new = $values['new'] ?? null;
        $this->unknown = $values['unknown'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
