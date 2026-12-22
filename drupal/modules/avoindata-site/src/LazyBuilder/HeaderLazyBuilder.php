<?php

namespace Drupal\avoindata_site\LazyBuilder;

use Drupal\Core\Security\TrustedCallbackInterface;
use Drupal\Core\Session\AccountProxyInterface;

/**
 * Lazy builders for the header.
 */
class HeaderLazyBuilder implements TrustedCallbackInterface {

  /**
   * Constructs a HeaderLazyBuilder.
   */
  public function __construct(protected AccountProxyInterface $currentUser) {}

  /**
   * Gets username from Drupal lazily around the cache.
   */
  public function username(): array {
    return [
      '#markup' => $this->currentUser->getAccountName(),
      '#cache' => ['max-age' => 0],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public static function trustedCallbacks() {
    return ['username'];
  }

}
