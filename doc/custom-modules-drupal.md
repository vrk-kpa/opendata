# Avoindata custom modules for Drupal

This document describes our custom Drupal code. All custom functionality is in one module, `avoindata_site`, found in [drupal/modules/avoindata-site](../drupal/modules/avoindata-site), and the theme is in [drupal/modules/avoindata-theme](../drupal/modules/avoindata-theme). See the [module README](../drupal/modules/avoindata-site/README.md) for the source layout and CKEditor 5 plugin build.

Many of the components are being currently used only on the front page. The configuration in avoindata drupal theme specifies the blocks that are being used in the front page and defines their placement (weight).

## Avoindata Site module

The module is enabled by `drupal/scripts/init_drupal.sh`. The components below are all part of `avoindata_site`.

### Avoindata articles

Component for displaying a list of published avoindata articles. It also allows users to filter the list with search functionality.

### Avoindata categories

Categories block. Displays list of CKAN categories (groups) in the frontpage.

### Avoindata footer

The footer component displays the site footer. The footer block also provides the footer via API (/api/footer) so that CKAN can also use the same footer as the Drupal side of the site.

### Avoindata guide

The guide component provides the user guide for site users and displays the Avoindata Guide nodes. Templating for this content type can be found under avoindata-theme.

### Avoindata header

The header component provides language switcher, main navigation menu links and option to search CKAN datasets. Similarly to the footer, it is also usable via API (/api/header) and is being used by CKAN side of the site.

### Avoindata hero

The hero block is shown as the "first" thing in the frontpage and it displays some statistics of the data within the site (number of datasets, organizations and applications). It allows users to quickly search CKAN datasets, organizations and applications (redirect to CKAN site with search terms.). It also provides links to recent and popular datasets and to the application listing.

### Avoindata newsfeed

The newsfeed block displays five most recent news and events in user language. This Drupal block is being used on the frontpage of the site.

### Avoindata servicemessage

The servicemessage block is used to show service messages (eg. scheduled downtimes for site updates). Adding service messages can be done via Drupal admin panel (Avoindata Servicemessage content type). When creating a service message, one must remember to add a service message for each site language (fi/en/sv).

### Avoindata theme

The Avoindata theme (`avoindata-theme`) is a separate theme, not part of `avoindata_site`. It is based on the Drupal bootstrap theme. It contains Drupal specific configuration and template overrides. CSS (scss) style related to the Drupal side can be found from [ytp-assets-common](https://github.com/vrk-kpa/opendata/tree/master/modules/ytp-assets-common/src/scss/Drupal). Building styles is done with the gulp file found from the same module.

### User name validation

The user form alters (`src/Hook/UserHooks.php`) change how user names are validated by the Drupal instance.

### CKEditor 5 plugins

The Expander, Note, Hint, Example, Section and External link editor plugins are in `drupal/modules/avoindata-site/ckeditor5`. See the [module README](../drupal/modules/avoindata-site/README.md) for how to build them.
