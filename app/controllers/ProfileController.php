<?php
require_once 'app/models/User.php';

class ProfileController
{
    private $userModel;

    public function __construct()
    {
        // Validar sesión
        if (!isset($_SESSION['id_user'])) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $this->userModel = new User();
    }

    public function edit()
    {
        $user = $this->userModel->getById($_SESSION['id_user']);

        $data = [
            'title' => 'Mi perfil - LIL PEEP    ',
            'user' => $user,
            'flash' => $_SESSION['flash'] ?? null
        ];

        unset($_SESSION['flash']);

        require_once 'app/views/layouts/header.php';
        require_once 'app/views/profile/edit.php';
        require_once 'app/views/layouts/footer.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/profile');
            exit;
        }

        $id = $_SESSION['id_user'];
        $user = $this->userModel->getById($id);

        $first = trim($_POST['first_name'] ?? '');
        $last = trim($_POST['last_name'] ?? '');
        $currentPassword = trim($_POST['current_password'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $confirm = trim($_POST['password_confirm'] ?? '');

        if (empty($first) || empty($last)) {
            return $this->flashBack('danger', 'Nombre y apellidos son obligatorios.');
        }

        if (!empty($currentPassword)) {
            if (empty($password)) {
                return $this->flashBack('danger', 'Para cambiar tu contraseña ingresa la contraseña actual.');
            }

            if (!password_verify($currentPassword, $user['password'])) {
                return $this->flashBack('danger', 'La contraseña actual no es correcta.');
            }

            if ($password !== $confirm) {
                return $this->flashBack('danger', 'Las contraseñas no coinciden.');
            }

            if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d]{6,}$/", $password)) {
                return $this->flashBack('danger', 'La contraseña debe tener mínimo 6 caracteres, una mayúscula, una minúscula y un número.');
            }

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        } else {
            $passwordHash = null;
        }

        $photoPath = $this->handlePhotoUpload();

        $updated = $this->userModel->updateProfile($id, [
            'first_name' => $first,
            'last_name' => $last,
            'password' => $passwordHash,
            'profile_photo' => $photoPath
        ]);

        if ($updated) {
            $_SESSION['first_name'] = $first;
            $_SESSION['last_name'] = $last;

            if ($photoPath) {
                $_SESSION['profile_photo'] = $photoPath;
            }
            header('Location: ' . BASE_URL . '/home');
            exit;
        }  else {
    return $this->flashBack('danger', 'No se pudieron guardar los cambios.'); // ✅ agrega return
}
    }

private function handlePhotoUpload()
{
    if (empty($_FILES['profile_photo']['name'])) {
        return null;
    }

    $file = $_FILES['profile_photo'];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($file['type'], $allowed)) {
        $this->flashBack('danger', 'Formato de imagen no permitido. Usa JPG, PNG o WEBP.');
        return null; // ✅ Agrega esto
    }

    $uploadDir = 'public/uploads/profile_photos/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'user_' . $_SESSION['id_user'] . '_' . time() . '.' . strtolower($ext);
    $destination = $uploadDir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        $this->flashBack('danger', 'No se pudo guardar la foto. Intenta de nuevo.');
        return null; // ✅ Agrega esto
    }

    return BASE_URL . '/' . $destination;
}
    private function flashBack($type, $message)
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        header('Location: ' . BASE_URL . '/profile');
        exit;
    }
}
?>