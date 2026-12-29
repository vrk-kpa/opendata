# Avoindata custom modules for Drupal

This document describes our custom Drupal code. All custom functionality is in one module, `avoindata_site`, found in [drupal/modules/avoindata-site](../drupal/modules/avoindata-site), and the theme is in [drupal/modules/avoindata-theme](../drupal/modules/avoindata-theme). See the [module README](../drupal/modules/avoindata-site/README.md) for the source layout and CKEditor 5 plugin build.

Many of the components are being currently used only on the front page. The configuration in avoindata drupal theme specifies the blocks that are being used in the front page and defines their placement (weight).

## Avoindata Site module

The module is enabled by `drupal/scripts/init_drupal.sh`. The components below are all part of `avoindata_site`.

### Avoindata articles

Module for displaying a list of published avoindata articles. Module also allows users to filter the list with search functionality.

### Avoindata categories

Avoindata categories module. Displays list of CKAN categories (groups) in the frontpage.


### Avoindata footer

Avoindata footer module is used to display the site footer. The footer block also provides the footer via API (/api/footer) so that CKAN can also use the same footer as the Drupal side of the site.

### Avoindata guide

Avoindata guide module provides user guide for site users and displays the Avoindata Guide nodes. Templating for this content type can be found under avoindata-theme.

### Avoindata header

Avoindata header module provides language switcher, main navigation menu links and option to search CKAN datasets. Similary to the footer module, this module is usable also via API (/api/header) and is being used by CKAN side of the site.

### Avoindata hero

Avoindata hero module is show as the "first" thing in the frontpage and it displays some statistics of the data within the site (number of datasets, organizations and applications). Hero module allows users to quickly search CKAN datasets, organizations and applications (redirect to CKAN site with search terms.). It also provides links to recent and popular datasets and to the application listing.

### Avoindata infobox

Avoindat infobox module displays three infoboxes on the frontpage of the site.

### Avoindata newsfeed

Avoindata newsfeed module displays five most recent news and events in user language. This Drupal block is being used on the frontpage of the site.

### Avoindata servicemessage

Avoindata servicemessage module is being used to show service messages (eg. scheduled downtimes for site updates). Adding service messages can be done via Drupal admin panel (Avoindata Servicemessage content type). When creating a service message, one must remember to add a service message for each site language (fi/en/sv).

### Avoindata theme

Avoindata theme module is based on the Drupal 8 boostrap theme. It contains Drupal specific configuration and template overrides. CSS (scss) style related to the Drupal side can be found from [ytp-assets-common](https://github.com/vrk-kpa/opendata/tree/master/modules/ytp-assets-common/src/scss/Drupal). Building styles is done with the gulp file found from the same module.

### Avoindata user

Avoindata user module modifies the way users are being validated by Drupal instance.
