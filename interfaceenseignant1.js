console.log("JS chargé");
function showTab(id, el) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    el.classList.add('active');
}

function openBox() {
    document.getElementById('popup').classList.add('active');
}
function openBox1() {
    document.getElementById('popup1').classList.add('active');
}

function closeBox() {
    document.getElementById('popup').classList.remove('active');
}
function closeBox1() {
    document.getElementById('popup1').classList.remove('active');
}

function verifierCode() {

    const code = document.getElementById('code').value.trim();

    if (!code) {
        showToast('Veuillez entrer un code', 'error');
        return false;
    }

    return true;
}

function addFile(listId, input) {
    const file = input.files[0];
    if (!file) return;

    const list = document.getElementById(listId);
    const placeholder = list.querySelector('.placeholder');
    if (placeholder) placeholder.remove();

    const url = URL.createObjectURL(file);
    const kb = Math.round(file.size / 1024);
    const size = kb > 1000 ? (kb / 1000).toFixed(1) + ' Mo' : kb + ' Ko';
    const today = new Date().toLocaleDateString('fr-FR', { day: 'numeric', month: 'short' });

    const item = document.createElement('div');
    item.className = 'file-item';
    item.innerHTML = `
    <div class="file-badge">PDF</div>
    <div style="flex:1;min-width:0">
      <div class="file-name">${file.name}</div>
      <div class="file-meta">${size} · Ajouté le ${today}</div>
    </div>
    <button class="btn-open" onclick="openPDF('${url}', '${listId}')">Ouvrir</button>
  `;
    list.prepend(item);

    showToast('Fichier importé avec succès !');
    input.value = '';
}

function openPDF(url, listId) {
    const tabId = listId.replace('list-', '');
    const viewerId = 'viewer-' + tabId;
    let viewer = document.getElementById(viewerId);
    if (!viewer) {
        viewer = document.createElement('div');
        viewer.id = viewerId;
        document.getElementById(tabId)?.appendChild(viewer);
    }
    viewer.innerHTML = `
    <div style="margin-top:1rem;border-radius:12px;overflow:hidden;border:1px solid #e8eaed">
      <iframe src="${url}" width="100%" height="500px" style="display:block;border:none"></iframe>
    </div>`;
}

function showToast(msg) {
    const toast = document.getElementById('toast');
    toast.textContent = msg;
    toast.style.display = 'block';
    setTimeout(() => toast.style.display = 'none', 2500);
}

function deconnexion() {
    if (confirm('Voulez-vous vous déconnecter ?')) {
        window.location.href = 'login.html';
    }
}
function uploadPDF() {
    const input = document.getElementById("pdfInput");

    if (!input.files.length) {
        alert("Choisis un PDF");
        return;
    }

    const file = input.files[0];
    const url = URL.createObjectURL(file);

    const list = document.getElementById("listPDF");

    // création card
    const card = document.createElement("div");
    card.className = "pdf-item";

    card.innerHTML = `
        <p><strong>${file.name}</strong></p>
        <button onclick="showPDF('${url}')">Voir</button>
    `;

    list.appendChild(card);

    // affichage direct
    showPDF(url);
}
function showPDF(path, viewerId) {
    document.getElementById(viewerId).innerHTML =
        `<iframe src="${path}" width="100%" height="500px"></iframe>`;
}
function ajouterEtudiant(nom) {
    const tbody = document.getElementById("tbodyEtudiants");

    const row = document.createElement("tr");

    row.innerHTML = `
        <td>${nom}</td>
        <td>
            <input type="number" class="note-input" min="0" max="20" placeholder="0-20">
        </td>
        <td>
            <button class="save-btn" onclick="saveNote(this)">Enregistrer</button>
        </td>
    `;

    tbody.appendChild(row);
}
function saveNote(btn) {
    const input = btn.parentElement.previousElementSibling.querySelector("input");
    const note = input.value;

    if (note === "") {
        alert("Entrer une note");
        return;
    }

    if (note < 0 || note > 20) {
        alert("Note invalide (0-20)");
        return;
    }

    input.style.border = "2px solid green";
    btn.textContent = "✔ Sauvegardé";
}
function sendRemarque() {
    const name = document.getElementById("studentName").value;
    const text = document.getElementById("remarqueText").value;

    if (name === "" || text === "") {
        alert("Remplir tous les champs");
        return;
    }

    const list = document.getElementById("remarqueList");

    const card = document.createElement("div");
    card.className = "remarque-card";

    card.innerHTML = `
        <strong>${name}</strong>
        <p>${text}</p>
        <small>Remarque envoyée</small>
    `;

    list.appendChild(card);

    // reset
    document.getElementById("studentName").value = "";
    document.getElementById("remarqueText").value = "";
}