const API_URL = 'http://127.0.0.1:8000/api/livres';
const HEADERS = { 'Accept': 'application/json', 'Content-Type': 'application/json' };

const corps = document.getElementById('corpsTableau');
const form = document.getElementById('formLivre');
const alerte = document.getElementById('alerte');

function afficherMessage(texte, type = 'success') {
  alerte.innerHTML = `<div class="alert alert-${type}">${texte}</div>`;
  setTimeout(() => alerte.innerHTML = '', 4000);
}

function afficherErreursValidation(data) {
  const details = Object.values(data.errors || {}).flat().join('<br>');
  afficherMessage(details || data.message || 'Erreur inconnue', 'danger');
}

async function chargerLivres() {
  try {
    const res = await fetch(API_URL, { headers: HEADERS });
    const json = await res.json();
    corps.innerHTML = '';
    json.data.forEach(l => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${l.id}</td><td></td><td></td><td>${l.prix}</td><td>${l.quantite}</td>
        <td>
          <button class="btn btn-sm btn-warning me-1">Modifier</button>
          <button class="btn btn-sm btn-danger">Supprimer</button>
        </td>`;
      tr.children[1].textContent = l.titre;   // textContent : évite l'injection HTML
      tr.children[2].textContent = l.auteur;
      const [btnMod, btnSup] = tr.querySelectorAll('button');
      btnMod.addEventListener('click', () => preparerModification(l));
      btnSup.addEventListener('click', () => supprimerLivre(l.id));
      corps.appendChild(tr);
    });
  } catch (e) {
    afficherMessage('Impossible de joindre le serveur.', 'danger');
  }
}

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const id = document.getElementById('livreId').value;
  const body = {
    titre: document.getElementById('titre').value.trim(),
    auteur: document.getElementById('auteur').value.trim(),
    prix: document.getElementById('prix').value,
    quantite: document.getElementById('quantite').value
  };
  const url = id ? `${API_URL}/${id}` : API_URL;
  const method = id ? 'PUT' : 'POST';

  try {
    const res = await fetch(url, { method, headers: HEADERS, body: JSON.stringify(body) });
    const data = await res.json();
    if (res.ok) {
      afficherMessage(id ? 'Livre modifié.' : 'Livre ajouté.');
      reinitialiserFormulaire();
      chargerLivres();
    } else if (res.status === 422) {
      afficherErreursValidation(data);
    } else {
      afficherMessage(data.message || 'Erreur.', 'danger');
    }
  } catch (err) {
    afficherMessage('Erreur réseau.', 'danger');
  }
});

function preparerModification(l) {
  document.getElementById('livreId').value = l.id;
  document.getElementById('titre').value = l.titre;
  document.getElementById('auteur').value = l.auteur;
  document.getElementById('prix').value = l.prix;
  document.getElementById('quantite').value = l.quantite;
  document.getElementById('btnSubmit').textContent = 'Enregistrer';
  document.getElementById('btnAnnuler').classList.remove('d-none');
}

function reinitialiserFormulaire() {
  form.reset();
  document.getElementById('livreId').value = '';
  document.getElementById('btnSubmit').textContent = 'Ajouter';
  document.getElementById('btnAnnuler').classList.add('d-none');
}
document.getElementById('btnAnnuler').addEventListener('click', reinitialiserFormulaire);

async function supprimerLivre(id) {
  if (!confirm('Voulez-vous vraiment supprimer ce livre ?')) return;
  try {
    const res = await fetch(`${API_URL}/${id}`, { method: 'DELETE', headers: HEADERS });
    if (res.status === 204) {
      afficherMessage('Livre supprimé.');
      chargerLivres();
    } else {
      const data = await res.json();
      afficherMessage(data.message || 'Erreur.', 'danger');
    }
  } catch (err) {
    afficherMessage('Erreur réseau.', 'danger');
  }
}

chargerLivres();