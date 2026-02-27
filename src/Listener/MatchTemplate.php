<?php

namespace YOOtheme\Source\ContactEnhanced\Listener;

use Joomla\CMS\Factory;
use YOOtheme\Theme\Joomla\LoadTemplateEvent;

class MatchTemplate
{
    /**
     * YOOtheme 5.x passes a LoadTemplateEvent object as the sole argument.
     *
     * @param LoadTemplateEvent|mixed $event
     * @return ?array
     */
    public static function handle($event): ?array
    {
        // YOOtheme 5.x API: event is a LoadTemplateEvent object.
        // Ignore sub-template calls (when getTpl() is non-null).
        if (!($event instanceof LoadTemplateEvent) || $event->getTpl()) {
            return null;
        }

        $view = $event->getView();
        $context = $event->getContext();

        // Fallback: derive context from the view name if not provided.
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

        // Check for Contact Enhanced Thumbnails: List All Contacts in all child categories
        if ($context === 'com_contactenhanced.categories' && in_array($view->getLayout(), ['thumbnails', 'contacts'], true)) {
            // The Categories view stores contacts as a view property $this->contacts[catid] = [...].
            // Use direct property access to avoid Joomla's get() routing to a model method.
            $contactsGrouped = $view->contacts ?? [];
            $items = [];
            foreach ($contactsGrouped as $catContacts) {
                foreach ($catContacts as $contact) {
                    $items[] = $contact;
                }
            }

            return [
                'type' => $context,
                'query' => [
                    'lang' => Factory::getDocument()->language ?? 'en-gb',
                ],
                'params' => ['items' => $items],
            ];
        }

        return null;
    }
}
