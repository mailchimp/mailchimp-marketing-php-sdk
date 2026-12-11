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

namespace Mailchimp\Lists\Types;

use Mailchimp\Core\Json\JsonSerializableType;
use Mailchimp\Core\Json\JsonProperty;

/**
 * Options for customizing your signup form header.
 */
class CreateSignupFormListsRequestHeader extends JsonSerializableType
{
    /**
     * @var ?value-of<CreateSignupFormListsRequestHeaderImageAlign> $imageAlign Image alignment.
     */
    #[JsonProperty('image_align')]
    public ?string $imageAlign;

    /**
     * @var ?string $imageAlt Alt text for the image.
     */
    #[JsonProperty('image_alt')]
    public ?string $imageAlt;

    /**
     * @var ?string $imageBorderColor Image border color.
     */
    #[JsonProperty('image_border_color')]
    public ?string $imageBorderColor;

    /**
     * @var ?value-of<CreateSignupFormListsRequestHeaderImageBorderStyle> $imageBorderStyle Image border style.
     */
    #[JsonProperty('image_border_style')]
    public ?string $imageBorderStyle;

    /**
     * @var ?string $imageBorderWidth Image border width.
     */
    #[JsonProperty('image_border_width')]
    public ?string $imageBorderWidth;

    /**
     * @var ?string $imageHeight Image height, in pixels.
     */
    #[JsonProperty('image_height')]
    public ?string $imageHeight;

    /**
     * @var ?string $imageLink The URL that the header image will link to.
     */
    #[JsonProperty('image_link')]
    public ?string $imageLink;

    /**
     * @var ?value-of<CreateSignupFormListsRequestHeaderImageTarget> $imageTarget Image link target.
     */
    #[JsonProperty('image_target')]
    public ?string $imageTarget;

    /**
     * @var ?string $imageUrl Header image URL.
     */
    #[JsonProperty('image_url')]
    public ?string $imageUrl;

    /**
     * @var ?string $imageWidth Image width, in pixels.
     */
    #[JsonProperty('image_width')]
    public ?string $imageWidth;

    /**
     * @var ?string $text Header text.
     */
    #[JsonProperty('text')]
    public ?string $text;

    /**
     * @param array{
     *   imageAlign?: ?value-of<CreateSignupFormListsRequestHeaderImageAlign>,
     *   imageAlt?: ?string,
     *   imageBorderColor?: ?string,
     *   imageBorderStyle?: ?value-of<CreateSignupFormListsRequestHeaderImageBorderStyle>,
     *   imageBorderWidth?: ?string,
     *   imageHeight?: ?string,
     *   imageLink?: ?string,
     *   imageTarget?: ?value-of<CreateSignupFormListsRequestHeaderImageTarget>,
     *   imageUrl?: ?string,
     *   imageWidth?: ?string,
     *   text?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->imageAlign = $values['imageAlign'] ?? null;
        $this->imageAlt = $values['imageAlt'] ?? null;
        $this->imageBorderColor = $values['imageBorderColor'] ?? null;
        $this->imageBorderStyle = $values['imageBorderStyle'] ?? null;
        $this->imageBorderWidth = $values['imageBorderWidth'] ?? null;
        $this->imageHeight = $values['imageHeight'] ?? null;
        $this->imageLink = $values['imageLink'] ?? null;
        $this->imageTarget = $values['imageTarget'] ?? null;
        $this->imageUrl = $values['imageUrl'] ?? null;
        $this->imageWidth = $values['imageWidth'] ?? null;
        $this->text = $values['text'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
