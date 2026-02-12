<?php

namespace Tests;

use App\Models\Lead;
use App\Models\Source;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\WithFaker;

abstract class TestCase extends BaseTestCase
{
    use WithFaker;

    protected function getAnEnabledSource(): Source
    {
        return Source::where('enabled', true)
                     ->where('default_internal', false)
                     ->inRandomOrder()
                     ->first();
    }

    protected function getDefaultSource(): Source
    {
        return Source::where('default_internal', true)->first();
    }

    protected function getDisabledSource(): Source
    {
        return Source::where('enabled', false)->first();
    }

    protected function getLead(Source $source)
    {
        $ad_source = $this->faker->lexify('????_' . $source->prefix . '_????_?????');
        $lead = Lead::factory()->make()->toArray();
        $lead['ad_source'] = $ad_source;

        return $lead;
    }

}
