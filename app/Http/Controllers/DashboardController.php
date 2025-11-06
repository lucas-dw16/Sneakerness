<?php

namespace App\Http\Controllers;

use App\Models\Bezoeker;
use App\Models\Evenement;
use App\Models\Ticket;
use App\Models\Verkoper;
use App\Models\Stand;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Main dashboard - routes to role-specific dashboard
     */
    public function index()
    {
        $user = Auth::user();
        
        // Route naar juiste dashboard op basis van rol
        return match($user->role) {
            'organisator' => $this->organisatorDashboard($user),
            'verkoper' => $this->verkoperDashboard($user),
            'bezoeker' => $this->bezoekerDashboard($user),
            default => $this->bezoekerDashboard($user),
        };
    }

    /**
     * 🧑‍💼 ORGANISATOR DASHBOARD
     * Volledig overzicht: stats, grafieken, beheer
     */
    private function organisatorDashboard($user)
    {
        $data = [
            // Basis statistieken
            'total_evenementen' => Evenement::count(),
            'actieve_evenementen' => Evenement::where('is_actief', true)->count(),
            'total_tickets' => Ticket::count(),
            'verkochte_tickets' => Ticket::where('is_actief', true)->count(),
            'total_bezoekers' => Bezoeker::count(),
            'actieve_bezoekers' => Bezoeker::where('is_actief', true)->count(),
            'total_verkopers' => Verkoper::count(),
            'actieve_verkopers' => Verkoper::where('is_actief', true)->count(),
            'total_stands' => Stand::count(),
            'verhuurde_stands' => Stand::where('verhuurd_status', true)->count(),
            'beschikbare_stands' => Stand::where('verhuurd_status', false)->where('is_actief', true)->count(),
            
            // Actieve stands per event
            'stands_per_event' => Evenement::withCount(['stands' => function($query) {
                $query->where('is_actief', true);
            }])->where('is_actief', true)->get(),
            
            // Tickets per dag (laatste 7 dagen)
            'tickets_per_dag' => Ticket::select(
                DB::raw('DATE(datum_aangemaakt) as datum'),
                DB::raw('COUNT(*) as aantal')
            )
            ->where('datum_aangemaakt', '>=', now()->subDays(7))
            ->groupBy(DB::raw('DATE(datum_aangemaakt)'))
            ->orderBy('datum')
            ->get(),
            
            // Recente tickets
            'recente_tickets' => Ticket::with(['bezoeker', 'evenement'])
                ->latest('datum_aangemaakt')
                ->take(5)
                ->get(),
                
            // Recente verkopers
            'recente_verkopers' => Verkoper::latest('datum_aangemaakt')
                ->take(5)
                ->get(),
        ];

        return view('dashboards.organisator', compact('data', 'user'));
    }

    /**
     * 🧢 VERKOPER DASHBOARD  
     * Eigen stands, contactpersonen, reserveringen
     */
    private function verkoperDashboard($user)
    {
        // Find verkoper linked to this user
        $verkoper = Verkoper::where('user_id', $user->id)->first();
        
        if (!$verkoper) {
            // Als geen verkoper profiel gekoppeld, toon melding
            return view('dashboards.verkoper', [
                'verkoper' => null,
                'mijn_stands' => collect(),
                'actieve_stands' => 0,
                'aankomende_events' => Evenement::where('datum', '>=', now())
                    ->where('is_actief', true)
                    ->orderBy('datum')
                    ->take(3)
                    ->get(),
                'contactpersonen_count' => 0,
                'user' => $user,
                'placeholder_message' => 'Je account is nog niet gekoppeld aan een verkoper profiel. Neem contact op met de organisatie.'
            ]);
        }

        $mijn_stands = Stand::where('verkoper_id', $verkoper->id)
            ->with('evenement')
            ->get();
            
        $actieve_stands = Stand::where('verkoper_id', $verkoper->id)
            ->where('verhuurd_status', true)
            ->count();
            
        $aankomende_events = Evenement::where('datum', '>=', now())
            ->where('is_actief', true)
            ->orderBy('datum')
            ->take(3)
            ->get();
            
        $contactpersonen_count = $verkoper->contactpersonen()->count();

        return view('dashboards.verkoper', compact('verkoper', 'mijn_stands', 'actieve_stands', 'aankomende_events', 'contactpersonen_count', 'user'));
    }

    /**
     * Bezoeker dashboard
     */
    private function bezoekerDashboard($user)
    {
        // Find bezoeker linked to this user via email
        $bezoeker = Bezoeker::where('email', $user->email)->first();
        
        if (!$bezoeker) {
            // Als geen bezoeker gekoppeld, maak er een
            $bezoeker = Bezoeker::create([
                'naam' => $user->name,
                'email' => $user->email,
                'is_actief' => true,
            ]);
        }

        // Mijn tickets (alle)
        $mijn_tickets = Ticket::where('bezoeker_id', $bezoeker->id)
            ->with('evenement')
            ->orderBy('datum_aangemaakt', 'desc')
            ->take(5)
            ->get();
            
        $totaal_tickets = Ticket::where('bezoeker_id', $bezoeker->id)->count();
        
        // Eerstvolgende evenement waar bezoeker ticket voor heeft
        $eerstvolgende_event = Ticket::where('bezoeker_id', $bezoeker->id)
            ->with('evenement')
            ->whereHas('evenement', function($q) {
                $q->where('datum', '>=', now())
                  ->where('is_actief', true);
            })
            ->orderBy('datum_aangemaakt', 'asc')
            ->first();
        
        // Laatste aankoop datum
        $laatste_aankoop = Ticket::where('bezoeker_id', $bezoeker->id)
            ->latest('datum_aangemaakt')
            ->first();
        
        // Aankomende evenementen (voor ontdekken)
        $aankomende_events = Evenement::where('datum', '>=', now())
            ->where('is_actief', true)
            ->orderBy('datum')
            ->take(6)
            ->get();

        return view('dashboards.bezoeker', compact(
            'bezoeker', 
            'mijn_tickets', 
            'totaal_tickets',
            'eerstvolgende_event',
            'laatste_aankoop',
            'aankomende_events', 
            'user'
        ));
    }
}
