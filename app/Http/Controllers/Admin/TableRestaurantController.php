<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\TableRestaurant;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TableRestaurantController extends Controller
{
    public function __construct(
        private readonly QrCodeService $qrCodeService
    ) {}

    public function index(Request $request): View
    {
        $tables = TableRestaurant::query()
            ->with('restaurant')
            ->orderBy('numero')
            ->get()
            ->map(function ($table): TableRestaurant {
                /** @var TableRestaurant $table */
                $table->setAttribute('qr_url', $this->qrCodeService->urlPourTable($table));
                $table->setAttribute('qr_svg', $this->qrCodeService->svgPourTable($table, 180));

                return $table;
            });

        return view('admin.tables.index', [
            'tables' => $tables,
            'highlightedTableId' => session('created_table_id') ?? $request->integer('highlight'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'numero' => ['required', 'string', 'max:30', 'unique:tables_restaurant,numero'],
            'capacite' => ['required', 'integer', 'min:1', 'max:50'],
            'actif' => ['nullable', 'boolean'],
        ]);

        $restaurant = Restaurant::query()->firstOrFail();
        $jetonQr = $this->genererJetonUnique();

        $table = TableRestaurant::create([
            'restaurant_id' => $restaurant->id,
            'numero' => trim($validated['numero']),
            'capacite' => (int) $validated['capacite'],
            'jeton_qr' => $jetonQr,
            'actif' => $request->boolean('actif', true),
        ]);

        return redirect()
            ->route('admin.tables.index')
            ->with('created_table_id', $table->id)
            ->with('status', "Table {$table->numero} créée : son QR code SVG est prêt.");
    }

    public function regenererQr(TableRestaurant $table): RedirectResponse
    {
        $table->update([
            'jeton_qr' => $this->genererJetonUnique(),
        ]);

        return redirect()
            ->route('admin.tables.index')
            ->with('created_table_id', $table->id)
            ->with('status', "Nouveau QR code SVG généré pour la table {$table->numero}.");
    }

    public function telechargerQr(TableRestaurant $table): Response
    {
        $svg = $this->qrCodeService->svgPourTable($table, 360);
        $filename = 'qr-table-' . Str::slug($table->numero) . '.svg';

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function imprimer(): View
    {
        $tables = TableRestaurant::query()
            ->where('actif', true)
            ->orderBy('numero')
            ->get()
            ->map(function ($table): TableRestaurant {
                /** @var TableRestaurant $table */
                $table->setAttribute('qr_url', $this->qrCodeService->urlPourTable($table));
                $table->setAttribute('qr_svg', $this->qrCodeService->svgPourTable($table, 260));

                return $table;
            });

        return view('admin.tables.print', [
            'tables' => $tables,
        ]);
    }

    private function genererJetonUnique(): string
    {
        do {
            $jeton = 'table-' . Str::lower(Str::random(10));
        } while (TableRestaurant::where('jeton_qr', $jeton)->exists());

        return $jeton;
    }

    public function destroy(TableRestaurant $table): RedirectResponse
    {
        $numero = $table->numero;
        $table->delete();

        return redirect()
            ->route('admin.tables.index')
            ->with('status', "Table {$numero} et son QR code ont bien été supprimés.");
    }
}