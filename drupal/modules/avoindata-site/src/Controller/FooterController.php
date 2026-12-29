<?php

namespace Drupal\avoindata_site\Controller;

use Drupal\avoindata_site\Service\SiteLogo;
use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds controller for footer.
 *
 * Class FooterController
 *   Implements footer controller.
 *
 * @package Drupal\avoindata_site\Controller
 */
class FooterController extends ControllerBase {

  /**
   * The site logo service.
   *
   * @var \Drupal\avoindata_site\Service\SiteLogo
   */
  protected $siteLogo;

  /**
   * Constructs a FooterController.
   */
  public function __construct(SiteLogo $site_logo) {
    $this->siteLogo = $site_logo;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static($container->get('avoindata_site.site_logo'));
  }

  /**
   * Builds footer response in api.
   *
   * @return Symfony\Component\HttpFoundation\Response
   *   Return html response of footer.
   */
  public function footer() {
    $build = [
      '#theme' => 'avoindata_footer',
      '#site_logo' => $this->siteLogo->getPath(),
    ];
    $render = \Drupal::service('renderer')->renderRoot($build);
    $response = new Response($render);
    // Only render this part, not the whole page.
    return $response;
  }

}
