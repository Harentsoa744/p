<?php

namespace App\Controllers;

class ReservationController extends BaseController
{
    /**
     * Affiche les réservations de l'utilisateur
     */
    public function myReservations()
    {
        if (!session()->has('user')) {
            return redirect()->to('/login');
        }

        return view('reservations');
    }

    /**
     * Annule une réservation
     */
    public function cancel($reservationId)
    {
        if (!session()->has('user')) {
            return redirect()->to('/login');
        }

        // TODO: Implémenter la logique d'annulation
        return redirect()->back()->with('success', 'Réservation annulée');
    }
}
