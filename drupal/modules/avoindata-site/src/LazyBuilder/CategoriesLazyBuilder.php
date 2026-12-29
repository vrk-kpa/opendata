<?php

namespace Drupal\avoindata_site\LazyBuilder;

use Drupal\Component\Serialization\Json;
use Drupal\Core\Language\LanguageManagerInterface;
use Drupal\Core\Security\TrustedCallbackInterface;
use GuzzleHttp\ClientInterface;

/**
 * Lazy builders for the categories block.
 */
class CategoriesLazyBuilder implements TrustedCallbackInterface {

  /**
   * Constructs a CategoriesLazyBuilder.
   */
  public function __construct(
    protected ClientInterface $httpClient,
    protected LanguageManagerInterface $languageManager,
  ) {}

  /**
   * Gets categories from CKAN.
   */
  public function categories(): array {
    try {
      $response = $this->httpClient->request('GET', getenv('DRUPAL_CKAN_HOST') . '/data/api/3/action/group_list?all_fields=true&include_extras=true');
      $result = Json::decode($response->getBody());
      $categories = $result['result'];
    }
    catch (\Exception $e) {
      $categories = [];
    }

    $category_markup = '';
    $language = $this->languageManager->getCurrentLanguage()->getId();
    foreach ($categories as $category) {

      $package_count = $category['package_count'];
      $category_name = $category['name'];
      $category_display_url = $category['image_display_url'];
      $category_title = $category['title'];
      if ($category['title_translated'][$language]) {
        $category_title_translated = (substr($category['title_translated'][$language], 0, 55) . (strlen($category['title_translated'][$language]) > 55 ? '…' : ''));
      }
      else {
        $category_title_translated = (substr($category['title'], 0, 55) . (strlen($category['title']) > 55 ? '…' : ''));
      }

      $category_markup .= <<<EOT
        <div class="avoindata-category-box">
          <div class="avoindata-category-image-wrapper">
            <span class="avoindata-category-dataset-count">{$package_count}</span>
            <a href="/data/{$language}/group/{$category_name}">
              <img class="avoindata-category-img" src={$category_display_url} alt="{$category_title}">
            </a>
          </div>
          <div class="avoindata-category-text-wrapper">
            <a href="/data/{$language}/group/{$category_name}">
              {$category_title_translated}
            </a>
          </div>
        </div>
EOT;
    }

    return [
      '#markup' => $category_markup,
      '#cache' => ['max-age' => 0],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public static function trustedCallbacks() {
    return ['categories'];
  }

}
