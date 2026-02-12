<?php

namespace App\Providers;

use App\Models\Source;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    protected $source_fields = [
        'coreg_id',
        'ad_source',
        'source',
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $source_fields = $this->source_fields;
        // add request macro for ad source
        Request::macro('getAdSource', function () use ($source_fields) {
            /** @var Request $request */
            $request = $this;
            $source = null;
            foreach ($source_fields as $field) {
                if ($request->has($field)) {
                    $source = $request->input($field);
                    break;
                }
            }

            return $source;
        });

        Request::macro('isSourceField', function ($field) use ($source_fields) {
            return in_array($field, $source_fields);
        });

        Request::macro('isApi', function () {
            /** @var Request $request */
            $request = $this;

            return $request->is('api/*');
        });

        $this->bootAuth();
    }

    public function bootAuth()
    {
        Auth::viaRequest('source-match', function (Request $request) {
            $ad_source = $request->getAdSource();
            Log::info('ad source: ' . $ad_source);

            if (! is_null($ad_source)) {
                $source = Source::firstOrDefault($ad_source);
            } else {
                $source = Source::find(1);
            }

            return $source;
        });
    }
}
