<?php

namespace YOOtheme\Source\ContactEnhanced\Type;

use function YOOtheme\trans;

class ContactEnhancedType
{
    public static function config()
    {
        return [
            'fields' => [
                'name' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Name'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'alias' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Alias'),
                    ],
                ],
                'slug' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Slug'),
                    ],
                ],
                'id' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('ID'),
                    ],
                ],
                'catid' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Category ID'),
                    ],
                ],
                'category_title' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Category Title'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'email_to' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Email'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'address' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Address'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'suburb' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('City or Suburb'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'state' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('State or County'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'postcode' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Postal/ZIP Code'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'country' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Country'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'telephone' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Telephone'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'mobile' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Mobile'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'fax' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Fax'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'webpage' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Website'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'lat' => [
                    'type' => 'Float',
                    'metadata' => [
                        'label' => trans('Latitude'),
                    ],
                ],
                'lng' => [
                    'type' => 'Float',
                    'metadata' => [
                        'label' => trans('Longitude'),
                    ],
                ],
                'created' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Created Date'),
                        'filters' => ['date'],
                    ],
                ],
                'created_by' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Created By'),
                    ],
                ],
                'created_by_alias' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Created By Alias'),
                    ],
                ],
                'modified' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Modified Date'),
                        'filters' => ['date'],
                    ],
                ],
                'modified_by' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Modified By'),
                    ],
                ],
                'image' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Image'),
                    ],
                ],
                'category_image' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Category Image'),
                    ],
                ],
                'sidebar' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Sidebar'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'marker_popup' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Marker Popup'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'con_position' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Position'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'department' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Department'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'misc' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Description'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'social_media' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Social Media'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'birthdate' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Birthdate'),
                        'filters' => ['date'],
                    ],
                ],
                'language' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Language'),
                    ],
                ],
                'featured' => [
                    'type' => 'Boolean',
                    'metadata' => [
                        'label' => trans('Featured'),
                    ],
                ],
                'published' => [
                    'type' => 'Boolean',
                    'metadata' => [
                        'label' => trans('Published'),
                    ],
                ],
                'publish_up' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Publish Up'),
                        'filters' => ['date'],
                    ],
                ],
                'publish_down' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Publish Down'),
                        'filters' => ['date'],
                    ],
                ],
                'hits' => [
                    'type' => 'Int',
                    'metadata' => [
                        'label' => trans('Hits'),
                    ],
                ],
                'ordering' => [
                    'type' => 'Int',
                    'metadata' => [
                        'label' => trans('Ordering'),
                    ],
                ],
                'default_con' => [
                    'type' => 'Boolean',
                    'metadata' => [
                        'label' => trans('Default Contact'),
                    ],
                ],
                'user_id' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('User ID'),
                    ],
                ],
                'access' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Access'),
                    ],
                ],
                'sortname1' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Sort Name 1'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'sortname2' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Sort Name 2'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'sortname3' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Sort Name 3'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'zoom' => [
                    'type' => 'Int',
                    'metadata' => [
                        'label' => trans('Map Zoom'),
                    ],
                ],
                'version' => [
                    'type' => 'Int',
                    'metadata' => [
                        'label' => trans('Version'),
                    ],
                ],
                'params' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Params'),
                        'filters' => ['limit', 'preserve'],
                    ],
                ],
                'contact_link' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Contact Link'),
                    ],
                ],
                'category_link' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Category Link'),
                    ],
                ],
                'contact_sef_link' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Contact SEF Link'),
                    ],
                ],
                'category_sef_link' => [
                    'type' => 'String',
                    'metadata' => [
                        'label' => trans('Category SEF Link'),
                    ],
                ],
            ],
            'metadata' => [
                'type' => true,
                'label' => trans('Contact Enhanced'),
            ],
        ];
    }
}
