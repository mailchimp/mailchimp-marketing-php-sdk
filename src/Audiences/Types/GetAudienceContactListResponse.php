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

namespace Mailchimp\Audiences\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Types\AudiencesContact;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Core\Types\ArrayType;

/**
 * An array of objects, each representing a contact record.
 */
class GetAudienceContactListResponse extends JsonSerializableType
{
    /**
     * @var ?array<AudiencesContact> $contacts An array of objects, each representing a contact record.
     */
    #[JsonProperty('contacts'), ArrayType([AudiencesContact::class])]
    public ?array $contacts;

    /**
     * @var ?string $nextCursor A cursor pointing to the last item on this page of the collection. Paginate through a collection of records by setting the `cursor` parameter on a subsequent request to this value.
     */
    #[JsonProperty('next_cursor')]
    public ?string $nextCursor;

    /**
     * @var ?array<GetAudienceContactListResponseLinksItem> $links A list of link types and descriptions for the API schema documents.
     */
    #[JsonProperty('_links'), ArrayType([GetAudienceContactListResponseLinksItem::class])]
    public ?array $links;

    /**
     * @param array{
     *   contacts?: ?array<AudiencesContact>,
     *   nextCursor?: ?string,
     *   links?: ?array<GetAudienceContactListResponseLinksItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->contacts = $values['contacts'] ?? null;
        $this->nextCursor = $values['nextCursor'] ?? null;
        $this->links = $values['links'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
