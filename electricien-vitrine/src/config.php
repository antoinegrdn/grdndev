<?php
declare(strict_types=1);

return [
  'site' => [
    'name' => 'ÉlecPro Côte d’Azur',
    'phone' => '06 00 00 00 00',
    'email_to' => 'contact@tondomaine.fr',
    'city' => 'Cagnes-sur-Mer',
    'service_area' => 'Cagnes-sur-Mer, Nice, Antibes, Villeneuve-Loubet',
    'siret' => '000 000 000 00000',
    'address' => 'Cagnes-sur-Mer (sur demande)',
  ],
  'security' => [
    'csrf_key' => 'CHANGE-ME-TO-A-LONG-RANDOM-STRING',
  ],
  'mail' => [
    'dry_run' => false,
    'from_email' => 'no-reply@tondomaine.fr',


    'smtp_enabled' => false,
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => 587,
    'smtp_username' => 'tonmail@gmail.com',
    'smtp_password' => 'APP_PASSWORD',
    'smtp_secure' => 'tls',
  ],

  'paths' => [
    'base_url' => '/electricien-vitrine/public',
  ],

];

