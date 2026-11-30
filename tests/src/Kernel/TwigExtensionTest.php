<?php

namespace Drupal\Tests\repeat_twig\Kernel;

use Drupal\KernelTests\KernelTestBase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;

/**
 * Tests the Repeat Twig filters, functions, and tests.
 *
 * @group repeat_twig
 */
class TwigExtensionTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'repeat_twig'];

  /**
   * Renders an inline Twig template with the given context.
   */
  protected function renderTemplate(string $template, array $context = []): string {
    $twig = $this->container->get('twig');
    return trim((string) $twig->createTemplate($template)->render($context));
  }

  /**
   * Tests date_range_format across the same day, month, year, and years.
   */
  public function testDateRangeFormat(): void {
    $this->assertSame('Jul 8, 2020', $this->renderTemplate("{{ '2020-07-08'|date_range_format('2020-07-08') }}"));
    $this->assertSame('Jul 8 - 9, 2020', $this->renderTemplate("{{ '2020-07-08'|date_range_format('2020-07-09') }}"));
    $this->assertSame('Jul 8 - Aug 2, 2020', $this->renderTemplate("{{ '2020-07-08'|date_range_format('2020-08-02') }}"));
    $this->assertSame('Dec 30, 2020 - Jan 2, 2021', $this->renderTemplate("{{ '2020-12-30'|date_range_format('2021-01-02') }}"));
    $this->assertSame('', $this->renderTemplate("{{ ''|date_range_format }}"));
  }

  /**
   * Tests truncate_safe strips tags and truncates on a word boundary.
   */
  public function testTruncateSafe(): void {
    $this->assertSame('Lorem…', $this->renderTemplate("{{ '<p>Lorem ipsum dolor</p>'|truncate_safe(10) }}"));
    $this->assertSame('', $this->renderTemplate("{{ ''|truncate_safe(10) }}"));
  }

  /**
   * Tests the numeric and float tests.
   */
  public function testNumericAndFloatTests(): void {
    $this->assertSame('y', $this->renderTemplate("{{ 3 is numeric ? 'y' : 'n' }}"));
    $this->assertSame('n', $this->renderTemplate("{{ 'abc' is numeric ? 'y' : 'n' }}"));
    $this->assertSame('y', $this->renderTemplate("{{ 1.5 is float ? 'y' : 'n' }}"));
    $this->assertSame('n', $this->renderTemplate("{{ 3 is float ? 'y' : 'n' }}"));
  }

  /**
   * Tests query_parameter with a value present and absent.
   */
  public function testQueryParameter(): void {
    $request = Request::create('/', 'GET', ['keyword' => 'found']);
    $request->setSession(new Session(new MockArraySessionStorage()));
    $this->container->get('request_stack')->push($request);
    $this->assertSame('found', $this->renderTemplate("{{ query_parameter('keyword', 'fallback') }}"));
    $this->assertSame('fallback', $this->renderTemplate("{{ query_parameter('missing', 'fallback') }}"));
  }

  /**
   * Tests the media filters return empty values for non-media input.
   */
  public function testMediaFiltersWithoutMedia(): void {
    $this->assertSame('', $this->renderTemplate("{{ []|media_image_style('thumbnail') }}"));
    $this->assertSame('', $this->renderTemplate("{{ []|media_image_url }}"));
    $this->assertSame('', $this->renderTemplate("{{ []|media_image_attr('alt') }}"));
  }

}
