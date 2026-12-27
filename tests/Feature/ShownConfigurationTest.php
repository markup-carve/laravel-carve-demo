<?php

declare(strict_types=1);

namespace Tests\Feature;

use MarkupCarve\LaravelCarve\Service\CarveManager;
use MarkupCarve\LaravelCarve\Service\ExtensionFactory;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;
use Throwable;

class ShownConfigurationTest extends TestCase
{
    /** @return iterable<string, array{string}> */
    public static function documents(): iterable
    {
        yield 'README' => ['README.md'];
        yield 'service page' => ['resources/views/demo/service.blade.php'];
        yield 'safe mode page' => ['resources/views/demo/safe_mode.blade.php'];
    }

    #[DataProvider('documents')]
    public function test_a_copied_configuration_resolves(string $file): void
    {
        $this->assertSame(1, preg_match('#// config/carve\.php[^\n]*\n(return \[.*?\n\];)#s', (string) file_get_contents(base_path($file)), $match));
        $shown = eval($match[1]);

        config(['carve.converters' => $shown['converters']]);
        $this->app->forgetInstance(CarveManager::class);

        $html = $this->app->make(CarveManager::class)->toHtml("```=html\n<b>x</b>\n```", 'user_content');
        $this->assertStringContainsString('&lt;b&gt;', $html);
        $this->assertFalse($shown['converters']['default']['raw_html'] ?? false);
    }

    public function test_only_the_named_extensions_need_options(): void
    {
        $failing = array_filter(ExtensionFactory::types(), static function (string $type): bool {
            try {
                (new ExtensionFactory())->create($type);

                return false;
            } catch (Throwable) {
                return true;
            }
        });

        $this->assertSame(['default_attributes', 'fenced_render'], array_values($failing));
        $this->get('/diagrams')->assertOk()->assertSee('Two need options');
    }
}
