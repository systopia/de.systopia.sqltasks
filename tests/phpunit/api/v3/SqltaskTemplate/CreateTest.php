<?php

declare(strict_types = 1);

use Civi\Core\HookInterface;
use Civi\Test\HeadlessInterface;
use Civi\Test\TransactionalInterface;

/**
 * SqltaskTemplate.Create API Test Case
 *
 * @group headless
 *
 * @covers ::civicrm_api3_sqltask_template_create
 */
// phpcs:ignore Generic.Files.LineLength.TooLong
class api_v3_SqltaskTemplate_CreateTest extends \PHPUnit\Framework\TestCase implements HeadlessInterface, HookInterface, TransactionalInterface {
  use \Civi\Test\Api3TestTrait;

  /**
   * Set up for headless tests.
   */
  public function setUpHeadless() {
    return \Civi\Test::headless()
      ->installMe(__DIR__)
      ->apply();
  }

  /**
   * The setup() method is executed before the test is executed (optional).
   */
  public function setUp() : void {
    parent::setUp();
  }

  /**
   * The tearDown() method is executed after the test was executed (optional)
   * This can be used for cleanup.
   */
  public function tearDown() : void {
    parent::tearDown();
  }

  /**
   * Test creation of a template
   */
  public function testCreateTemplate() {
    $templatesCountBefore = count(CRM_Sqltasks_BAO_SqltasksTemplate::getAll());

    $templateData = [
      'name'        => 'Test-Template',
      'config'      => '{}',
      'description' => '...',
    ];

    try {
      $templateFromApi = civicrm_api3('SqltaskTemplate', 'create', $templateData);
    }
    catch (CRM_Core_Exception $e) {
      static::assertEquals(FALSE, TRUE, 'SqltaskTemplate.create returns exception:' . $e->getMessage());
    }

    $this->assertTrue(isset($templateFromApi['values']['id']), 'Template ID should be set');
    $templatesCountAfter = count(CRM_Sqltasks_BAO_SqltasksTemplate::getAll());

    $expectedTemplateCount = ($templatesCountBefore + 1);
    static::assertEquals(
      ($templatesCountBefore + 1),
      $templatesCountAfter,
      'There should be exactly ' . $expectedTemplateCount . ' template in the database.'
      . ' But exist - ' . $templatesCountAfter
    );

    $template = CRM_Sqltasks_BAO_SqltasksTemplate::getOne($templateFromApi['values']['id']);
    $this->assertTrue(!empty($template), 'Cannot find Template by id = ' . $templateFromApi['values']['id']);

    foreach (array_keys($templateData) as $property) {
      static::assertEquals(
        $templateData[$property],
        $template->$property,
        sprintf("Template %s should be '%s'", $property, $templateData[$property])
      );
    }
  }

}
