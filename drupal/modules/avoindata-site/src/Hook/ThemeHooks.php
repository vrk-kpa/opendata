<?php

namespace Drupal\avoindata_site\Hook;

use Drupal\Core\Hook\Attribute\Hook;

/**
 * Theme hooks.
 */
class ThemeHooks {

  /**
   * Implements hook_theme().
   */
  #[Hook('theme')]
  public function theme($existing, $type, $theme, $path) {
    return [
      'avoindata_header_search_collapsible' => [
        'template' => 'avoindata_header_search_collapsible',
        'variables' => [
          'language' => NULL,
        ],
      ],
      'avoindata_header' => [
        'template' => 'avoindata_header',
        'variables' => [
          'language' => NULL,
        ],
      ],
      'avoindata_search' => [
        'render element' => 'form',
        'template' => 'avoindata_search',
      ],
      'avoindata_login' => [
        'template' => 'avoindata_login',
        'variables' => [
          'avoindata_drupal_username' => NULL,
          'language' => NULL,
        ],
      ],
      'avoindata_hero' => [
        'render element' => 'form',
        'template' => 'avoindata_hero_form',
      ],
      'avoindata_categories' => [
        'variables' => ['categories' => NULL, 'language' => NULL],
        'template' => 'avoindata_categories_block',
      ],
      'avoindata_explore' => [
        'variables' => ['language' => NULL],
        'template' => 'avoindata_explore_block',
      ],
      'avoindata_support' => [
        'variables' => ['language' => NULL],
        'template' => 'avoindata_support_block',
      ],
      'avoindata_external' => [
        'variables' => ['language' => NULL],
        'template' => 'avoindata_external_block',
      ],
      'avoindata_newsfeed' => [
        'variables' => [
          'newsfeed' => NULL,
          'eventfeed' => NULL,
          'language' => NULL,
          'articles' => NULL,
        ],
        'template' => 'avoindata_newsfeed_block',
      ],
      'avoindata_servicemessage' => [
        'template' => 'avoindata_servicemessage_block',
        'variables' => [
          'messages' => [],
        ],
      ],
      'avoindata_footer' => [
        'template' => 'avoindata_footer_block',
        'variables' => ['site_logo' => NULL],
      ],
      'avoindata_articles' => [
        'variables' => [
          'searchterm' => NULL,
          'articles' => NULL,
          'tags' => NULL,
          'activetags' => NULL,
          'language' => NULL,
        ],
        'template' => 'avoindata_articles_block',
      ],
    ];
  }

}
