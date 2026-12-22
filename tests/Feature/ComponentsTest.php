<?php

namespace Firefly\Test\Feature;

use Firefly\Test\TestCase;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Component;

class ComponentsTest extends TestCase
{
    public function test_it_does_not_claim_global_component_names()
    {
        $aliases = array_keys(Blade::getClassComponentAliases());

        foreach (['button', 'card', 'header', 'icon', 'input', 'label', 'search', 'tag', 'textarea'] as $name) {
            $this->assertNotContains($name, $aliases, "Firefly must not register a global <x-{$name}> component.");
        }
    }

    public function test_its_views_render_when_the_application_defines_components_with_the_same_names()
    {
        $this->artisan('view:clear');

        Blade::component(HostIcon::class, 'icon');
        Blade::component(HostButton::class, 'button');

        $this->getDiscussion()->forceFill(['pinned_at' => now()])->save();

        $this->actingAs($this->getUser())
            ->get('forum/')
            ->assertOk()
            ->assertSee('data-tippy-content="Pinned"', false)
            ->assertDontSee('HOST ICON')
            ->assertDontSee('HOST BUTTON');

        $this->assertStringContainsString('HOST BUTTON', Blade::render('<x-button>Save</x-button>'));
    }
}

class HostIcon extends Component
{
    public function __construct(public string $name) {}

    public function render(): string
    {
        return '<i>HOST ICON</i>';
    }
}

class HostButton extends Component
{
    public function render(): string
    {
        return '<b>HOST BUTTON</b>';
    }
}
