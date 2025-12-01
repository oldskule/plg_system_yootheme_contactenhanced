<?php

namespace YOOtheme\Source\ContactEnhanced\Type;

use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route as CmsRoute;
use Idealextensions\Component\Contactenhanced\Site\Helper\RouteHelper;

class ContactEnhancedQueryType
{
    protected static $view = ['com_contactenhanced.contact', 'com_contactenhanced.category'];

    public static function config()
    {
        return [
            'fields' => [
                'contactenhanced' => [
                    'type' => 'ContactEnhanced',
                    'args' => [
                        'id' => [
                            'type' => 'String',
                        ],
                    ],
                    'metadata' => [
                        'label' => 'Contact Enhanced',
                        'group' => 'Page',
                        'view' => static::$view,
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolve',
                    ],
                ],
                'contactenhanceds' => [
                    'type' => [
                        'listOf' => 'ContactEnhanced',
                    ],
                    'args' => [
                        'offset' => [
                            'type' => 'Int',
                        ],
                        'limit' => [
                            'type' => 'Int',
                        ],
                        'order' => [
                            'type' => 'String',
                        ],
                        'order_direction' => [
                            'type' => 'String',
                        ],
                        'catid' => [
                            'type' => [
                                'listOf' => 'String',
                            ],
                        ],
                        'lang' => [
                            'type' => [
                                'listOf' => 'String',
                            ],
                        ],
                    ],
                    'metadata' => [
                        'label' => 'Contact Enhanceds',
                        'group' => 'Contact Enhanced',
                    ],
                    'extensions' => [
                        'call' => __CLASS__ . '::resolveList',
                    ],
                ],
            ],
        ];
    }

    public static function resolve($root, array $args)
    {
        if (isset($args['id'])) {
            $db = Factory::getContainer()->get('DatabaseDriver');
            $query = $db->getQuery(true)
                ->select('*')
                ->from('#__ce_contacts')
                ->where('id = :id')
                ->bind(':id', $args['id']);

            $db->setQuery($query);
            return static::mapContact($db->loadObject());
        }

        if (in_array($root['template'] ?? '', static::$view)) {
            return static::mapContact($root['item']);
        }

        return null;
    }

    public static function resolveList($root, array $args)
    {
        // If we are rendering inside a category context and no catid filter was provided,
        // default to the current category so menu-assigned category pages only show their items.
        if (empty($args['catid'])) {
            if (isset($root['params']['category']->id)) {
                $args['catid'] = [(int) $root['params']['category']->id];
            } else {
                $args['catid'] = [(int) Factory::getApplication()->input->getInt('id')];
            }
        }

        $db = Factory::getContainer()->get('DatabaseDriver');
        $query = $db->getQuery(true)
            ->select('*')
            ->from('#__ce_contacts')
            ->where('published = 1');

        if (!empty($args['catid'])) {
            $catids = array_filter(array_map('intval', (array) $args['catid']));
            if ($catids) {
                $query->where('catid IN (' . implode(',', $catids) . ')');
            }
        }

        if (!empty($args['lang'])) {
            $lang = (array) $args['lang'];
            $lang = array_filter(array_map('strval', $lang));
            if ($lang) {
                $quoted = array_map([$db, 'quote'], $lang);
                $quoted[] = $db->quote('*');
                $query->where('language IN (' . implode(',', array_unique($quoted)) . ')');
            }
        }

        // Ordering
        $allowedOrder = [
            'ordering',
            'name',
            'created',
            'modified',
            'hits',
            'publish_up',
            'publish_down',
            'id',
        ];
        $order = in_array($args['order'] ?? '', $allowedOrder, true)
            ? $args['order']
            : 'ordering';
        $direction = strtoupper($args['order_direction'] ?? 'ASC');
        $direction = in_array($direction, ['ASC', 'DESC'], true) ? $direction : 'ASC';
        $query->order($db->quoteName($order) . ' ' . $direction);

        if (isset($args['limit'])) {
            $db->setQuery($query, $args['offset'] ?? 0, $args['limit']);
        } else {
            $db->setQuery($query);
        }

        return array_map([__CLASS__, 'mapContact'], (array) $db->loadObjectList());
    }

    protected static function mapContact($contact)
    {
        if (!$contact) {
            return $contact;
        }

        $contact->slug = $contact->alias ? "{$contact->id}:{$contact->alias}" : (string) $contact->id;
        $lang = $contact->language ?? '*';
        $catid = (int) ($contact->catid ?? 0);

        // Routes are helpful for dynamic linking in templates.
        $contactRoute = RouteHelper::getContactRoute($contact->slug, $catid, $lang);
        $categoryRoute = RouteHelper::getCategoryRoute($catid, $lang);

        // Try to find matching menu item for SEF URLs.
        $menuId = static::resolveMenuId($catid, $lang);
        if ($menuId) {
            $categoryRoute .= '&Itemid=' . $menuId;
        }

        $contact->contact_link = $contactRoute;
        $contact->category_link = $categoryRoute;
        $contact->contact_sef_link = CmsRoute::_($contactRoute);
        $contact->category_sef_link = CmsRoute::_($categoryRoute);

        return $contact;
    }

    protected static function resolveMenuId(int $catid, string $lang): ?int
    {
        if (!$catid) {
            return null;
        }

        try {
            $db = Factory::getContainer()->get('DatabaseDriver');
            $query = $db->getQuery(true)
                ->select($db->quoteName('id'))
                ->from($db->quoteName('#__menu'))
                ->where($db->quoteName('link') . ' = ' . $db->quote('index.php?option=com_contactenhanced&view=category&id=' . $catid))
                ->where($db->quoteName('published') . ' = 1')
                ->order($db->quoteName('language') . ' = ' . $db->quote($lang) . ' DESC')
                ->order($db->quoteName('id') . ' ASC');

            return (int) $db->setQuery($query, 0, 1)->loadResult() ?: null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
