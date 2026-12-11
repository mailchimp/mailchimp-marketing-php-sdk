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

namespace Mailchimp\Core\Pagination;

use Generator;

/**
 * @template TRequest of object
 * @template TResponse
 * @template TItem
 * @extends Pager<TItem>
 * @internal Use the Pager class
 */
class OffsetPager extends Pager
{
    /** @var TRequest */
    private $request;

    /** @var callable(TRequest): TResponse */
    private $getNextPage;

    /** @var callable(TRequest): int */
    private $getOffset;

    /** @var callable(TRequest, int): void */
    private $setOffset;

    /** @var ?callable(TRequest): ?int */
    private $getStep;

    /** @var callable(TResponse): ?array<TItem> */
    private $getItems;

    /** @var ?callable(TResponse): ?bool */
    private $hasNextPage;

    /**
     * @param TRequest $request
     * @param callable(TRequest): TResponse $getNextPage
     * @param callable(TRequest): int $getOffset
     * @param callable(TRequest, int): void $setOffset
     * @param ?callable(TRequest): ?int $getStep
     * @param callable(TResponse): ?array<TItem> $getItems
     * @param ?callable(TResponse): ?bool $hasNextPage
     */
    public function __construct(
        $request,
        callable $getNextPage,
        callable $getOffset,
        callable $setOffset,
        ?callable $getStep,
        callable $getItems,
        ?callable $hasNextPage
    ) {
        $this->request = clone $request;
        $this->getNextPage = $getNextPage;
        $this->getOffset = $getOffset;
        $this->setOffset = $setOffset;
        $this->getStep = $getStep;
        $this->getItems = $getItems;
        $this->hasNextPage = $hasNextPage;
    }

    /**
     * @return Generator<int, Page<TItem>>
     */
    public function getPages(): Generator
    {
        $hasStep = $this->getStep !== null && ($this->getStep)($this->request) !== null;
        $offset = ($this->getOffset)($this->request);
        do {
            $response = ($this->getNextPage)($this->request);
            $items = ($this->getItems)($response);
            $itemCount = $items !== null ? count($items) : 0;
            $hasNextPage = $this->hasNextPage !== null ? ($this->hasNextPage)($response) : $itemCount > 0;
            if ($items !== null) {
                yield new Page($items);
            }

            if ($hasStep) {
                $offset += $items !== null ? count($items) : 1;
            } else {
                $offset++;
            }

            ($this->setOffset)($this->request, $offset);
        } while ($hasNextPage);
    }
}
