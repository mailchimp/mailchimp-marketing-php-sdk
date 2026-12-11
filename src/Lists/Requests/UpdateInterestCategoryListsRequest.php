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

namespace Mailchimp\Lists\Requests;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;
use Mailchimp\Lists\Types\UpdateInterestCategoryListsRequestType;

class UpdateInterestCategoryListsRequest extends JsonSerializableType
{
    /**
     * @var ?int $displayOrder The order that the categories are displayed in the list. Lower numbers display first.
     */
    #[JsonProperty('display_order')]
    public ?int $displayOrder;

    /**
     * @var ?string $title The text description of this category. This field appears on signup forms and is often phrased as a question.
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var ?value-of<UpdateInterestCategoryListsRequestType> $type Determines how this category’s interests appear on signup forms.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @param array{
     *   displayOrder?: ?int,
     *   title?: ?string,
     *   type?: ?value-of<UpdateInterestCategoryListsRequestType>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->displayOrder = $values['displayOrder'] ?? null;
        $this->title = $values['title'] ?? null;
        $this->type = $values['type'] ?? null;
    }
}
