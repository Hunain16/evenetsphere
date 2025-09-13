<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $roles = ['admin', 'organizer', 'participant', 'visitor'];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Create permissions
        $permissions = [
            // Event permissions
            'create-events',
            'edit-events',
            'delete-events',
            'view-events',
            'publish-events',

            // Registration permissions
            'register-for-events',
            'cancel-registration',
            'view-registrations',
            'manage-registrations',

            // User permissions
            'manage-users',
            'view-users',
            'edit-profile',

            // Media permissions
            'upload-media',
            'manage-media',
            'view-media',

            // Certificate permissions
            'issue-certificates',
            'download-certificates',

            // Feedback permissions
            'submit-feedback',
            'view-feedback',
            'moderate-feedback',

            // Admin permissions
            'access-admin-panel',
            'view-analytics',
            'manage-announcements',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign permissions to roles
        $adminRole = Role::findByName('admin');
        $adminRole->givePermissionTo(Permission::all());

        $organizerRole = Role::findByName('organizer');
        $organizerRole->givePermissionTo([
            'create-events', 'edit-events', 'view-events', 'publish-events',
            'view-registrations', 'manage-registrations',
            'upload-media', 'manage-media', 'view-media',
            'issue-certificates', 'view-feedback', 'edit-profile'
        ]);

        $participantRole = Role::findByName('participant');
        $participantRole->givePermissionTo([
            'view-events', 'register-for-events', 'cancel-registration',
            'view-media', 'download-certificates', 'submit-feedback', 'edit-profile'
        ]);

        $visitorRole = Role::findByName('visitor');
        $visitorRole->givePermissionTo([
            'view-events', 'view-media'
        ]);
    }
}
