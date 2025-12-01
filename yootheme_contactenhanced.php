<?php

defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;
use YOOtheme\Application;

class PlgSystemYootheme_ContactEnhanced extends CMSPlugin
{
    public function onAfterInitialise()
    {
        // Check if YOOtheme Pro is loaded
        if (!class_exists(Application::class, false)) {
            return;
        }

        // Register the namespace
        JLoader::registerNamespace('YOOtheme\Source\ContactEnhanced', __DIR__ . '/src');

        // Listen for the source.init event
        \YOOtheme\Event::on('source.init', [\YOOtheme\Source\ContactEnhanced\Listener\LoadSourceTypes::class, 'handle']);

        // Listen for the builder.template event
        \YOOtheme\Event::on('builder.template', [\YOOtheme\Source\ContactEnhanced\Listener\MatchTemplate::class, 'handle']);

        // Listen for the BuilderConfig event
        \YOOtheme\Event::on(\YOOtheme\Builder\BuilderConfig::class, [\YOOtheme\Source\ContactEnhanced\Listener\LoadBuilderConfig::class, 'handle']);

        // Listen for the builder.template.load event
        \YOOtheme\Event::on('builder.template.load', function ($template) {
            return \YOOtheme\Application::getInstance()
                ->get(\YOOtheme\Source\ContactEnhanced\Listener\LoadTemplateUrl::class)
                ->handle($template);
        });
    }
}
