<?php

namespace YOOtheme\Source\ContactEnhanced\Listener;

use Joomla\CMS\Factory;

class MatchTemplate
{
    public static function handle($view, $tpl): ?array
    {
        if ($tpl) {
            return null;
        }

        $layout = $view->getLayout();
        $context = $view->get('context');

        // Some views don't expose the context, so derive it from the view name as a fallback.
        if (!$context && method_exists($view, 'getName')) {
            $name = $view->getName();

            if ($name) {
                $context = "com_contactenhanced.{$name}";
            }
        }

        // Check for Contact Enhanced Single Contact view
        if ($context === 'com_contactenhanced.contact') {
            $item = $view->get('item');

            return [
                'type' => $context,
                'query' => [
                    // We can add category matching here if needed later
                    'lang' => Factory::getDocument()->language ?? 'en-gb',
                ],
                'params' => ['item' => $item],
            ];
        }

        // Check for Contact Enhanced Category view
        if ($context === 'com_contactenhanced.category') {
            $category = $view->get('category');

            return [
                'type' => $context,
                'query' => [
                    'catid' => $category->id,
                    'lang' => Factory::getDocument()->language ?? 'en-gb',
                ],
                'params' => ['category' => $category],
            ];
        }

        return null;
    }
}
