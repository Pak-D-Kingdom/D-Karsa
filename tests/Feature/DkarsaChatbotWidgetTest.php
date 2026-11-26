<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class DkarsaChatbotWidgetTest extends TestCase
{
    public function test_homepage_loads_the_dkarsa_l2_chatbot_widget(): void
    {
        Config::set('services.ai_engine.url', 'https://ai.test');

        $this->get('/')
            ->assertOk()
            ->assertSee('src="https://ai.test/widget/widget.js"', false)
            ->assertSee('data-site-key="site_dkarsa_public"', false)
            ->assertSee('data-layer="l2"', false)
            ->assertSee('id="dkarsa-ai-fallback"', false)
            ->assertSee('widget_load_failed', false)
            ->assertDontSee('Tanya tim D\'Karsa lewat WhatsApp', false);
    }

    public function test_widget_failure_event_is_validated_and_recorded(): void
    {
        $this->postJson(route('dkarsa.ai-widget-event'), ['event' => 'widget_load_failed'])
            ->assertOk()
            ->assertJsonPath('status', 'recorded');

        $this->postJson(route('dkarsa.ai-widget-event'), ['event' => 'other'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['event']);
    }
}
