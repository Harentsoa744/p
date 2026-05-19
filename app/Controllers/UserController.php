<?php

namespace App\Controllers;

class UserController extends BaseController
{
    /**
     * Affiche le tableau de bord utilisateur
     */
    public function dashboard()
    {
        if (!session()->has('user')) {
            return redirect()->to('/login');
        }

        return view('dashboard');
    }

    /**
     * Affiche le profil utilisateur
     */
    public function profile()
    {
        if (!session()->has('user')) {
            return redirect()->to('/login');
        }

        return view('profile');
    }

    /**
     * Mise à jour du profil
     */
    public function update()
    {
        if (!session()->has('user')) {
            return redirect()->to('/login');
        }

        $userModel = new \App\Models\UserModel();
        $userId = session('user')['id'];
        
        $firstname = $this->request->getPost('firstname');
        $lastname = $this->request->getPost('lastname');
        $email = $this->request->getPost('email');

        if (empty($firstname) || empty($lastname) || empty($email)) {
            return redirect()->back()->with('error', 'Tous les champs sont requis');
        }

        $updateData = [
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email
        ];

        if ($userModel->update($userId, $updateData)) {
            // Met à jour la session
            $updatedUser = $userModel->find($userId);
            session()->set('user', $updatedUser);
            return redirect()->to('/profile')->with('success', 'Profil mis à jour avec succès');
        }

        return redirect()->back()->with('error', 'Erreur lors de la mise à jour');
    }

    /**
     * Changement du mot de passe
     */
    public function changePassword()
    {
        if (!session()->has('user')) {
            return redirect()->to('/login');
        }

        $userModel = new \App\Models\UserModel();
        $userId = session('user')['id'];
        
        $currentPassword = $this->request->getPost('current_password');
        $newPassword = $this->request->getPost('new_password');
        $newPasswordConfirm = $this->request->getPost('new_password_confirm');

        if (empty($currentPassword) || empty($newPassword)) {
            return redirect()->back()->with('error', 'Tous les champs sont requis');
        }

        if ($newPassword !== $newPasswordConfirm) {
            return redirect()->back()->with('error', 'Les mots de passe ne correspondent pas');
        }

        if (strlen($newPassword) < 6) {
            return redirect()->back()->with('error', 'Le mot de passe doit contenir au moins 6 caractères');
        }

        // Vérifier le mot de passe actuel
        $user = $userModel->find($userId);
        if (!password_verify($currentPassword, $user['password'])) {
            return redirect()->back()->with('error', 'Le mot de passe actuel est incorrect');
        }

        // Mettre à jour le mot de passe
        $updateData = [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ];

        if ($userModel->update($userId, $updateData)) {
            return redirect()->to('/profile')->with('success', 'Mot de passe changé avec succès');
        }

        return redirect()->back()->with('error', 'Erreur lors du changement de mot de passe');
    }
}
