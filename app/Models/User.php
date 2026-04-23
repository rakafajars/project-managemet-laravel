<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Kolom yang dapat diisi secara massal (mass assignment).
     * Ini melindungi database dari input yang tidak diinginkan.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'role',
    ];

    /**
     * Kolom yang akan disembunyikan saat model diubah menjadi array atau JSON.
     * Sangat penting untuk keamanan (menyembunyikan password).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Melakukan casting tipe data secara otomatis.
     * Misalnya, password akan selalu di-hash dan role menggunakan Enum.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    // ── Relationships (Hubungan Antar Tabel) ─────────────────────────

    /**
     * User memiliki banyak Workspace yang ia buat sendiri (sebagai owner).
     */
    public function ownedWorkspaces(): HasMany
    {
        return $this->hasMany(Workspaces::class, 'owner_id');
    }

    /**
     * User bisa menjadi anggota di banyak Workspace.
     */
    public function workspaceMembers(): HasMany
    {
        return $this->hasMany(WorkspaceMembers::class);
    }

    /**
     * User memiliki banyak Project yang ia buat sendiri (sebagai owner).
     */
    public function ownedProjects(): HasMany
    {
        return $this->hasMany(Projects::class, 'owner_id');
    }

    /**
     * User bisa menjadi anggota di banyak Project.
     */
    public function projectMembers(): HasMany
    {
        return $this->hasMany(ProjectMembers::class);
    }

    /**
     * Tugas-tugas yang diberikan (assigned) kepada User ini.
     */
    public function assignedTasks(): HasMany
    {
        return $this->hasMany(Tasks::class, 'assignee_id');
    }

    /**
     * Tugas-tugas yang dilaporkan (reported) oleh User ini.
     */
    public function reportedTasks(): HasMany
    {
        return $this->hasMany(Tasks::class, 'reporter_id');
    }

    /**
     * Komentar-komentar yang ditulis oleh User ini.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comments::class);
    }

    /**
     * Catatan aktivitas (log) yang dilakukan oleh User ini.
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLogs::class);
    }

    // ── Helpers (Fungsi Pembantu) ──────────────────────────────────

    /**
     * Mengecek apakah User ini memiliki role Admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    /**
     * Accessor untuk mendapatkan URL Avatar User.
     * Jika user punya avatar di storage, pakai itu. Jika tidak, buat avatar otomatis pakai UI Avatars.
     */
    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar 
            ? asset('storage/' . $this->avatar)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name);
    }
}
