# YOOtheme Contact Enhanced Source Plugin

YOOtheme Pro source integration for the **Contact Enhanced** component. It exposes contacts to Dynamic Content, provides template matching for Contact Enhanced views, and adds SEF-friendly links and ordering controls.

## Requirements
- Joomla 4.x/5.x
- Contact Enhanced (com_contactenhanced)
- YOOtheme Pro 4.x

## Features
- Source type `ContactEnhanced` with the key fields (IDs, slug, category, author, publish state/dates, hits, location, social fields, params, etc.).
- SEF and raw links for contacts and categories (Itemid-aware where possible).
- Template matching for:
  - Single contact view (`com_contactenhanced.contact`)
  - Category/list view (`com_contactenhanced.category`)
- List template controls: category filter, language filter, order column, order direction.
- Category pages default to their own category when no explicit filter is set (prevents “all contacts” leakage).

## Installation
1) Install/enable Contact Enhanced and YOOtheme Pro.
2) Place this plugin in `plugins/system/yootheme_contactenhanced`.
3) Enable it in Joomla: *System → Plugins → System - YOOtheme Contact Enhanced Source*.
4) Clear Joomla/YOOtheme caches if needed.

## Using in YOOtheme
### Dynamic Content
- In any element, choose **Contact Enhanced** as the source and map fields (name, email, phone, address, social, images, publish dates, etc.).
- Use `contact_sef_link` / `category_sef_link` for SEF URLs, or `contact_link` / `category_link` for raw links.

### Custom Templates
1) In YOOtheme → Templates, create a template for:
   - **Contact Enhanced Single Contact** (`com_contactenhanced.contact`)
   - **Contact Enhanced List** (`com_contactenhanced.category`)
2) List template options:
   - **Limit by Categories**: one or more category IDs.
   - **Limit by Language**: optional language filter.
   - **Order By / Direction**: ordering of contacts (ordering, name, created, modified, hits, publish up/down, ID).
3) When a list template renders on a category page without an explicit category filter, it auto-uses the current category so menu-assigned categories show only their own contacts.

## SEF URLs
- SEF links are generated with Joomla routing; category links try to match menu items to append `Itemid`.
- If no category can be resolved during template preview, the plugin falls back to the site root to keep the customizer working.

## Troubleshooting
- Ensure the plugin is enabled; otherwise YOOtheme will not list the source.
- If a list shows all contacts on category pages, confirm a category filter is set or rely on the auto-category fallback (requires this plugin version).
- Clear caches after updates if fields or routes are missing.

## Structure
- Entry: `plugins/system/yootheme_contactenhanced/yootheme_contactenhanced.php`
- Listeners: `plugins/system/yootheme_contactenhanced/src/Listener`
- Types: `plugins/system/yootheme_contactenhanced/src/Type`
