<?php

namespace YOOtheme\Source\ContactEnhanced\Listener;

use Joomla\CMS\Categories\Categories;
use Joomla\CMS\HTML\HTMLHelper;
use function YOOtheme\trans;

class LoadBuilderConfig
{
    public static function handle($config): void
    {
        if (!\Joomla\CMS\Component\ComponentHelper::isEnabled('com_contactenhanced')) {
            return;
        }

        try {
            $categories = HTMLHelper::_('category.options', 'com_contactenhanced');
        } catch (\Exception $e) {
            $categories = [];
        }

        $config->merge([
            'templates' => [
                'com_contactenhanced.contact' => [
                    'label' => trans('Contact Enhanced Single Contact'),
                    'fieldset' => [
                        'default' => [
                            'fields' => [
                                'catid' => [
                                    'label' => trans('Limit by Categories'),
                                    'type' => 'select',
                                    'default' => [],
                                    'options' => [['evaluate' => "yootheme.builder['com_contactenhanced.categories']"]],
                                    'attrs' => [
                                        'multiple' => true,
                                        'class' => 'uk-height-small',
                                    ],
                                ],
                                'lang' => [
                                    'label' => trans('Limit by Language'),
                                    'type' => 'select',
                                    'defaultIndex' => 0,
                                    'options' => [['evaluate' => 'yootheme.builder.languages']],
                                    'show' => 'yootheme.builder.languages.length > 1 || lang',
                                ],
                                'order' => [
                                    'label' => trans('Order By'),
                                    'type' => 'select',
                                    'default' => 'ordering',
                                    'options' => [
                                        ['value' => 'ordering', 'text' => trans('Ordering')],
                                        ['value' => 'name', 'text' => trans('Name')],
                                        ['value' => 'created', 'text' => trans('Created Date')],
                                        ['value' => 'modified', 'text' => trans('Modified Date')],
                                        ['value' => 'hits', 'text' => trans('Hits')],
                                        ['value' => 'publish_up', 'text' => trans('Start Publishing')],
                                        ['value' => 'publish_down', 'text' => trans('Finish Publishing')],
                                        ['value' => 'id', 'text' => trans('ID')],
                                    ],
                                ],
                                'order_direction' => [
                                    'label' => trans('Order Direction'),
                                    'type' => 'select',
                                    'default' => 'ASC',
                                    'options' => [
                                        ['value' => 'ASC', 'text' => trans('Ascending')],
                                        ['value' => 'DESC', 'text' => trans('Descending')],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                'com_contactenhanced.category' => [
                    'label' => trans('Contact Enhanced List'),
                    'fieldset' => [
                        'default' => [
                            'fields' => [
                                'catid' => [
                                    'label' => trans('Limit by Categories'),
                                    'type' => 'select',
                                    'default' => [],
                                    'options' => [['evaluate' => "yootheme.builder['com_contactenhanced.categories']"]],
                                    'attrs' => [
                                        'multiple' => true,
                                        'class' => 'uk-height-small',
                                    ],
                                ],
                                'lang' => [
                                    'label' => trans('Limit by Language'),
                                    'type' => 'select',
                                    'defaultIndex' => 0,
                                    'options' => [['evaluate' => 'yootheme.builder.languages']],
                                    'show' => 'yootheme.builder.languages.length > 1 || lang',
                                ],
                            ],
                        ],
                    ],
                ],
                'com_contactenhanced.categories' => [
                    'label' => trans('Contact Enhanced Thumbnails'),
                    'fieldset' => [
                        'default' => [
                            'fields' => [
                                'lang' => [
                                    'label' => trans('Limit by Language'),
                                    'type' => 'select',
                                    'defaultIndex' => 0,
                                    'options' => [['evaluate' => 'yootheme.builder.languages']],
                                    'show' => 'yootheme.builder.languages.length > 1 || lang',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'com_contactenhanced.categories' => array_map(
                fn($category) => ['value' => (string) $category->value, 'text' => $category->text],
                $categories,
            ),
        ]);
    }
}
