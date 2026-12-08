<?php

declare(strict_types=1);

namespace CodebarAg\MicrosoftEntraSSO\Tests\Unit;

use CodebarAg\MicrosoftEntraSSO\EntraSsoServiceProvider;
use CodebarAg\MicrosoftEntraSSO\Tests\TestCase;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use PHPUnit\Framework\Attributes\Test;

final class EntraSsoServiceProviderTest extends TestCase
{
    #[Test]
    public function it_registers_both_routes_under_the_configured_prefix(): void
    {
        $router = $this->container()->make(Router::class);

        self::assertSame('/sso/microsoft/web/redirect', route('microsoft-entra-sso.redirect', ['guard' => 'web'], false));
        self::assertSame('/sso/microsoft/web/callback', route('microsoft-entra-sso.callback', ['guard' => 'web'], false));
        $callback = $router->getRoutes()->getByName('microsoft-entra-sso.callback');
        self::assertNotNull($callback);
        self::assertContains('web', $callback->gatherMiddleware());
    }

    #[Test]
    public function it_loads_translations_and_migrations(): void
    {
        $this->container()->setLocale('de');

        self::assertStringContainsString('Microsoft', __('microsoft-entra-sso.error.token_failed'));
        self::assertNotSame('microsoft-entra-sso.error.token_failed', __('microsoft-entra-sso.error.token_failed'));
        self::assertTrue(collect($this->container()->make('migrator')->paths())->contains(fn ($path): bool => str_contains($path, 'laravel-microsoft-entra-sso')));
    }

    #[Test]
    public function it_publishes_config_and_translations(): void
    {
        self::assertCount(1, ServiceProvider::pathsToPublish(EntraSsoServiceProvider::class, 'microsoft-entra-sso-config'));
        self::assertCount(2, ServiceProvider::pathsToPublish(EntraSsoServiceProvider::class, 'microsoft-entra-sso-translations'));
        self::assertCount(1, ServiceProvider::pathsToPublish(EntraSsoServiceProvider::class, 'microsoft-entra-sso-views'));
    }

    #[Test]
    public function the_sign_in_button_links_to_the_redirect_route_with_the_official_microsoft_logo(): void
    {
        config(['microsoft-entra-sso.client_id' => 'client', 'microsoft-entra-sso.client_secret' => 'secret', 'microsoft-entra-sso.tenant_id' => 'tenant']);
        $this->container()->setLocale('de');

        $html = Blade::render('<x-microsoft-entra-sso::sso-button guard="web" class="btn" />');
        $logo = (string) file_get_contents(dirname(__DIR__, 2).'/resources/images/microsoft-logo.svg');

        self::assertStringContainsString('href="'.route('microsoft-entra-sso.redirect', ['guard' => 'web']).'"', $html);
        self::assertStringContainsString('class="btn"', $html);
        self::assertStringContainsString(trim($logo), $html);
        self::assertStringContainsString('Mit Microsoft anmelden', $html);
    }

    #[Test]
    public function the_sign_in_button_renders_nothing_without_credentials(): void
    {
        config(['microsoft-entra-sso.client_id' => null]);

        self::assertSame('', trim(Blade::render('<x-microsoft-entra-sso::sso-button />')));
    }

    #[Test]
    public function every_translation_key_exists_in_both_languages(): void
    {
        $en = json_decode((string) file_get_contents(__DIR__.'/../../lang/en.json'), true);
        $de = json_decode((string) file_get_contents(__DIR__.'/../../lang/de.json'), true);

        self::assertIsArray($en);
        self::assertIsArray($de);
        self::assertSame(array_keys($en), array_keys($de));
    }
}
