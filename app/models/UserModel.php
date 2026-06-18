<?php

require_once dirname(__DIR__, 2) . '/config/conex.php';
require_once dirname(__DIR__) . '/core/CryptoHelper.php';

class UserModel
{
    private $db;

    private static $roleMap = [
        'admin'    => 'admin',
        'gerente'  => 'manager',
        'empleado' => 'analyst',
    ];

    private static $roleReverseMap = [
        'admin'   => 'admin',
        'manager' => 'gerente',
        'analyst' => 'empleado',
    ];

    public function __construct()
    {
        $this->db = Conexion::conectarPagos();
    }

    private function mapRole($dbRole)
    {
        return self::$roleMap[$dbRole] ?? $dbRole;
    }

    private function reverseMapRole($sysRole)
    {
        return self::$roleReverseMap[$sysRole] ?? 'empleado';
    }

    private function mapUserRow($row)
    {
        if (!$row) return false;
        $row['role'] = $this->mapRole($row['role']);
        // Decrypt password for display (returns plain text)
        if (!empty($row['password_hash'])) {
            $decrypted = CryptoHelper::decrypt($row['password_hash']);
            $row['password_hash'] = $decrypted ?: $row['password_hash'];
        }
        return $row;
    }

    public function getUserByUsername($username)
    {
        $sql = "SELECT id, usuario AS username, email, clave_hash AS password_hash, 
                       rol AS role, estado AS status, ultimo_acceso AS last_login, creado_en AS created_at
                FROM usuarios
                WHERE usuario = :username AND estado = 'activo'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':username' => $username]);
        return $this->mapUserRow($stmt->fetch());
    }

    public function getAllUsers()
    {
        $sql = "SELECT id, usuario AS username, email, clave_hash AS password_hash, 
                       rol AS role, estado AS status, 
                       ultimo_acceso AS last_login, creado_en AS created_at
                FROM usuarios ORDER BY creado_en DESC";

        $stmt = $this->db->query($sql);
        $rows = $stmt->fetchAll();
        return array_map([$this, 'mapUserRow'], $rows);
    }

    public function validateCredentials($username, $password)
    {
        $user = $this->getUserByUsername($username);

        if (!$user) {
            return false;
        }

        // Stored value could be: encrypted (AES), bcrypt hash, or legacy plain text
        $stored = $user['password_hash'];

        // Try AES decryption first (new-style)
        if (CryptoHelper::isEncrypted($stored)) {
            $decrypted = CryptoHelper::decrypt($stored);
            if ($password === $decrypted) {
                $this->updateLastLogin($user['id']);
                return $user;
            }
            return false;
        }

        // Try bcrypt
        if (password_verify($password, $stored)) {
            $this->updateLastLogin($user['id']);
            return $user;
        }

        // Legacy plain text fallback
        if ($password === $stored) {
            // Upgrade to encrypted
            $this->updatePassword($user['id'], $password);
            $this->updateLastLogin($user['id']);
            return $user;
        }

        return false;
    }

    public function createUser($username, $email, $password, $role = 'analyst')
    {
        $encrypted = CryptoHelper::encrypt($password);
        $dbRole = $this->reverseMapRole($role);

        $sql = "INSERT INTO usuarios (usuario, email, clave_hash, rol, estado)
                VALUES (:username, :email, :password, :role, 'activo')";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':username' => $username,
            ':email'    => $email,
            ':password' => $encrypted,
            ':role'     => $dbRole
        ]);
    }

    public function updateUser($id, $username, $email, $role, $status)
    {
        $estado = $status === 'active' ? 'activo' : 'inactivo';
        $dbRole = $this->reverseMapRole($role);

        $sql = "UPDATE usuarios SET usuario = :username, email = :email, rol = :role, estado = :estado
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'       => $id,
            ':username' => $username,
            ':email'    => $email,
            ':role'     => $dbRole,
            ':estado'   => $estado
        ]);
    }

    public function updatePassword($id, $password)
    {
        $encrypted = CryptoHelper::encrypt($password);

        $sql = "UPDATE usuarios SET clave_hash = :password WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id, ':password' => $encrypted]);
    }

    public function deleteUser($id)
    {
        $sql = "UPDATE usuarios SET estado = 'inactivo' WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function getUserById($id)
    {
        $sql = "SELECT id, usuario AS username, email, clave_hash AS password_hash, 
                       rol AS role, estado AS status, 
                       ultimo_acceso AS last_login, creado_en AS created_at
                FROM usuarios WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $this->mapUserRow($stmt->fetch());
    }

    private function updateLastLogin($userId)
    {
        $sql = "UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $userId]);
    }
}
