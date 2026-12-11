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
use Mailchimp\Core\Types\ArrayType;
use DateTime;
use Mailchimp\Core\Types\Union;
use Mailchimp\Core\Types\Date;

/**
 * The status of a batch request
 */
class Batch extends JsonSerializableType
{
    /**
     * @var ?array<BatchLinksItem> $links A list of link types and descriptions for the API schema documents.
     */
    #[JsonProperty('_links'), ArrayType([BatchLinksItem::class])]
    public ?array $links;

    /**
     * @var (
     *    DateTime
     *   |value-of<BatchCompletedAtOne>
     * )|null $completedAt The date and time when all operations in the batch request completed in ISO 8601 format.
     */
    #[JsonProperty('completed_at'), Union('datetime', 'string', 'null')]
    public DateTime|string|null $completedAt;

    /**
     * @var ?int $erroredOperations The number of completed operations that returned an error.
     */
    #[JsonProperty('errored_operations')]
    public ?int $erroredOperations;

    /**
     * @var ?int $finishedOperations The number of completed operations. This includes operations that returned an error.
     */
    #[JsonProperty('finished_operations')]
    public ?int $finishedOperations;

    /**
     * @var ?string $id A string that uniquely identifies this batch request.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $responseBodyUrl The URL of the gzipped archive of the results of all the operations.
     */
    #[JsonProperty('response_body_url')]
    public ?string $responseBodyUrl;

    /**
     * @var ?value-of<BatchStatus> $status The status of the batch call. [Learn more](https://mailchimp.com/developer/marketing/guides/run-async-requests-batch-endpoint/#check-the-status-of-a-batch-operation) about the batch operation status.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?DateTime $submittedAt The date and time when the server received the batch request in ISO 8601 format.
     */
    #[JsonProperty('submitted_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $submittedAt;

    /**
     * @var ?int $totalOperations The total number of operations to complete as part of this batch request. For GET requests requiring pagination, each page counts as a separate operation.
     */
    #[JsonProperty('total_operations')]
    public ?int $totalOperations;

    /**
     * @param array{
     *   links?: ?array<BatchLinksItem>,
     *   completedAt?: (
     *    DateTime
     *   |value-of<BatchCompletedAtOne>
     * )|null,
     *   erroredOperations?: ?int,
     *   finishedOperations?: ?int,
     *   id?: ?string,
     *   responseBodyUrl?: ?string,
     *   status?: ?value-of<BatchStatus>,
     *   submittedAt?: ?DateTime,
     *   totalOperations?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->links = $values['links'] ?? null;
        $this->completedAt = $values['completedAt'] ?? null;
        $this->erroredOperations = $values['erroredOperations'] ?? null;
        $this->finishedOperations = $values['finishedOperations'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->responseBodyUrl = $values['responseBodyUrl'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->submittedAt = $values['submittedAt'] ?? null;
        $this->totalOperations = $values['totalOperations'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
