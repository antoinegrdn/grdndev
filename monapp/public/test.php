<?php $mail->Body = <<<EOD
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<title>Facture</title>
<style>
  body {
    font-family: Arial, sans-serif;
    font-size: 14px;
    color: #333;
  }
  .container {
    width: 100%;
    background: #fff;
    padding: 20px;
    box-sizing: border-box;
  }
  header {
    border-bottom: 2px solid #00539C;
    padding-bottom: 10px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
  }
  .company-info h1 {
    margin: 0;
    color: #00539C;
    font-size: 24px;
  }
  section {
    margin-bottom: 20px;
  }
  h2 {
    color: #00539C;
    font-size: 18px;
    border-bottom: 1px solid #ddd;
    padding-bottom: 5px;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
  }
  th, td {
    border: 1px solid #ddd;
    padding: 8px 10px;
    text-align: left;
  }
  th {
    background-color: #f1f5fb;
  }
  .text-right {
    text-align: right;
  }
  .total-row {
    font-weight: bold;
    background-color: #e8f0fe;
  }
  footer {
    margin-top: 50px;
    font-size: 12px;
    color: #666;
    text-align: center;
    border-top: 1px solid #ddd;
    padding-top: 10px;
  }
</style>
</head>
<body>
  <div class="container">
    <header>
      <div class="company-info">
        <h1>Mon Auto-Entreprise</h1>
        <p>123 Rue de l'Entreprise</p>
        <p>06000 Nice, France</p>
        <p>Téléphone : {$telephone}</p>
        <p>Email : {$email}</p>
        <p>SIRET : 123 456 789 00010</p>
      </div>
    </header>

    <section>
      <h2>Client</h2>
      <p><strong>Nom :</strong> {$client_prenom} {$client_nom}</p>
      <p><strong>Email :</strong> {$email_client}</p>
    </section>

    <section>
      <h2>Facture N° : {$facture_id}</h2>
      <p><strong>Date de facturation :</strong> {$date_facture_formatee}</p>
      <p><strong>Date d’échéance :</strong> {$date_echeance_formatee}</p>
    </section>

    <table>
      <thead>
        <tr>
          <th>Description</th>
          <th>Quantité</th>
          <th>Prix Unitaire (€)</th>
          <th>Total (€)</th>
        </tr>
      </thead>
      <tbody>
EOD;

// Boucle des items dans le HTML
foreach ($items as $item) {
    $desc = htmlspecialchars(trim($item['description'] ?? ''));
    $qty = floatval($item['quantite'] ?? 0);
    $prix = floatval($item['prix'] ?? 0);
    $total = $qty * $prix;

    if (!empty($desc) && $qty > 0) {
        $mail->Body .= <<<EOD
        <tr>
          <td>{$desc}</td>
          <td>{$qty}</td>
          <td class="text-right">{$prix}</td>
          <td class="text-right">{$total}</td>
        </tr>
EOD;
    }
}

// Montants totaux
$mail->Body .= <<<EOD
        <tr class="total-row">
          <td colspan="3" class="text-right">Montant HT</td>
          <td class="text-right">{$montantHT}</td>
        </tr>
        <tr class="total-row">
          <td colspan="3" class="text-right">TVA ({$taux_tva}%)</td>
          <td class="text-right">{$montantTVA}</td>
        </tr>
        <tr class="total-row">
          <td colspan="3" class="text-right">Total TTC</td>
          <td class="text-right">{$montant}</td>
        </tr>
      </tbody>
    </table>

    <p><strong>Status :</strong> {$status}</p>

    <footer>
      <p>Merci pour votre confiance !</p>
      <p>Conditions de paiement : Paiement sous 15 jours</p>
      <p>Mon Auto-Entreprise - 123 Rue de l'Entreprise - 06000 Nice - SIRET 123 456 789 00010</p>
    </footer>
  </div>
</body>
</html>
EOD;
?>