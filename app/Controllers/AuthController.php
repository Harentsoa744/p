<?php

namespace App\Controllers;
use App\Models\UserModel;

class AuthController extends BaseController{

    /**
     * Authentifie un utilisateur
     */
    public function authenticate(){
        $userModel = new UserModel();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        if(empty($email) || empty($password)) {
            return redirect()->back()->with('error', 'Email et mot de passe requis');
        }

        $user = $userModel->getByEmail($email);
        
        if($user && password_verify($password, $user['password'])) {
            session()->set('user', $user);
            return redirect()->to('/dashboard')->with('success', 'Connexion réussie');
        } else {
            return redirect()->back()->with('error', 'Email ou mot de passe incorrect');
        }
    }

    /**
     * Inscription d'un nouvel utilisateur
     */
    public function register(){
        $userModel = new UserModel();

        if($this->request->getMethod() === 'post') {
            $firstname = $this->request->getPost('firstname');
            $lastname = $this->request->getPost('lastname');
            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');
            $password_confirm = $this->request->getPost('password_confirm');

            // Validations
            if(empty($firstname) || empty($lastname) || empty($email) || empty($password)) {
                return redirect()->back()->with('error', 'Tous les champs sont requis');
            }

            if($password !== $password_confirm) {
                return redirect()->back()->with('error', 'Les mots de passe ne correspondent pas');
            }

            if(strlen($password) < 6) {
                return redirect()->back()->with('error', 'Le mot de passe doit contenir au moins 6 caractères');
            }

            // Vérifie si l'email existe déjà
            if($userModel->getByEmail($email)) {
                return redirect()->back()->with('error', 'Cet email est déjà utilisé');
            }

            // Crée l'utilisateur
            $newUser = [
                'firstname' => $firstname,
                'lastname' => $lastname,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role' => 'user'
            ];

            if($userModel->insert($newUser)) {
                return redirect()->to('/login')->with('success', 'Inscription réussie. Connectez-vous maintenant.');
            } else {
                return redirect()->back()->with('error', 'Erreur lors de l\'inscription');
            }
        }

        return view('inscription');
    }

    /**
     * Déconnexion
     */
    public function logout(){
        session()->destroy();
        return redirect()->to('/')->with('success', 'Déconnexion réussie');
    }
}