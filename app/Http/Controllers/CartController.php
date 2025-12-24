<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    /**
     * Affiche le contenu du panier.
     */
    public function index()
    {
        $tickets = Session::get('purchased_tickets', []);
        return view('cart', compact('tickets'));
    }

    /**
     * Traite l'achat d'un billet
     */
    public function purchase(Request $request)
    {
        $request->validate([
            'match_id' => 'required|string',
            'team1' => 'required|string',
            'team2' => 'required|string',
            'date' => 'required|string',
            'stadium' => 'required|string',
            'price' => 'required|numeric',
            'quantity' => 'required|integer|min:1',
        ]);

        $matchId = $request->match_id;
        $lineTotal = $request->price * $request->quantity;

        $tickets = Session::get('purchased_tickets', []);

        $existingIndex = null;
        foreach ($tickets as $idx => $t) {
            if (($t['match_id'] ?? null) === $matchId) {
                $existingIndex = $idx;
                break;
            }
        }

        if ($existingIndex !== null) {
            $tickets[$existingIndex]['quantity'] = (int)($tickets[$existingIndex]['quantity'] ?? 0) + (int)$request->quantity;
            $tickets[$existingIndex]['price'] = (float)($tickets[$existingIndex]['price'] ?? 0) + (float)$lineTotal;
            $tickets[$existingIndex]['purchased_at'] = now()->toDateTimeString();
            $ticket = $tickets[$existingIndex];
        } else {
            $ticket = [
                'id' => uniqid(),
                'match_id' => $matchId,
                'teams' => $request->team1 . ' vs ' . $request->team2,
                'date' => $request->date,
                'stadium' => $request->stadium,
                'price' => $lineTotal,
                'quantity' => (int)$request->quantity,
                'purchased_at' => now()->toDateTimeString(),
            ];

            $tickets[] = $ticket;
        }

        Session::put('purchased_tickets', $tickets);

        return response()->json([
            'success' => true,
            'message' => 'Ticket purchased successfully!',
            'ticket' => $ticket,
            'cart_count' => count($tickets),
        ]);
    }
}
