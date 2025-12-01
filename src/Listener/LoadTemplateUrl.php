<?php

namespace YOOtheme\Source\ContactEnhanced\Listener;

use Idealextensions\Component\Contactenhanced\Site\Helper\RouteHelper;
use Joomla\CMS\Categories\Categories;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\SiteRouter;
use YOOtheme\Config;

class LoadTemplateUrl
{
    public Config $config;
    public SiteRouter $router;

    public function __construct(Config $config, SiteRouter $router)
    {
        $this->config = $config;
        $this->router = $router;
    }

    public function handle(array $template): array
    {
        $url = '';

        try {
            if (!\Joomla\CMS\Component\ComponentHelper::isEnabled('com_contactenhanced')) {
                return $template;
            }

            // Boot component to ensure namespaces are registered
            \Joomla\CMS\Factory::getApplication()->bootComponent('com_contactenhanced');

            if (!class_exists(RouteHelper::class)) {
                return $template;
            }

            switch ($template['type'] ?? '') {
                case 'com_contactenhanced.contact':
                    $lang = $this->getLanguage($template);
                    // We need to find a contact to link to
                    // This is a simplified version, ideally we query for a contact
                    // For now, let's try to find one in the database
                    $db = \Joomla\CMS\Factory::getDbo();
                    $query = $db->getQuery(true)
                        ->select('id, catid, language')
                        ->from('#__ce_contacts')
                        ->where('published = 1')
                        ->setLimit(1);

                    if ($lang) {
                        $query->where('language IN (' . $db->quote($lang) . ', "*")');
                    }

                    $contact = $db->setQuery($query)->loadObject();

                    if ($contact) {
                        $url = RouteHelper::getContactRoute($contact->id, $contact->catid, $lang);
                    }
                    break;

                case 'com_contactenhanced.category':
                    $lang = $this->getLanguage($template);
                    $catid = $this->firstValue($template['query']['catid'] ?? null);

                    if (!$catid) {
                        // Find a default category
                        $db = \Joomla\CMS\Factory::getDbo();
                        $query = $db->getQuery(true)
                            ->select('id')
                            ->from('#__categories')
                            ->where('extension = "com_contactenhanced"')
                            ->where('published = 1')
                            ->setLimit(1);
                        $catid = $db->setQuery($query)->loadResult();
                    }

                    if ($catid) {
                        $url = RouteHelper::getCategoryRoute($catid, $lang);
                    }

                    // If still no URL, fall back to the site root so the template can open in the customizer.
                    if (!$url) {
                        $url = 'index.php';
                    }
                    break;
            }

            if ($url) {
                $template['url'] = (string) $this->router->build($url);
            }
        } catch (\Exception $e) {
            // Ignore errors
        }

        return $template;
    }

    protected function getLanguage(array $template): string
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
    protected function firstValue($value): ?string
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
