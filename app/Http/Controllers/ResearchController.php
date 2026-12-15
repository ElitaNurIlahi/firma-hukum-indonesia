<?php

namespace App\Http\Controllers;

use App\Support\PortalContent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ResearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $collection = in_array($request->query('collection'), PortalContent::COLLECTIONS, true)
            ? $request->query('collection')
            : 'regulations';

        $documents = PortalContent::documents();
        $selected = $request->filled('doc') ? PortalContent::document((string) $request->query('doc')) : null;

        if ($selected) {
            $collection = $selected['collection'];
        }

        return view('research.index', [
            'collection' => $collection,
            'documents' => $documents,
            'selected' => $selected,
            'query' => (string) $request->query('q', ''),
        ]);
    }
}
