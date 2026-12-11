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
 * A collection of values that may take multiple service requests to
 * iterate over.
 *
 * @template TItem
 * @implements IteratorAggregate<int, TItem>
 */
abstract class Pager implements IteratorAggregate
{
    /**
     * Enumerate the values a Page at a time. This may
     * make multiple service requests.
     *
     * @return Generator<int, Page<TItem>>
     */
    abstract public function getPages(): Generator;

    /**
     * Enumerate the values one at a time. This may make multiple service requests.
     *
     * @return Generator<int, TItem>
     */
    public function getIterator(): Generator
    {
        foreach ($this->getPages() as $page) {
            yield from $page->getItems();
        }
    }
}
