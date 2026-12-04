<?php

namespace App\Http\Controllers;

use App\Models\SearchHistory;
use Illuminate\Support\Facades\Auth;

class SearchHistoryController extends Controller
{
    public function index()
    {
        $historial = SearchHistory::where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('historial-busquedas', compact('historial'));
    }

    public function destroy($id)
    {
        $busqueda = SearchHistory::findOrFail($id);

        abort_unless(
            Auth::id() === $busqueda->user_id || (bool) Auth::user()->is_admin,
            403,
            'No tienes permiso para eliminar esta búsqueda.'
        );

        $busqueda->delete();

        return redirect()->back()
            ->with('success', 'La búsqueda se eliminó correctamente.');
    }
}
