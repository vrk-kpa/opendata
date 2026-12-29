<?php

namespace Drupal\avoindata_site\Service;

use Drupal\Core\Language\LanguageManagerInterface;
use Drupal\Core\Theme\ThemeManagerInterface;

/**
 * Resolves the site logo path for the current language and environment.
 */
class SiteLogo {

  /**
   * Constructs a SiteLogo service.
   */
  public function __construct(
    protected LanguageManagerInterface $languageManager,
    protected ThemeManagerInterface $themeManager,
  ) {}

  /**
   * Picks the correct logo.
   *
   * @return string
   *   Return logo path.
   */
  public function getPath(): string {
    $language = $this->languageManager->getCurrentLanguage()->getId();
    $environment = theme_get_setting('environment');

    if ($environment == 'prod') {
      $logo = '/images/logo/logo_prod';
    }
    else {
      $logo = '/images/logo/logo_dev';
    }

    if ($language == 'fi' || $language == 'sv' || $language == 'en') {
      $logo = $logo . '_' . $language;
    }

    $theme_path = $this->themeManager->getActiveTheme()->getPath();
    return base_path() . $theme_path . $logo . '.svg';
  }

}
