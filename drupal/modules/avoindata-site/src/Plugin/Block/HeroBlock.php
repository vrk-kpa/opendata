<?php

namespace Drupal\avoindata_site\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/**
 * Provides a 'Avoindata Hero' Block.
 *
 * @Block(
 *   id = "avoindata_hero",
 *   admin_label = @Translation("Avoindata Hero"),
 *   category = @Translation("Avoindata Hero"),
 * )
 */
class HeroBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build() {
    $form = \Drupal::formBuilder()->getForm('Drupal\avoindata_site\Form\HeroForm');

    $form['statistics'] = [
      '#lazy_builder' => ['avoindata_site.hero_lazy_builder:statistics', []],
      '#create_placeholder' => TRUE,
    ];

    return $form;
  }

}
