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
use IteratorAggregate;

/**
 * A single Page of items from a request that may return
 * zero or more Pages of items.
 *
 * @template TItem
 * @implements IteratorAggregate<int, TItem>
 */
class Page implements IteratorAggregate
{
    /**
     * @var array<TItem>
     */
    private array $items;

    /**
     * @param array<TItem> $items
     */
    public function __construct(array $items)
    {
        $this->items = $items;
    }

    /**
     * Gets the items in this Page.
     *
     * @return array<TItem>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    /**
     * Get items in this Page as an iterator.
     *
     * @return Generator<int, TItem>
     */
    public function getIterator(): Generator
    {
        return yield from $this->getItems();
    }
}
