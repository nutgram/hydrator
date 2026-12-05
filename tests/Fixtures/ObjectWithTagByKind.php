<?php

namespace SergiX44\Hydrator\Tests\Fixtures;

use SergiX44\Hydrator\Tests\Fixtures\Resolver\TagKindResolver;
use SergiX44\Hydrator\Tests\Fixtures\Store\Tag;
use SergiX44\Hydrator\Tests\Fixtures\Store\TagPrice;

final class ObjectWithTagByKind
{
    public string $kind;

    #[TagKindResolver]
    public Tag|TagPrice $tag;
}
