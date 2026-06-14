<?php
declare(strict_types=1);

return [
  'site' => [
    'name' => 'Verdure & Taille',
    'tagline' => 'Jardinier paysagiste — Entretien, taille, création',
    'city' => 'Nice & Alpes-Maritimes',
    'phone' => '06 00 00 00 00',
    'email' => 'contact@verdure-et-taille.test',
  ],
  // En démo portfolio: stockage local (pas d’envoi email).
  'contact' => [
    'storage_dir' => __DIR__ . '/../storage/messages',
  ],
];
