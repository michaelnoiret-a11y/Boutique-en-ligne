<?php

class AuthController {
    private User $model;

    public function __construct() {
        $this->model = new User();
    }

    public function register() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['pseudo']) || empty($data['email']) || empty($data['password'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Champs manquants']);
            return;
        }

        $success = $this->model->create($data['pseudo'], $data['email'], $data['password']);
        echo json_encode(['success' => $success]);
    }

    public function login() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);
        $user = $this->model->findByEmail($data['email'] ?? '');

        if (!$user || !password_verify($data['password'] ?? '', $user['password'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Identifiants invalides']);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['role']    = $user['role'];

        echo json_encode([
            'message' => 'Connexion réussie',
            'user'    => [
                'id'     => $user['id_user'],
                'pseudo' => $user['pseudo'],
                'email'  => $user['email'],
                'role'   => $user['role'],
                'xp'     => $user['xp'],
                'level'  => $user['level'],
            ],
        ]);
    }

    public function me() {
        header('Content-Type: application/json');
        $userId = $_SESSION['id_user'] ?? null;

        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Non connecté']);
            return;
        }

        $user = $this->model->findById((int) $userId);
        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Session invalide']);
            return;
        }

        echo json_encode([
            'user' => [
                'id'     => $user['id_user'],
                'pseudo' => $user['pseudo'],
                'email'  => $user['email'],
                'role'   => $user['role'],
                'xp'     => $user['xp'],
                'level'  => $user['level'],
            ],
        ]);
    }

    public function updateProfile() {
        header('Content-Type: application/json');
        $userId = $_SESSION['id_user'] ?? null;

        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Non connecté']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['pseudo']) || empty($data['email'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Pseudo et email requis']);
            return;
        }

        $success = $this->model->update(
            (int) $userId,
            trim($data['pseudo']),
            trim($data['email']),
            !empty($data['password']) ? $data['password'] : null
        );

        echo json_encode($success
            ? ['message' => 'Profil mis à jour']
            : ['error'   => 'Erreur lors de la mise à jour']
        );
    }

    public function logout() {
        header('Content-Type: application/json');
        session_destroy();
        echo json_encode(['message' => 'Déconnexion réussie']);
    }
}
