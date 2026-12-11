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

class SurveyQuestionReportOptionsItem extends JsonSerializableType
{
    /**
     * @var ?int $count The count of responses that selected this survey question option.
     */
    #[JsonProperty('count')]
    public ?int $count;

    /**
     * @var ?string $id The ID for this survey question option.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $label The label for this survey question option.
     */
    #[JsonProperty('label')]
    public ?string $label;

    /**
     * @param array{
     *   count?: ?int,
     *   id?: ?string,
     *   label?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->count = $values['count'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->label = $values['label'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
