<?php
/**
 * Middleware d'authentification
 * Protège les routes selon le rôle
 */
class AuthMiddleware {

    /**
     * Exiger une connexion
     */
    public static function requireAuth(): void {
        if (!isLoggedIn()) {
            setFlash('warning', 'Veuillez vous connecter pour accéder à cette page.');
            redirect('/login');
        }
    }

    /**
     * Exiger le rôle Admin
     */
    public static function requireAdmin(): void {
        self::requireAuth();
        if (!hasRole('admin')) {
            setFlash('danger', 'Accès refusé. Vous n\'avez pas les droits nécessaires.');
            redirect('/');
        }
    }

    /**
     * Exiger le rôle Serveur
     */
    public static function requireServeur(): void {
        self::requireAuth();
        if (!hasRole('serveur')) {
            setFlash('danger', 'Accès refusé. Cette section est réservée aux serveurs.');
            redirect('/');
        }
    }

    /**
     * Rediriger si déjà connecté
     */
    public static function redirectIfAuth(): void {
        if (isLoggedIn()) {
            if (hasRole('admin')) {
                redirect('/admin/dashboard');
            } else {
                redirect('/serveur/dashboard');
            }
        }
    }
}