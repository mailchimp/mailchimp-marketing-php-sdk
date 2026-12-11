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

namespace Mailchimp\Tests\Core\Pagination\StepOffsetPagerTest;

use ArrayIterator;
use PHPUnit\Framework\TestCase;
use Mailchimp\Core\Pagination\OffsetPager;
use Mailchimp\Core\Pagination\Pager;

class Request
{
    public ?Pagination $pagination;

    public function __construct(?Pagination $pagination)
    {
        $this->pagination = $pagination;
    }
}

class Pagination
{
    public int $itemOffset;
    public int $pageSize;

    public function __construct(int $itemOffset, int $pageSize)
    {
        $this->itemOffset = $itemOffset;
        $this->pageSize = $pageSize;
    }
}

class Response
{
    public Data $data;

    public function __construct(Data $data)
    {
        $this->data = $data;
    }
}

class Data
{
    /**
     * @var string[]
     */
    public array $items;

    /**
     * @param string[] $items
     */
    public function __construct(array $items)
    {
        $this->items = $items;
    }
}

class StepOffsetPagerTest extends TestCase
{
    private Pagination $paginationCopy;

    public function testOffsetPagerWithStep(): void
    {
        $pager = $this->createPager();
        $this->assertPager($pager);
    }

    /**
     * @return OffsetPager<Request, Response, string>
     */
    private function createPager(): OffsetPager
    {
        $responses = new ArrayIterator([
            new Response(new Data(['item1', 'item2'])),
            new Response(new Data(['item3'])),
            new Response(new Data([])),
        ]);

        $this->paginationCopy = new Pagination(0, 2);

        return new OffsetPager(
            new Request($this->paginationCopy),
            function (Request $request) use ($responses) {
                $response = $responses->current();
                $responses->next();
                return $response;
            },
            fn (Request $request) => $request->pagination->itemOffset ?? 0,
            function (Request $request, int $offset) {
                if ($request->pagination === null) {
                    $request->pagination = new Pagination(0, 2);
                }
                $request->pagination->itemOffset = $offset;
                $this->paginationCopy = $request->pagination;
            },
            fn (Request $request) => $request->pagination?->pageSize,
            fn (Response $response) => $response->data->items,
            null
        );
    }

    /**
     * @param Pager<string> $pager
     * @return void
     */
    private function assertPager(Pager $pager): void
    {
        $pages = $pager->getPages();

        // first page
        $page = $pages->current();
        $this->assertCount(2, $page->getItems());
        $this->assertEquals(0, $this->paginationCopy->itemOffset);

        // second page
        $pages->next();
        $page = $pages->current();
        $this->assertCount(1, $page->getItems());
        $this->assertEquals(2, $this->paginationCopy->itemOffset);

        // third page
        $pages->next();
        $page = $pages->current();
        $this->assertCount(0, $page->getItems());
        $this->assertEquals(3, $this->paginationCopy->itemOffset);

        // no more pages
        $pages->next();
        $this->assertFalse($pages->valid());
    }
}
