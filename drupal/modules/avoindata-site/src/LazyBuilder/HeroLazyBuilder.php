<?php

namespace Drupal\avoindata_site\LazyBuilder;

use Drupal\Component\Serialization\Json;
use Drupal\Core\Language\LanguageManagerInterface;
use Drupal\Core\Security\TrustedCallbackInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use GuzzleHttp\ClientInterface;

/**
 * Lazy builders for the hero block.
 */
class HeroLazyBuilder implements TrustedCallbackInterface {

  use StringTranslationTrait;

  /**
   * Constructs a HeroLazyBuilder.
   */
  public function __construct(
    protected ClientInterface $httpClient,
    protected LanguageManagerInterface $languageManager,
  ) {}

  /**
   * Queries statistics from ckan.
   *
   * @return array
   *   Returns markup.
   */
  public function statistics(): array {
    try {
      $response = $this->httpClient->request('GET', getenv('DRUPAL_CKAN_HOST') . '/data/api/3/action/statistics');
      $result = Json::decode($response->getBody());
      $ckan_statistics = $result['result'];
    }
    catch (\Exception $e) {
      $ckan_statistics = [
        'datasets' => '0',
        'apisets' => '0',
        'organizations' => '0',
        'showcases' => '0',
      ];
    }

    $statistics = [
      [
        'count' => $ckan_statistics['datasets'],
        'url' => 'dataset',
        'text' => $this->t('Datasets', [], ['context' => 'x datasets']),
      ],
      [
        'count' => $ckan_statistics['apisets'],
        'url' => 'apiset',
        'text' => $this->t('Apisets', [], ['context' => 'x apisets']),
      ],
      [
        'count' => $ckan_statistics['organizations'],
        'url' => 'organization',
        'text' => $this->t('Organizations', [], ['context' => 'x organizations']),
      ],
      [
        'count' => $ckan_statistics['showcases'],
        'url' => 'showcase',
        'text' => $this->t('Applications', [], ['context' => 'x applications']),
      ],
    ];

    $language = $this->languageManager->getCurrentLanguage()->getId();
    $statistics_markup = '';

    foreach ($statistics as $statistic) {
      $statistics_markup .= <<<EOT
        <div class="text-center hero-stats">
                    <a href="/data/{$language}/{$statistic['url']}">
                      <div class="hero-count">{$statistic['count']}</div>
                      <div class="hero-text">{$statistic['text']}</div>
                    </a>
                </div>
EOT;
    }
    return [
      '#markup' => $statistics_markup,
      '#cache' => ['max-age' => 0],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public static function trustedCallbacks() {
    return ['statistics'];
  }

}
