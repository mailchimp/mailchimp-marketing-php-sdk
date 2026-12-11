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

namespace Mailchimp\Automations\Requests;

use Mailchimp\Core\Json\JsonSerializableType;
use DateTime;
use Mailchimp\Automations\Types\ListAutomationsRequestStatus;

class ListAutomationsRequest extends JsonSerializableType
{
    /**
     * @var ?int $count The number of records to return. Default value is 10. Maximum value is 1000
     */
    public ?int $count;

    /**
     * @var ?int $offset Used for [pagination](https://mailchimp.com/developer/marketing/docs/methods-parameters/#pagination), this is the number of records from a collection to skip. Default value is 0.
     */
    public ?int $offset;

    /**
     * @var ?array<string> $fields A comma-separated list of fields to return. Reference parameters of sub-objects with dot notation.
     */
    public ?array $fields;

    /**
     * @var ?array<string> $excludeFields A comma-separated list of fields to exclude. Reference parameters of sub-objects with dot notation.
     */
    public ?array $excludeFields;

    /**
     * @var ?DateTime $beforeCreateTime Restrict the response to automations created before this time. Uses the ISO 8601 time format: 2015-10-21T15:41:36+00:00.
     */
    public ?DateTime $beforeCreateTime;

    /**
     * @var ?DateTime $sinceCreateTime Restrict the response to automations created after this time. Uses the ISO 8601 time format: 2015-10-21T15:41:36+00:00.
     */
    public ?DateTime $sinceCreateTime;

    /**
     * @var ?DateTime $beforeStartTime Restrict the response to automations started before this time. Uses the ISO 8601 time format: 2015-10-21T15:41:36+00:00.
     */
    public ?DateTime $beforeStartTime;

    /**
     * @var ?DateTime $sinceStartTime Restrict the response to automations started after this time. Uses the ISO 8601 time format: 2015-10-21T15:41:36+00:00.
     */
    public ?DateTime $sinceStartTime;

    /**
     * @var ?value-of<ListAutomationsRequestStatus> $status Restrict the results to automations with the specified status.
     */
    public ?string $status;

    /**
     * @param array{
     *   count?: ?int,
     *   offset?: ?int,
     *   fields?: ?array<string>,
     *   excludeFields?: ?array<string>,
     *   beforeCreateTime?: ?DateTime,
     *   sinceCreateTime?: ?DateTime,
     *   beforeStartTime?: ?DateTime,
     *   sinceStartTime?: ?DateTime,
     *   status?: ?value-of<ListAutomationsRequestStatus>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->count = $values['count'] ?? null;
        $this->offset = $values['offset'] ?? null;
        $this->fields = $values['fields'] ?? null;
        $this->excludeFields = $values['excludeFields'] ?? null;
        $this->beforeCreateTime = $values['beforeCreateTime'] ?? null;
        $this->sinceCreateTime = $values['sinceCreateTime'] ?? null;
        $this->beforeStartTime = $values['beforeStartTime'] ?? null;
        $this->sinceStartTime = $values['sinceStartTime'] ?? null;
        $this->status = $values['status'] ?? null;
    }
}
