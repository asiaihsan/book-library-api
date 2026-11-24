<?php

namespace App\Providers;

use App\Models\User;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        /*
        | 1) Who can open /docs/api and /docs/api.json?
        | In the "local" environment Scramble allows everyone.
        | In every other environment (production, testing) Scramble asks this gate.
        | Guests are always denied, because the closure needs a User.
        */
        Gate::define('viewApiDocs', function (User $user) {
            return in_array($user->email, config('library.docs_emails', []), true);
        });

        /*
        | 2) Tell the docs that the API uses Bearer tokens (Sanctum).
        | This adds the "Authorize" field in the docs UI and a lock on each endpoint.
        | Public endpoints are marked with @unauthenticated in their PHPDoc.
        */
        Scramble::configure()
            ->withDocumentTransformers(function (OpenApi $openApi) {
                $openApi->secure(
                    SecurityScheme::http('bearer')
                );
            });
    }
}
