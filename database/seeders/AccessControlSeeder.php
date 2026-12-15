<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AccessControlSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $resourceNames = [
            'page',
            'home_section',
            'practice_area',
            'lawyer',
            'case_study',
            'insight',
            'category',
            'tag',
            'client',
            'testimonial',
            'award',
            'booking',
            'availability_rule',
            'availability_exception',
            'consultation',
            'job',
            'job_application',
            'contact_message',
            'office',
            'navigation_item',
            'newsletter_subscriber',
            'media',
            'site_setting',
            'accessibility_setting',
            'seo_metadata',
            'redirect',
            'content_revision',
            'user',
            'legal_document',
            'regulatory_update',
            'clinic_category',
            'clinic_question',
            'event',
            'course',
            'analysis_series',
        ];

        $prefixes = [
            'view',
            'view_any',
            'create',
            'update',
            'delete',
            'delete_any',
            'restore',
            'restore_any',
        ];

        $permissionsByResource = [];

        foreach ($resourceNames as $resourceName) {
            foreach ($prefixes as $prefix) {
                $permissionName = "{$prefix}_{$resourceName}";
                $permissionsByResource[$resourceName][$prefix] = Permission::findOrCreate($permissionName, 'web');
            }
        }

        $customPermissionNames = [
            'publish_page',
            'publish_practice_area',
            'publish_lawyer',
            'publish_case_study',
            'publish_insight',
            'publish_job',
            'update_own_insight',
            'export_booking',
            'export_consultation',
            'export_contact_message',
            'export_job_application',
            'export_newsletter_subscriber',
        ];

        foreach ($customPermissionNames as $permissionName) {
            Permission::findOrCreate($permissionName, 'web');
        }

        $allPermissions = Permission::query()->where('guard_name', 'web')->get();
        $roles = [];

        foreach ([
            'Super Admin',
            'Editor',
            'Penulis',
            'HR',
            'Resepsionis / Legal Admin',
        ] as $roleName) {
            $roles[$roleName] = Role::findOrCreate($roleName, 'web');
        }

        $roles['Super Admin']->syncPermissions($allPermissions);

        $editorResources = [
            'page',
            'home_section',
            'practice_area',
            'lawyer',
            'case_study',
            'insight',
            'category',
            'tag',
            'client',
            'testimonial',
            'award',
            'office',
            'navigation_item',
            'media',
            'site_setting',
            'accessibility_setting',
            'seo_metadata',
            'redirect',
            'content_revision',
            'legal_document',
            'regulatory_update',
            'clinic_category',
            'clinic_question',
            'event',
            'course',
            'analysis_series',
        ];
        $editorPermissions = $this->permissionsForResources($permissionsByResource, $editorResources);
        $editorPermissions = array_merge($editorPermissions, [
            'publish_page',
            'publish_practice_area',
            'publish_lawyer',
            'publish_case_study',
            'publish_insight',
            'export_newsletter_subscriber',
            $permissionsByResource['newsletter_subscriber']['view'],
            $permissionsByResource['newsletter_subscriber']['view_any'],
            $permissionsByResource['newsletter_subscriber']['update'],
        ]);
        $roles['Editor']->syncPermissions($editorPermissions);

        $roles['Penulis']->syncPermissions([
            $permissionsByResource['insight']['view'],
            $permissionsByResource['insight']['view_any'],
            $permissionsByResource['insight']['create'],
            'update_own_insight',
            $permissionsByResource['category']['view'],
            $permissionsByResource['category']['view_any'],
            $permissionsByResource['tag']['view'],
            $permissionsByResource['tag']['view_any'],
        ]);

        $roles['HR']->syncPermissions(array_merge(
            $this->permissionsForResources($permissionsByResource, ['job', 'job_application']),
            ['publish_job', 'export_job_application'],
        ));

        $roles['Resepsionis / Legal Admin']->syncPermissions(array_merge(
            $this->permissionsForResources($permissionsByResource, [
                'booking',
                'availability_rule',
                'availability_exception',
                'consultation',
                'contact_message',
            ]),
            ['export_booking', 'export_consultation', 'export_contact_message'],
        ));

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * @param  array<string, array<string, Permission>>  $permissionsByResource
     * @param  list<string>  $resourceNames
     * @return list<Permission>
     */
    private function permissionsForResources(array $permissionsByResource, array $resourceNames): array
    {
        $permissions = [];

        foreach ($resourceNames as $resourceName) {
            foreach ($permissionsByResource[$resourceName] as $permission) {
                $permissions[] = $permission;
            }
        }

        return $permissions;
    }
}
