<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<title>Facture</title>
<style>
  @page {
    size: A4;
    margin: 20mm;
  }
  body {
    font-family: 'Arial', sans-serif;
    font-size: 14px;
    color: #333;
    margin: 0;
    padding: 0;
  }
  .container {
    width: 210mm;
    min-height: 297mm;
    padding: 20mm;
    box-sizing: border-box;
    background: #fff;
  }
  header {
    border-bottom: 2px solid #00539C;
    padding-bottom: 10px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
  }
  .company-info {
    max-width: 60%;
  }
  .company-info h1 {
    margin: 0;
    color: #00539C;
    font-size: 24px;
  }
  .company-info p {
    margin: 2px 0;
    font-size: 12px;
  }
  .logo {
    max-width: 150px;
    height: auto;
  }
  section.client-info, section.invoice-info {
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
        <p>Téléphone : 06 12 34 56 78</p>
        <p>Email : contact@monautoentreprise.com</p>
        <p>SIRET : 123 456 789 00010</p>
      </div>
    </header>

    <section class="client-info">
      <h2>Client</h2>
      <p><strong>Nom :</strong> Jean Dupont</p>
      <p><strong>Adresse :</strong> 45 Avenue des Champs, 75000 Paris</p>
      <p><strong>Téléphone :</strong> 06 87 65 43 21</p>
      <p><strong>Email :</strong> jean.dupont@mail.com</p>
    </section>

    <section class="invoice-info">
      <h2>Facture N° : 2025-0001</h2>
      <p><strong>Date de facturation :</strong> 16-07-2025</p>
      <p><strong>Date d’échéance :</strong> 30-07-2025</p>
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
        <tr>
          <td>Développement site web</td>
          <td>10</td>
          <td class="text-right">50,00</td>
          <td class="text-right">500,00</td>
        </tr>
        <tr>
          <td>Maintenance</td>
          <td>5</td>
          <td class="text-right">30,00</td>
          <td class="text-right">150,00</td>
        </tr>
        <tr class="total-row">
          <td colspan="3" class="text-right">Montant HT</td>
          <td class="text-right">650,00</td>
        </tr>
        <tr class="total-row">
          <td colspan="3" class="text-right">TVA (20%)</td>
          <td class="text-right">130,00</td>
        </tr>
        <tr class="total-row">
          <td colspan="3" class="text-right">Total TTC</td>
          <td class="text-right">780,00</td>
        </tr>
      </tbody>
    </table>

    <footer>
      <p>Merci pour votre confiance !</p>
      <p>Conditions de paiement : Paiement sous 15 jours</p>
      <p>Mon Auto-Entreprise - 123 Rue de l'Entreprise - 06000 Nice - SIRET 123 456 789 00010</p>
    </footer>
  </div>
</body>
</html>
