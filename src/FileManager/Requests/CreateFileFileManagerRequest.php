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

namespace Mailchimp\FileManager\Requests;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;

class CreateFileFileManagerRequest extends JsonSerializableType
{
    /**
     * @var string $fileData The base64-encoded contents of the file.
     */
    #[JsonProperty('file_data')]
    public string $fileData;

    /**
     * @var ?int $folderId The id of the folder.
     */
    #[JsonProperty('folder_id')]
    public ?int $folderId;

    /**
     * @var string $name The name of the file.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @param array{
     *   fileData: string,
     *   name: string,
     *   folderId?: ?int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->fileData = $values['fileData'];
        $this->folderId = $values['folderId'] ?? null;
        $this->name = $values['name'];
    }
}
