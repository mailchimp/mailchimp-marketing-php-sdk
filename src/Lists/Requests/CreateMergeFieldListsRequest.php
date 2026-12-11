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
use Mailchimp\Lists\Types\CreateMergeFieldListsRequestOptions;
use Mailchimp\Lists\Types\CreateMergeFieldListsRequestType;

class CreateMergeFieldListsRequest extends JsonSerializableType
{
    /**
     * @var ?string $defaultValue The default value for the merge field if `null`.
     */
    #[JsonProperty('default_value')]
    public ?string $defaultValue;

    /**
     * @var ?int $displayOrder The order that the merge field displays on the list signup form.
     */
    #[JsonProperty('display_order')]
    public ?int $displayOrder;

    /**
     * @var ?string $helpText Extra text to help the subscriber fill out the form.
     */
    #[JsonProperty('help_text')]
    public ?string $helpText;

    /**
     * @var string $name The name of the merge field (audience field).
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?CreateMergeFieldListsRequestOptions $options Extra options for some merge field types.
     */
    #[JsonProperty('options')]
    public ?CreateMergeFieldListsRequestOptions $options;

    /**
     * @var ?bool $public Whether the merge field is displayed on the signup form.
     */
    #[JsonProperty('public')]
    public ?bool $public;

    /**
     * @var ?bool $required Whether the merge field is required to import a contact.
     */
    #[JsonProperty('required')]
    public ?bool $required;

    /**
     * @var ?string $tag The merge tag used for Mailchimp campaigns and [adding contact information](https://mailchimp.com/developer/marketing/docs/merge-fields/#add-merge-data-to-contacts).
     */
    #[JsonProperty('tag')]
    public ?string $tag;

    /**
     * @var value-of<CreateMergeFieldListsRequestType> $type The [type](https://mailchimp.com/developer/marketing/docs/merge-fields/#structure) for the merge field.
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @param array{
     *   name: string,
     *   type: value-of<CreateMergeFieldListsRequestType>,
     *   defaultValue?: ?string,
     *   displayOrder?: ?int,
     *   helpText?: ?string,
     *   options?: ?CreateMergeFieldListsRequestOptions,
     *   public?: ?bool,
     *   required?: ?bool,
     *   tag?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->defaultValue = $values['defaultValue'] ?? null;
        $this->displayOrder = $values['displayOrder'] ?? null;
        $this->helpText = $values['helpText'] ?? null;
        $this->name = $values['name'];
        $this->options = $values['options'] ?? null;
        $this->public = $values['public'] ?? null;
        $this->required = $values['required'] ?? null;
        $this->tag = $values['tag'] ?? null;
        $this->type = $values['type'];
    }
}
