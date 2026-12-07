<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JournalAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuditController extends Controller
{
    public function index(Request $request): View
    {
        $entite = $request->string('entite')->trim()->toString();
        $action = $request->string('action')->trim()->toString();

        $query = JournalAudit::query()
            ->with('user')
            ->latest('created_at')
            ->latest('id');

        if ($entite !== '') {
            $query->where('entite', $entite);
        }

        if ($action !== '') {
            $normalise = Str::of($action)->lower()->ascii()->toString();

            $motsCles = match (true) {
                str_contains($normalise, 'supprim') || str_contains($normalise, 'delet') => ['delet', 'supprim'],
                str_contains($normalise, 'modif') || str_contains($normalise, 'updat') || str_contains($normalise, 'edit') => ['updat', 'modif'],
                str_contains($normalise, 'cre') || str_contains($normalise, 'ajout') => ['creat', 'cre'],
                str_contains($normalise, 'stock') || str_contains($normalise, 'ajust') => ['stock', 'ajust'],
                default => [$action],
            };

            $query->where(function ($subQuery) use ($motsCles) {
                foreach ($motsCles as $mot) {
                    $subQuery->orWhere('action', 'like', '%' . $mot . '%');
                }
            });
        }

        $logs = $query->paginate(30)->withQueryString();

        $entites = JournalAudit::query()
            ->select('entite')
            ->distinct()
            ->orderBy('entite')
            ->pluck('entite');

        return view('admin.audit.index', compact('logs', 'entites', 'entite', 'action'));
    }
}