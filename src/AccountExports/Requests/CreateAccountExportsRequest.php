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

namespace Mailchimp\AccountExports\Requests;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\AccountExports\Types\CreateAccountExportsRequestIncludeStagesItem;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\ArrayType;
use DateTime;
use Mailchimp\Core\Types\Date;

class CreateAccountExportsRequest extends JsonSerializableType
{
    /**
     * @var array<value-of<CreateAccountExportsRequestIncludeStagesItem>> $includeStages The stages of an account export to include.
     */
    #[JsonProperty('include_stages'), ArrayType(['string'])]
    public array $includeStages;

    /**
     * @var ?DateTime $sinceTimestamp An ISO 8601 date that will limit the export to only records created after a given time. For instance, the reports stage will contain any campaign sent after the given timestamp. Audiences, however, are excluded from this limit.
     */
    #[JsonProperty('since_timestamp'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $sinceTimestamp;

    /**
     * @param array{
     *   includeStages: array<value-of<CreateAccountExportsRequestIncludeStagesItem>>,
     *   sinceTimestamp?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->includeStages = $values['includeStages'];
        $this->sinceTimestamp = $values['sinceTimestamp'] ?? null;
    }
}
