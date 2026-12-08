<?php

namespace Drupal\avoindata_site\Hook;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;

/**
 * Modifies username validators and template texts.
 */
class UserHooks {

  /**
   * Implements hook_form_FORM_ID_alter() for the user form.
   */
  #[Hook('form_user_form_alter')]
  public function userFormAlter(array &$form, FormStateInterface $form_state, $form_id) {
    $this->alterNameField($form);
  }

  /**
   * Implements hook_form_FORM_ID_alter() for the user registration form.
   */
  #[Hook('form_user_register_form_alter')]
  public function userRegisterFormAlter(array &$form, FormStateInterface $form_state, $form_id) {
    $this->alterNameField($form);
  }

  /**
   * Sets the name description and adds the name validator.
   *
   * @param array $form
   *   Nested array of form elements that comprise the form.
   */
  protected function alterNameField(array &$form) {
    $form['account']['name']['#description'] = t("Must be purely lowercase alphanumeric (ascii) characters and these symbols: -_");

    $validate =& $form['#validate'];

    // Since `validate_name()` clears out any errors for the "name" field, we
    // want to put it right after the validator we want to partially override.
    $acct_validate_index = array_search('user_account_form_validate', $validate);
    array_splice($validate, ($acct_validate_index + 1), 0,
      [[static::class, 'validateName']]
    );
  }

  /**
   * User name validator.
   *
   * @param array $form
   *   Nested array of form elements that comprise the form.
   * @param \Drupal\Core\Form\FormStateInterface $form_state
   *   The current state of the form.
   */
  public static function validateName(array $form, FormStateInterface $form_state) {
    $name = $form_state->getValue('name', NULL);

    if (strlen($name) < 2) {
      $error = t('The username has to consist of at least 2 characters.');
    }

    if (!preg_match('/^[a-z0-9_\-]*$/', $name)) {
      $error = t('The username contains an illegal character.');
    }

    if (isset($error)) {
      $form_state->setErrorByName('name', $error);
    }
  }

}
