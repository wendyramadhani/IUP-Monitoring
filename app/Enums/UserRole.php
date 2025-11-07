<?php

namespace App\Enums;

enum UserRole: string
{
    case SUPER_ADMIN = 'super_admin';
    case ADMIN_PRODI = 'admin_prodi';
    
    // Future roles can be added here easily:
    // case ADMIN_FAKULTAS = 'admin_fakultas';
    // case KEPALA_PRODI = 'kepala_prodi';
    // case DOSEN = 'dosen';
    // case MAHASISWA = 'mahasiswa';

    /**
     * Get all role values
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get all roles as options for forms
     */
    public static function options(): array
    {
        return [
            self::SUPER_ADMIN->value => 'Super Admin',
            self::ADMIN_PRODI->value => 'Admin Prodi',
            // Future role labels can be added here:
            // self::ADMIN_FAKULTAS->value => 'Admin Fakultas',
            // self::KEPALA_PRODI->value => 'Kepala Program Studi',
            // self::DOSEN->value => 'Dosen',
            // self::MAHASISWA->value => 'Mahasiswa',
        ];
    }

    /**
     * Get the display label for the role
     */
    public function label(): string
    {
        return match($this) {
            self::SUPER_ADMIN => 'Super Admin',
            self::ADMIN_PRODI => 'Admin Prodi',
            // Future role labels:
            // self::ADMIN_FAKULTAS => 'Admin Fakultas',
            // self::KEPALA_PRODI => 'Kepala Program Studi',
            // self::DOSEN => 'Dosen',
            // self::MAHASISWA => 'Mahasiswa',
        };
    }

    /**
     * Check if this role requires a department
     */
    public function requiresDepartment(): bool
    {
        return match($this) {
            self::SUPER_ADMIN => false,
            self::ADMIN_PRODI => true,
            // Future role department requirements:
            // self::ADMIN_FAKULTAS => false,
            // self::KEPALA_PRODI => true,
            // self::DOSEN => true,
            // self::MAHASISWA => true,
        };
    }

    /**
     * Check if this role can be edited
     */
    public function canBeEdited(): bool
    {
        return match($this) {
            self::SUPER_ADMIN => false,
            self::ADMIN_PRODI => true,
            // Future role edit permissions:
            // self::ADMIN_FAKULTAS => true,
            // self::KEPALA_PRODI => true,
            // self::DOSEN => true,
            // self::MAHASISWA => true,
        };
    }

    /**
     * Check if this role can be deleted
     */
    public function canBeDeleted(): bool
    {
        return match($this) {
            self::SUPER_ADMIN => false,
            self::ADMIN_PRODI => true,
            // Future role delete permissions:
            // self::ADMIN_FAKULTAS => true,
            // self::KEPALA_PRODI => true,
            // self::DOSEN => true,
            // self::MAHASISWA => true,
        };
    }
}
