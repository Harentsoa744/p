<?php

namespace App\Controllers;

class AdminController extends BaseController
{
    /**
     * Tableau de bord admin
     */
    public function dashboard()
    {
        if (!session()->has('user') || session('user')['role'] !== 'admin') {
            return redirect()->to('/login');
        }

        return view('admin_dashboard');
    }

    /**
     * Gestion des réservations
     */
    public function reservations()
    {
        if (!session()->has('user') || session('user')['role'] !== 'admin') {
            return redirect()->to('/login');
        }

        return view('admin_reservations');
    }

    /**
     * Confirme une réservation
     */
    public function confirmReservation($reservationId)
    {
        if (!session()->has('user') || session('user')['role'] !== 'admin') {
            return redirect()->to('/login');
        }

        // TODO: Implémenter la logique de confirmation
        return redirect()->back()->with('success', 'Réservation confirmée');
    }

    /**
     * Refuse une réservation
     */
    public function refuseReservation($reservationId)
    {
        if (!session()->has('user') || session('user')['role'] !== 'admin') {
            return redirect()->to('/login');
        }

        // TODO: Implémenter la logique de refus
        return redirect()->back()->with('success', 'Réservation refusée');
    }

    /**
     * Gestion des créneaux
     */
    public function creneaux()
    {
        if (!session()->has('user') || session('user')['role'] !== 'admin') {
            return redirect()->to('/login');
        }

        return view('admin_creneaux');
    }

    /**
     * Crée un nouveau créneau
     */
    public function newCreneau()
    {
        if (!session()->has('user') || session('user')['role'] !== 'admin') {
            return redirect()->to('/login');
        }

        return view('admin_creneaux');
    }

    /**
     * Sauvegarde un nouveau créneau
     */
    public function storeCreneau()
    {
        if (!session()->has('user') || session('user')['role'] !== 'admin') {
            return redirect()->to('/login');
        }

        // TODO: Implémenter la logique de création
        return redirect()->to('/admin/creneaux')->with('success', 'Créneau créé');
    }

    /**
     * Édite un créneau
     */
    public function editCreneau($creneauId)
    {
        if (!session()->has('user') || session('user')['role'] !== 'admin') {
            return redirect()->to('/login');
        }

        // TODO: Implémenter la logique d'édition
        return view('admin_creneaux');
    }

    /**
     * Supprime un créneau
     */
    public function deleteCreneau($creneauId)
    {
        if (!session()->has('user') || session('user')['role'] !== 'admin') {
            return redirect()->to('/login');
        }

        // TODO: Implémenter la logique de suppression
        return redirect()->back()->with('success', 'Créneau supprimé');
    }

    /**
     * Liste des clients
     */
    public function clients()
    {
        if (!session()->has('user') || session('user')['role'] !== 'admin') {
            return redirect()->to('/login');
        }

        return view('admin_clients');
    }
}
