<?php

namespace SergiX44\Hydrator\Tests\Fixtures;

use SergiX44\Hydrator\Annotation\ArrayType;
use SergiX44\Hydrator\Tests\Fixtures\Resolver\ValueShapeResolver;

final class FormattedText
{
    public string $type;

    #[ArrayType(FormattedText::class, skipScalars: true)]
    #[ValueShapeResolver]
    public string|array|FormattedText $text;
}
