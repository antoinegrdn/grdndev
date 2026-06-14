<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class PackInstall extends Command
{
    protected $signature = 'pack:install
        {--tenant_name= : Nom de l\'entreprise (Tenant)}
        {--tenant_email= : Email entreprise}
        {--tenant_phone= : Téléphone entreprise}
        {--tenant_city= : Ville}
        {--admin_name= : Nom admin}
        {--admin_email= : Email admin (login)}
        {--admin_password= : Mot de passe admin}
        {--force : Met à jour même si déjà existant}';

    protected $description = 'Initialise le Pack Artisan: crée Tenant + Admin (idempotent).';

    public function handle(): int
    {
        // 1) Récupère les valeurs (options ou questions interactives)
        $tenantName  = $this->option('tenant_name')  ?: $this->ask('Nom de l\'entreprise (tenant_name)');
        $tenantEmail = $this->option('tenant_email') ?: $this->ask('Email entreprise (tenant_email)', null);
        $tenantPhone = $this->option('tenant_phone') ?: $this->ask('Téléphone entreprise (tenant_phone)', null);
        $tenantCity  = $this->option('tenant_city')  ?: $this->ask('Ville (tenant_city)', null);

        $adminName = $this->option('admin_name') ?: $this->ask('Nom admin (admin_name)', 'Admin');
        $adminEmail = $this->option('admin_email') ?: $this->ask('Email admin (admin_email)');
        $adminPassword = $this->option('admin_password') ?: $this->secret('Mot de passe admin (admin_password)');

        if (empty($tenantName) || empty($adminEmail) || empty($adminPassword)) {
            $this->error('tenant_name, admin_email et admin_password sont requis.');
            return self::FAILURE;
        }

        $force = (bool) $this->option('force');

        // 2) Crée ou met à jour le tenant (on utilise tenant_name comme clé par défaut)
        $tenant = Tenant::query()->where('name', $tenantName)->first();

        if ($tenant && !$force) {
            $this->info("Tenant déjà existant: #{$tenant->id} ({$tenant->name}). Utilise --force pour mettre à jour.");
        } else {
            $tenantData = [
                'name' => $tenantName,
                'email' => $tenantEmail,
                'phone' => $tenantPhone,
                'city' => $tenantCity,

                // Valeurs par défaut utiles
                'invoice_prefix' => 'FAC',
                'quote_prefix' => 'DEV',

                // Contenu vitrine par défaut (modifiable dans /settings)
                'hero_title' => 'Artisan de confiance, interventions rapides et travail soigné.',
                'hero_subtitle' => 'Devis clair, délais respectés, accompagnement du début à la fin.',
                'service_area' => $tenantCity ? ($tenantCity.' et alentours') : 'Votre ville et alentours.',
                'theme_primary' => '#0d6efd',
                'theme_secondary' => '#0b5ed7',
                'theme_bg_soft' => '#f6f9ff',
                'services_list' => ['Dépannage / urgence','Installation / rénovation','Entretien & maintenance'],
                'services_detailed' => [
                    ['title' => 'Dépannage', 'desc' => 'Diagnostic, réparation, intervention rapide.'],
                    ['title' => 'Installation', 'desc' => 'Pose, raccordements, mise en service.'],
                    ['title' => 'Rénovation', 'desc' => 'Remise aux normes, remplacement, optimisation.'],
                ],
                'projects_list' => [
                    ['title' => 'Intervention rapide', 'desc' => 'Diagnostic et réparation.'],
                    ['title' => 'Rénovation complète', 'desc' => 'Remplacement et optimisation.'],
                    ['title' => 'Installation', 'desc' => 'Pose et mise en service.'],
                ],
            ];

            $tenant = Tenant::updateOrCreate(
                ['name' => $tenantName],
                $tenantData
            );

            $this->info("Tenant OK: #{$tenant->id} ({$tenant->name})");
        }

        // 3) Crée ou met à jour l’admin
        $user = User::query()->where('email', $adminEmail)->first();

        if ($user && !$force) {
            $this->warn("User admin déjà existant: #{$user->id} ({$user->email}). Utilise --force pour mettre à jour.");
        } else {
            $user = User::updateOrCreate(
                ['email' => $adminEmail],
                [
                    'name' => $adminName,
                    'tenant_id' => $tenant->id,
                    'role' => 'admin',
                    'password' => Hash::make($adminPassword),
                ]
            );

            $this->info("Admin OK: #{$user->id} ({$user->email}) lié au tenant #{$tenant->id}");
        }

        $this->newLine();
        $this->info('Installation terminée.');
        $this->info('Tu peux te connecter puis aller sur /settings pour personnaliser le site vitrine.');
        return self::SUCCESS;
    }
}
