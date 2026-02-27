<?php

namespace YOOtheme\Source\ContactEnhanced\Listener;

use Idealextensions\Component\Contactenhanced\Site\Helper\RouteHelper;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;

class LoadTemplateUrl
{
    /**
     * Enriches the template array with a preview URL for the YOOtheme customizer.
     * Registered as a static callable on 'builder.template.load'.
     *
     * @param array $template
     * @return array
     */
    public static function handle(array $template): array
    {
        $url = '';

        try {
            if (!ComponentHelper::isEnabled('com_contactenhanced')) {
                return $template;
            }

            // Boot component to ensure namespaces are registered.
            Factory::getApplication()->bootComponent('com_contactenhanced');

            if (!class_exists(RouteHelper::class)) {
                return $template;
            }

            switch ($template['type'] ?? '') {
                case 'com_contactenhanced.contact':
                    $lang = static::getLanguage($template);
                    $db = Factory::getDbo();
                    $q = $db->getQuery(true)
                        ->select('id, catid, language')
                        ->from('#__ce_contacts')
                        ->where('published = 1')
                        ->setLimit(1);

                    if ($lang) {
                        $q->where('language IN (' . $db->quote($lang) . ', ' . $db->quote('*') . ')');
                    }

                    $contact = $db->setQuery($q)->loadObject();

                    if ($contact) {
                        $url = RouteHelper::getContactRoute($contact->id, $contact->catid, $lang);
                    }
                    break;

                case 'com_contactenhanced.category':
                    $lang = static::getLanguage($template);
                    $catid = static::firstValue($template['query']['catid'] ?? null);

                    if (!$catid) {
                        $db = Factory::getDbo();
                        $q = $db->getQuery(true)
                            ->select('id')
                            ->from('#__categories')
                            ->where('extension = ' . $db->quote('com_contactenhanced'))
                            ->where('published = 1')
                            ->setLimit(1);
                        $catid = $db->setQuery($q)->loadResult();
                    }

                    if ($catid) {
                        $url = RouteHelper::getCategoryRoute($catid, $lang);
                    }

                    if (!$url) {
                        $url = 'index.php';
                    }
                    break;
            }

            if ($url) {
                $template['url'] = Route::_($url);
            }
        } catch (\Exception $e) {
            // Ignore errors — preview URL is best-effort.
        }

        return $template;
    }

    protected static function getLanguage(array $template): string
    {
        return preg_replace_callback(
            '/-\w{2}$/',
            fn($matches) => strtoupper($matches[0]),
            $template['query']['lang'] ?? '',
        );
    }

    /**
     * Normalise values coming from the template query (arrays, ArrayObject, scalars).
     */
    protected static function firstValue($value): ?string
    {
        if ($value instanceof \Traversable) {
            $value = iterator_to_array($value);
        }

        if (is_array($value)) {
            $value = $value ? reset($value) : null;
        }

        if ($value === '' || $value === null) {
            return null;
        }

        return (string) $value;
    }
}
