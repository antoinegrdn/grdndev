<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Calculateur Prix Abonnement</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <h1 class="mb-4">💰 Calculateur Prix Abonnement</h1>

    <form id="calcForm" class="row g-3">
      <div class="col-md-4">
        <label for="netWanted" class="form-label">Revenu net souhaité (€)</label>
        <input type="number" class="form-control" id="netWanted" step="0.01" required>
      </div>

      <div class="col-md-4">
        <label for="urssaf" class="form-label">Cotisations URSSAF (%)</label>
        <input type="number" class="form-control" id="urssaf" value="21.1" step="0.1" required>
      </div>

      <div class="col-md-4">
        <label for="stripePercent" class="form-label">Frais Stripe (%)</label>
        <input type="number" class="form-control" id="stripePercent" value="1.4" step="0.1" required>
      </div>

      <div class="col-md-4">
        <label for="stripeFixed" class="form-label">Frais Stripe fixe (€)</label>
        <input type="number" class="form-control" id="stripeFixed" value="0.25" step="0.01" required>
      </div>

      <div class="col-md-4">
        <label for="tva" class="form-label">TVA (%)</label>
        <input type="number" class="form-control" id="tva" value="0" step="1">
        <div class="form-text">Mets 0 si tu es en franchise de TVA.</div>
      </div>

      <div class="col-md-12">
        <button type="submit" class="btn btn-primary">Calculer le prix à facturer</button>
      </div>
    </form>

    <div class="mt-4" id="result" style="display: none;">
      <h4>💸 Prix à facturer :</h4>
      <p><strong id="priceHT"></strong> € HT</p>
      <p><strong id="priceTTC"></strong> € TTC</p>
    </div>
  </div>

  <script>
    document.getElementById("calcForm").addEventListener("submit", function(e) {
      e.preventDefault();

      const netWanted = parseFloat(document.getElementById("netWanted").value);
      const urssaf = parseFloat(document.getElementById("urssaf").value) / 100;
      const stripePercent = parseFloat(document.getElementById("stripePercent").value) / 100;
      const stripeFixed = parseFloat(document.getElementById("stripeFixed").value);
      const tva = parseFloat(document.getElementById("tva").value) / 100;

      const totalRate = 1 - urssaf - stripePercent;
      const priceHT = (netWanted + stripeFixed) / totalRate;
      const priceTTC = priceHT * (1 + tva);

      document.getElementById("priceHT").textContent = priceHT.toFixed(2);
      document.getElementById("priceTTC").textContent = priceTTC.toFixed(2);
      document.getElementById("result").style.display = "block";
    });
  </script>
</body>
</html>
