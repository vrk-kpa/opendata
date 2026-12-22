<?php

namespace Drupal\avoindata_site\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Routing\RouteMatchInterface;

/**
 * Help hooks.
 */
class HelpHooks {

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help($route_name, RouteMatchInterface $route_match) {
    switch ($route_name) {
      case 'help.page.avoindata_site':
        return '<p>' . t('Avoindata.fi site functionality: header and footer (also exported to CKAN as /api/header and /api/footer), front page blocks (hero, categories, explore, news feed, service messages), articles page, guide pages, user name validation and CKEditor 5 plugins.') . '</p>';
    }
  }

}
