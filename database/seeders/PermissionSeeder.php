<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Settings permissions
            'manage_settings',
            'edit_settings',

             // Media permissions
            'manage_media',
            'upload_media',
            'delete_media',
            'download_media',
            'manage_folders',

             // Role permissions
            'manage_all_role',
            'manage_own_role',
            'create_role',
            'view_role',
            'edit_role',
            'delete_role',

             // User permissions
            'manage_all_user',
            'manage_own_user',
            'create_user',
            'view_user',
            'edit_user',
            'delete_user',// Invoice permissions
            'manage_all_invoice',
            'manage_own_invoice',
            'view_invoice',
            'create_invoice',
            'edit_invoice',
            'delete_invoice',
            'export_invoice',

            // Project permissions
            'manage_all_projects',
            'manage_own_projects',
            'view_projects',
            'create_projects',
            'edit_projects',
            'delete_projects',
            'export_projects',

            // Task permissions
            'manage_all_tasks',
            'manage_own_tasks',
            'view_tasks',
            'create_tasks',
            'edit_tasks',
            'delete_tasks',
            'assign_tasks',

            // Charts permissions
            'view_charts',

            // Orders permissions
            'manage_all_orders',
            'manage_own_orders',
            'view_orders',
            'create_orders',
            'edit_orders',
            'delete_orders',
            'export_orders',

            // Email permissions
            'manage_all_email',
            'manage_own_email',
            'view_email',
            'create_email',
            'send_email',
            'delete_email',

            // Chat permissions
            'manage_all_chat',
            'manage_own_chat',
            'view_chat',
            'send_message',
            'delete_message',
            'make_call',

            // Blog permissions
            'manage_all_blog',
            'manage_own_blog',
            'view_blog',
            'create_blog',
            'edit_blog',
            'delete_blog',
            'publish_blog',

                    
            // EventCategory permissions
            'manage_all_eventcategory',
            'manage_own_eventcategory',
            'view_eventcategory',
            'create_eventcategory', 
            'edit_eventcategory',
            'delete_eventcategory',
            
                    
            // Event permissions
            'manage_all_event',
            'manage_own_event',
            'view_event',
            'create_event', 
            'edit_event',
            'delete_event',
            
                    
            // Attendee permissions
            'manage_all_attendee',
            'manage_own_attendee',
            'view_attendee',
            'create_attendee', 
            'edit_attendee',
            'delete_attendee',
            
                    
            // Ticket permissions
            'manage_all_ticket',
            'manage_own_ticket',
            'view_ticket',
            'create_ticket', 
            'edit_ticket',
            'delete_ticket',
            
                    
            // Registration permissions
            'manage_all_registration',
            'manage_own_registration',
            'view_registration',
            'create_registration', 
            'edit_registration',
            'delete_registration',
            
                    
            // Payment permissions
            'manage_all_payment',
            'manage_own_payment',
            'view_payment',
            'create_payment', 
            'edit_payment',
            'delete_payment',
            
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
    }
}
