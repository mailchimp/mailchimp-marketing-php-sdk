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

namespace Mailchimp\Templates\Requests;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;

class UpdateTemplatesRequest extends JsonSerializableType
{
    /**
     * @var ?string $folderId The id of the folder the template is currently in.
     */
    #[JsonProperty('folder_id')]
    public ?string $folderId;

    /**
     * @var ?string $html The raw HTML for the template. We  support the Mailchimp [Template Language](https://mailchimp.com/help/getting-started-with-mailchimps-template-language/) in any HTML code passed via the API.
     */
    #[JsonProperty('html')]
    public ?string $html;

    /**
     * @var ?string $name The name of the template.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @param array{
     *   folderId?: ?string,
     *   html?: ?string,
     *   name?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->folderId = $values['folderId'] ?? null;
        $this->html = $values['html'] ?? null;
        $this->name = $values['name'] ?? null;
    }
}
