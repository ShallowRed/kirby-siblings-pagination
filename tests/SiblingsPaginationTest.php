<?php

use Kirby\Cms\App;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class SiblingsPaginationTest extends TestCase
{
  private App $app;

  protected function setUp(): void
  {
    App::$enableWhoops = false;
    // App::destroy() also clears the registered plugins
    require __DIR__ . '/../index.php';
    $this->app = new App([
      'roots' => ['index' => '/dev/null'],
      'site' => [
        'children' => [
          ['slug' => 'printing', 'num' => 1, 'content' => ['title' => 'Print & <b>bind</b>']],
        ],
      ],
    ]);
  }

  protected function tearDown(): void
  {
    App::destroy();
  }

  public static function labelProvider(): array
  {
    return [
      'field' => [
        fn ($page) => $page->title(),
        'Print &amp; &lt;b&gt;bind&lt;/b&gt;',
      ],
      'string' => [
        fn ($page) => Html::span('Next') . Html::span($page->title()),
        '<span>Next</span><span>Print &amp; &lt;b&gt;bind&lt;/b&gt;</span>',
      ],
    ];
  }

  #[DataProvider('labelProvider')]
  public function testItemIsRendered(Closure $label, string $expected): void
  {
    $page = $this->app->page('printing');

    $html = $this->app->snippet('siblings-pagination-item', [
      'label' => $label($page),
      'href' => $page->url(),
      'attrs' => ['class' => 'siblings-pagination__item'],
    ], true);

    $this->assertSame(
      '<p class="siblings-pagination__item"><a href="/printing">' . $expected
        . '<span class="siblings-pagination__item-icon"></span></a></p>',
      str_replace("\n", '', $html)
    );
  }
}
