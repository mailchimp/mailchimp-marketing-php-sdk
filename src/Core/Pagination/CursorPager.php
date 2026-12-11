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
 * @template TCursor
 * @extends Pager<TItem>
 * @internal Use the Pager class
 */
class CursorPager extends Pager
{
    /** @var TRequest */
    private $request;

    /** @var callable(TRequest): TResponse */
    private $getNextPage;

    /** @var callable(TRequest, TCursor): void */
    private $setCursor;

    /** @var callable(TResponse): ?TCursor */
    private $getNextCursor;

    /** @var callable(TResponse): ?array<TItem> */
    private $getItems;

    /**
     * @param TRequest $request
     * @param callable(TRequest): TResponse $getNextPage
     * @param callable(TRequest, TCursor): void $setCursor
     * @param callable(TResponse): ?TCursor $getNextCursor
     * @param callable(TResponse): ?array<TItem> $getItems
     */
    public function __construct(
        $request,
        callable $getNextPage,
        callable $setCursor,
        callable $getNextCursor,
        callable $getItems
    ) {
        $this->request = clone $request;
        $this->getNextPage = $getNextPage;
        $this->setCursor = $setCursor;
        $this->getNextCursor = $getNextCursor;
        $this->getItems = $getItems;
    }

    /**
     * @return Generator<int, Page<TItem>>
     */
    public function getPages(): Generator
    {
        do {
            $response = ($this->getNextPage)($this->request);
            $items = ($this->getItems)($response);
            $nextCursor = ($this->getNextCursor)($response);
            if ($items !== null) {
                yield new Page($items);
            }

            if ($nextCursor === null || $nextCursor === '') {
                break;
            }

            ($this->setCursor)($this->request, $nextCursor);
        } while (true);
    }
}
