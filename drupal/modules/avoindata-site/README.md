# Avoindata Site module

Single custom Drupal module (`avoindata_site`) for avoindata.fi. It replaces the former
`avoindata_header`, `avoindata_hero`, `avoindata_categories`, `avoindata_explore`,
`avoindata_newsfeed`, `avoindata_servicemessage`, `avoindata_footer`, `avoindata_articles`,
`avoindata_guide`, `avoindata_user` and `avoindata_ckeditor5_plugins` modules. The
`avoindata_events` module was removed. The theme stays separate in `../avoindata-theme`.

## Layout

| Path | Contents |
| --- | --- |
| `src/Hook/` | OOP hook implementations (`#[Hook]`): help, theme, user form alters |
| `src/Plugin/Block/` | Blocks: header, login, search, collapsible search, hero, categories, explore, support, external, news feed, service message, footer |
| `src/Controller/` | `/api/header`, `/api/footer` (also used by CKAN), `/articles`, `/profile`, `/statistics` |
| `src/Form/` | Hero and header search forms |
| `src/LazyBuilder/` | Lazy builders that call CKAN (hero statistics, categories) and the username in the header |
| `src/Service/` | `avoindata_site.site_logo`, shared by the footer and the theme |
| `templates/` | Templates for the module's theme hooks |
| `js/` | Header, hero and articles scripts. `avoindata_header.js` is also copied to CKAN by `opendata-assets` gulp |
| `config/optional/` | Config imported by `scripts/init_drupal.sh` (main and footer menus and blocks, article pathauto patterns, guide content type, views, search index) |
| `ckeditor5/` | Source and build tooling for the CKEditor 5 plugins |

Block plugin IDs (`avoindata_hero`, `avoindata_login`, ...) and menu link IDs
(`avoindata_header.*`, `avoindata_guide.*`) are unchanged so that existing block placement,
theme template suggestions and menu links keep working. Routes are named `avoindata_site.*`.

## CKEditor 5 plugins

Plugins are in `ckeditor5/src/<plugin>` and built into `js/ckeditor5/<plugin>.js`.
The plugin stylesheet and toolbar icons in `ckeditor5/css` and `ckeditor5/icons` are generated
by `opendata-assets` (`gulp`) and are not committed.

```
cd ckeditor5
npm install
npm run build   # or npm run watch
```

Based on the [CKEditor 5 plugin starter template](https://git.drupalcode.org/project/ckeditor5_dev/-/tree/1.0.3/ckeditor5_plugin_starter_template).

## Upgrading existing sites

The former modules and their migration are no longer shipped. A site that still has any of
them enabled must have them uninstalled before it is upgraded to an image containing this
module, because their code is gone and they define the same plugins and routes. The last
version that did this is the one whose `init_drupal.sh` contains the `LEGACY_MODULES`
block, so upgrade through that version first.

The `avoindata_servicemessage` content type used to have an enforced dependency on its module.
The theme config now enforces `avoindata_site` instead. Existing sites got it detached by the
migration.

The install hook does not duplicate path aliases or the guide front page.
