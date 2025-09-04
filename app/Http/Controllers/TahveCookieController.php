<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TahveCookieController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {

        $response = Http::withCookies([
            'SESSION=ODk4NTc4MTMtYWEzNC00ZDgyLWE5YjktZjM4NThkOTEzZjUw; __edux_uid=1-hgdeyycr-mf559fxj; haridStateToken=cf828ca5-a332-4bf1-94c4-2945cac1b191; XSRF-TOKEN=74a4f7ce-9140-48cc-aa63-ef85b2876905'
        ],'https://tahvel.edu.ee/')->get('https://tahvel.edu.ee/hois_back/user');

        $request->user()->update([
            'tahvel_cookie' => $request->tahvel_cookie
        ]);
        
        return redirect()->to(route('dashboard'));
    }
}
