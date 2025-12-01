<?php

namespace YOOtheme\Source\ContactEnhanced\Listener;

use YOOtheme\Source\ContactEnhanced\Type\ContactEnhancedQueryType;
use YOOtheme\Source\ContactEnhanced\Type\ContactEnhancedType;

class LoadSourceTypes
{
    public static function handle($source): void
    {
        $query = [
            ContactEnhancedQueryType::config(),
        ];

        $types = [
            ['ContactEnhanced', ContactEnhancedType::config()],
        ];

        foreach ($query as $args) {
            $source->queryType($args);
        }

        foreach ($types as $args) {
            $source->objectType(...$args);
        }
    }
}
