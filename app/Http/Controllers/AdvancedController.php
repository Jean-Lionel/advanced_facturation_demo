<?php

namespace App\Http\Controllers;

use App\Models\Transaction as ModelsTransaction;
use App\Models\Member;
use App\Models\Document;
use App\Models\Organisation;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdvancedController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (app()->environment('local') && app()->bound('debugbar')) {
            app('debugbar')->disable();
        }

        $availableYears = collect()
            ->merge(ModelsTransaction::selectRaw('YEAR(date_transaction) as year')->distinct()->pluck('year'))
            ->merge(Document::selectRaw('YEAR(created_at) as year')->distinct()->pluck('year'))
            ->merge(Member::selectRaw('YEAR(created_at) as year')->distinct()->pluck('year'))
            ->map(function ($year) {
                return (int) $year;
            })
            ->filter(function ($year) {
                return $year >= 1000 && $year <= (int) now()->year;
            })
            ->unique()
            ->sortDesc()
            ->values()
            ->all();

        $request->validate([
            'year' => ['nullable', 'integer', Rule::in($availableYears)],
            'member_id' => ['nullable', 'integer', 'exists:members,id'],
            'organisation' => ['nullable', 'integer', 'exists:organisations,id'],
        ]);

        // Récupération des filtres
        $selectedYear = (int) $request->input('year', $availableYears[0] ?? now()->year);
        $selectedMemberId = $request->input('member_id');
        $selectedOrganisationId = $request->input('organisation');

        // Tous les membres pour le filtre
        $allMembers = Member::orderBy('firstname')->orderBy('last_name')->get();

        // Dernières transactions avec relations (filtrées si nécessaire)
        $latestTransactionsQuery = ModelsTransaction::with(['transactionType', 'member'])
            ->whereBetween('date_transaction', [
                Carbon::create($selectedYear, 1, 1)->startOfDay(),
                $selectedYear === (int) now()->year ? now()->endOfDay() : Carbon::create($selectedYear, 12, 31)->endOfDay(),
            ]);
        $this->applyMemberOrganisationFilters($latestTransactionsQuery, $selectedMemberId, $selectedOrganisationId);

        $latestTransactions = $latestTransactionsQuery->latest('date_transaction')->take(10)->get();

        // Calcul des statistiques pour l'année sélectionnée
        $currentYear = (int) $selectedYear;
        $isCurrentYear = $currentYear === now()->year;
        $periodStart = Carbon::create($currentYear, 1, 1)->startOfDay();
        $periodEnd = $isCurrentYear ? now()->endOfDay() : Carbon::create($currentYear, 12, 31)->endOfDay();
        $comparisonStart = (clone $periodStart)->subYear();
        $comparisonEnd = $isCurrentYear
            ? (clone $periodEnd)->subYear()
            : Carbon::create($currentYear - 1, 12, 31)->endOfDay();
        $comparisonLabel = $isCurrentYear
            ? 'la même période ' . ($currentYear - 1)
            : 'l’année ' . ($currentYear - 1);

        // Les membres actifs sont un état actuel, sans historique des changements de statut.
        $activeMembersQuery = Member::where('is_active', true);
        $this->applyMemberOrganisationFilters($activeMembersQuery, $selectedMemberId, $selectedOrganisationId, 'id');
        $activeMembersCount = $activeMembersQuery->count();

        // Revenus de l'année (avec filtre membre si sélectionné)
        $revenueQuery = ModelsTransaction::whereBetween('date_transaction', [$periodStart, $periodEnd]);
        $this->applyMemberOrganisationFilters($revenueQuery, $selectedMemberId, $selectedOrganisationId);
        $revenueThisYear = $revenueQuery->sum('montant');

        $revenueLastYearQuery = ModelsTransaction::whereBetween('date_transaction', [$comparisonStart, $comparisonEnd]);
        $this->applyMemberOrganisationFilters($revenueLastYearQuery, $selectedMemberId, $selectedOrganisationId);
        $revenueLastYear = $revenueLastYearQuery->sum('montant');

        $revenuePercentChange = $revenueLastYear > 0
            ? round((($revenueThisYear - $revenueLastYear) / $revenueLastYear) * 100, 1)
            : null;

        // Les documents liés à un membre suivent les mêmes filtres d'organisation et de membre.
        $documentsQuery = Document::whereBetween('created_at', [$periodStart, $periodEnd]);
        $this->applyMemberOrganisationFilters($documentsQuery, $selectedMemberId, $selectedOrganisationId, 'member_id');
        $documentsThisYear = (clone $documentsQuery)->count();
        $documentsLastYearQuery = Document::whereBetween('created_at', [$comparisonStart, $comparisonEnd]);
        $this->applyMemberOrganisationFilters($documentsLastYearQuery, $selectedMemberId, $selectedOrganisationId, 'member_id');
        $documentsLastYear = $documentsLastYearQuery->count();
        $documentsDiff = $documentsThisYear - $documentsLastYear;

        // Total des transactions de l'année (avec filtres)
        $transactionsQuery = ModelsTransaction::whereBetween('date_transaction', [$periodStart, $periodEnd]);
        $this->applyMemberOrganisationFilters($transactionsQuery, $selectedMemberId, $selectedOrganisationId);
        $transactionsThisYear = $transactionsQuery->count();

        $transactionsLastYearQuery = ModelsTransaction::whereBetween('date_transaction', [$comparisonStart, $comparisonEnd]);
        $this->applyMemberOrganisationFilters($transactionsLastYearQuery, $selectedMemberId, $selectedOrganisationId);
        $transactionsLastYear = $transactionsLastYearQuery->count();
        $transactionsDiff = $transactionsThisYear - $transactionsLastYear;

        // Documents récents
        $newDocuments = (clone $documentsQuery)->with('user')->latest()->take(5)->get();

        $stats = [
            'activeMembers' => $activeMembersCount,
            'totalRevenue' => $revenueThisYear,
            'revenuePercentChange' => $revenuePercentChange,
            'comparisonLabel' => $comparisonLabel,
            'newDocuments' => $newDocuments,
            'documentsThisYear' => $documentsThisYear,
            'documentsLastYear' => $documentsLastYear,
            'documentsDiff' => $documentsDiff,
            'transactionsThisYear' => $transactionsThisYear,
            'transactionsLastYear' => $transactionsLastYear,
            'transactionsDiff' => $transactionsDiff,
        ];

        // Données pour les graphiques - transactions par mois (avec filtres)
        $transactionsByMonthQuery = ModelsTransaction::select(
            DB::raw('MONTH(date_transaction) as month'),
            DB::raw('YEAR(date_transaction) as year'),
            DB::raw('SUM(montant) as total')
        )
        ->whereBetween('date_transaction', [$periodStart, $periodEnd]);

        if ($selectedMemberId) {
            $transactionsByMonthQuery->where('member_id', $selectedMemberId);
        }
        if ($selectedOrganisationId) {
            $transactionsByMonthQuery->whereHas('member', function($q) use ($selectedOrganisationId) {
                $q->where('organisation_id', $selectedOrganisationId);
            });
        }

        $transactionsByMonth = $transactionsByMonthQuery
            ->groupBy('month', 'year')
            ->orderBy('month')
            ->get()
            ->map(function($item) use ($currentYear) {
                $item->date_transaction = now()->setDate($currentYear, $item->month, 1);
                return $item;
            });

        // Répartition des membres par organisation
        $membersByOrganisationQuery = Member::where('is_active', true)
            ->select('organisation_id', DB::raw('COUNT(*) as count'));
        $this->applyMemberOrganisationFilters($membersByOrganisationQuery, $selectedMemberId, $selectedOrganisationId, 'id');
        $membersByOrganisation = $membersByOrganisationQuery
            ->groupBy('organisation_id')
            ->with(['organisation'])
            ->get()
            ->filter(fn($item) => $item->organisation !== null);

        // Transactions par membre selon le mois (avec filtres)
        $transactionsByMemberQuery = ModelsTransaction::select(
            'member_id',
            DB::raw('MONTH(date_transaction) as month'),
            DB::raw('YEAR(date_transaction) as year'),
            DB::raw('SUM(montant) as total'),
            DB::raw('COUNT(*) as count')
        )
        ->whereBetween('date_transaction', [$periodStart, $periodEnd])
        ->whereNotNull('member_id');

        if ($selectedMemberId) {
            $transactionsByMemberQuery->where('member_id', $selectedMemberId);
        }
        if ($selectedOrganisationId) {
            $transactionsByMemberQuery->whereHas('member', function($q) use ($selectedOrganisationId) {
                $q->where('organisation_id', $selectedOrganisationId);
            });
        }

        $transactionsByMemberAndMonth = $transactionsByMemberQuery
            ->with(['member:id,firstname,last_name'])
            ->groupBy('member_id', 'month', 'year')
            ->orderBy('month')
            ->orderBy('member_id')
            ->get()
            ->map(function($item) {
                if ($item->member) {
                    $item->member_name = trim($item->member->firstname . ' ' . $item->member->last_name);
                } else {
                    $item->member_name = 'Membre inconnu';
                }
                $item->month_name = \Carbon\Carbon::create($item->year, $item->month, 1)->translatedFormat('F Y');
                return $item;
            })
            ->groupBy('member_id');

        // Keep the chart readable: show the seven largest contributors and combine the rest.
        $topMembers = $transactionsByMemberAndMonth
            ->sortByDesc(function ($monthlyTransactions) {
                return $monthlyTransactions->sum('total');
            })
            ->take(7);
        $otherMembers = collect($transactionsByMemberAndMonth->all())
            ->except($topMembers->keys()->all())
            ->flatten(1)
            ->groupBy('month')
            ->map(function ($monthlyTransactions, $month) {
                return (object) [
                    'month' => (int) $month,
                    'year' => $monthlyTransactions->first()->year,
                    'total' => $monthlyTransactions->sum('total'),
                    'count' => $monthlyTransactions->sum('count'),
                    'member_name' => 'Autres membres',
                ];
            })
            ->values();
        $transactionsByMemberAndMonth = $topMembers;
        if ($otherMembers->isNotEmpty()) {
            $transactionsByMemberAndMonth->put('others', $otherMembers);
        }

        // Transactions par type (avec filtres)
        $transactionsByTypeQuery = ModelsTransaction::select(
            'transaction_type_id',
            DB::raw('SUM(montant) as total'),
            DB::raw('COUNT(*) as count')
        )
        ->whereBetween('date_transaction', [$periodStart, $periodEnd])
        ->whereNotNull('transaction_type_id');

        if ($selectedMemberId) {
            $transactionsByTypeQuery->where('member_id', $selectedMemberId);
        }
        if ($selectedOrganisationId) {
            $transactionsByTypeQuery->whereHas('member', function($q) use ($selectedOrganisationId) {
                $q->where('organisation_id', $selectedOrganisationId);
            });
        }

        $transactionsByType = $transactionsByTypeQuery
            ->with(['transactionType:id,name'])
            ->groupBy('transaction_type_id')
            ->orderByDesc('total')
            ->get()
            ->map(function($item) {
                $item->type_name = $item->transactionType?->name ?? 'Non defini';
                return $item;
            });

        // Transactions par type et par mois (pour graphique d'evolution)
        $transactionsByTypeAndMonthQuery = ModelsTransaction::select(
            'transaction_type_id',
            DB::raw('MONTH(date_transaction) as month'),
            DB::raw('YEAR(date_transaction) as year'),
            DB::raw('SUM(montant) as total'),
            DB::raw('COUNT(*) as count')
        )
        ->whereBetween('date_transaction', [$periodStart, $periodEnd])
        ->whereNotNull('transaction_type_id');

        if ($selectedMemberId) {
            $transactionsByTypeAndMonthQuery->where('member_id', $selectedMemberId);
        }
        if ($selectedOrganisationId) {
            $transactionsByTypeAndMonthQuery->whereHas('member', function($q) use ($selectedOrganisationId) {
                $q->where('organisation_id', $selectedOrganisationId);
            });
        }

        $transactionsByTypeAndMonth = $transactionsByTypeAndMonthQuery
            ->with(['transactionType:id,name'])
            ->groupBy('transaction_type_id', 'month', 'year')
            ->orderBy('month')
            ->orderBy('transaction_type_id')
            ->get()
            ->map(function($item) {
                $item->type_name = $item->transactionType?->name ?? 'Non defini';
                return $item;
            })
            ->groupBy('transaction_type_id');

        // Nouveaux membres
        $newMembersQuery = Member::with(['organisation'])->whereBetween('created_at', [$periodStart, $periodEnd]);
        $this->applyMemberOrganisationFilters($newMembersQuery, $selectedMemberId, $selectedOrganisationId, 'id');
        $newMembers = $newMembersQuery->latest()->take(5)->get();

        // Organisations et utilisateurs pour les filtres
        $organisations = Organisation::all();
        $users = User::all();

        // Filtres actifs pour la vue
        $filters = [
            'year' => $selectedYear,
            'member_id' => $selectedMemberId,
            'organisation' => $selectedOrganisationId,
        ];

        return view('advanced.dashboard', compact(
            'latestTransactions',
            'stats',
            'transactionsByMonth',
            'membersByOrganisation',
            'transactionsByMemberAndMonth',
            'transactionsByType',
            'transactionsByTypeAndMonth',
            'newMembers',
            'organisations',
            'users',
            'availableYears',
            'allMembers',
            'filters'
        ));
    }

    private function applyMemberOrganisationFilters($query, $selectedMemberId, $selectedOrganisationId, $memberColumn = 'member_id')
    {
        if ($selectedMemberId) {
            $query->where($memberColumn, $selectedMemberId);
        }

        if ($selectedOrganisationId) {
            if ($memberColumn === 'id') {
                $query->where('organisation_id', $selectedOrganisationId);
            } else {
                $query->whereHas('member', function ($memberQuery) use ($selectedOrganisationId) {
                    $memberQuery->where('organisation_id', $selectedOrganisationId);
                });
            }
        }

        return $query;
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
