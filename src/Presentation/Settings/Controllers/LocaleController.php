<?php

declare(strict_types=1);

namespace Src\Presentation\Settings\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class LocaleController extends Controller
{
    /**
     * Update the authenticated user's locale preference.
     */
    public function update(Request $request): RedirectResponse
    {
        $locales = ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka', 'sr'];

        $request->validate([
            'locale' => ['required', 'string', 'in:'.implode(',', $locales)],
        ]);

        $user = $request->user();
        if (! $user) {
            abort(401);
        }

        $newLocale = $request->input('locale');

        // Update user's locale
        $user->lang = $newLocale;
        $user->save();

        // Set the app locale immediately for the current process
        app()->setLocale($newLocale);

        return Redirect::back()->with('success', 'Locale updated successfully');
    }
}
