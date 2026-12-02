<?php

namespace Drupal\avoindata_site\Plugin\Block;

use Drupal\avoindata_site\Service\SiteLogo;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a 'Avoindata Footer' Block.
 *
 * @Block(
 *   id = "avoindata_footer",
 *   admin_label = @Translation("Avoindata Footer"),
 *   category = @Translation("Avoindata Footer"),
 * )
 */
class FooterBlock extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * The site logo service.
   *
   * @var \Drupal\avoindata_site\Service\SiteLogo
   */
  protected $siteLogo;

  /**
   * {@inheritdoc}
   */
  public function __construct(array $configuration, $plugin_id, $plugin_definition, SiteLogo $site_logo) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->siteLogo = $site_logo;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('avoindata_site.site_logo'),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    return [
      '#theme' => 'avoindata_footer',
      '#site_logo' => $this->siteLogo->getPath(),
    ];
  }

}
