
document.getElementById('ajouter-ligne').addEventListener('click', function() {
  const travauxDiv = document.getElementById('travaux');
  const newLigne = document.createElement('div');
  newLigne.classList.add('ligne-travail');
  newLigne.innerHTML = `
    <input type="text" name="travaux_description[]" placeholder="Description travail" required>
    <input type="number" name="travaux_quantite[]" min="1" value="1" required>
    <input type="number" name="travaux_prix_unitaire[]" step="0.01" min="0" value="0" required>
    <button type="button" class="supprimer-ligne">Supprimer</button>
  `;
  travauxDiv.appendChild(newLigne);

  newLigne.querySelector('.supprimer-ligne').addEventListener('click', function() {
    newLigne.remove();
  });
});
