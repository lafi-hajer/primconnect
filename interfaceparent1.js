/*console.log("JS chargé");
function showTab(id, el) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    el.classList.add('active');
}

function openBox() {
    document.getElementById('popup').classList.add('active');
}

function closeBox() {
    document.getElementById('popup').classList.remove('active');
}
function verifierCode() {
    const code = document.getElementById('code').value.trim();
    if (!code) { showToast('Veuillez entrer un code', 'error'); return; }
    // Logique de vérification du code ici
    showToast('Cours "' + code + '" rejoint avec succès !');
    closeBox();
    document.getElementById('code').value = '';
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
*/
console.log("JS chargé");

// ─── TABS ────────────────────────────────────────────────────────────────────
function showTab(id, el) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    el.classList.add('active');
}

// ─── POPUP CRÉER UN COURS ────────────────────────────────────────────────────
function openBox() {
    document.getElementById('popup').style.display = 'flex';
}
function closeBox() {
    document.getElementById('popup').style.display = 'none';
    document.getElementById('inp-niveau').value = '';
    document.getElementById('inp-code').value = '';
    document.getElementById('inp-niveau').classList.remove('input-err');
    document.getElementById('inp-code').classList.remove('input-err');
    document.getElementById('err-niveau').classList.remove('show');
    document.getElementById('err-code').classList.remove('show');
}

// ─── POPUP REJOINDRE ─────────────────────────────────────────────────────────
function openBox1() {
    document.getElementById('popup1').style.display = 'flex';
}
function closeBox1() {
    document.getElementById('popup1').style.display = 'none';
    document.getElementById('inp-niveau1').value = '';
    document.getElementById('inp-code1').value = '';
    document.getElementById('inp-niveau1').classList.remove('input-err');
    document.getElementById('inp-code1').classList.remove('input-err');
    document.getElementById('err-niveau1').classList.remove('show');
    document.getElementById('err-code1').classList.remove('show');
}

// ─── UPLOAD + APERÇU PDF ─────────────────────────────────────────────────────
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
        <button class="btn-open" type="button"
                onclick="openPDF('${url}', '${listId}')">Ouvrir</button>
    `;
    list.prepend(item);

    showToast('Fichier importé avec succès !');
    input.value = '';
}

// ✅ ERREUR 2 CORRIGÉE — tabMap pour mapper listId → ID réel du tab
function openPDF(url, listId) {
    const tabMap = {
        'list-edt': 'emploi-temps',
        'list-dev': 'emploi-devoirs',
        'list-pdf': 'cours-pdf'
    };

    const tabId = tabMap[listId] || listId;
    const viewerId = 'viewer-' + listId.replace('list-', '');

    let viewer = document.getElementById(viewerId);
    if (!viewer) {
        viewer = document.createElement('div');
        viewer.id = viewerId;
        const tabEl = document.getElementById(tabId);
        if (tabEl) tabEl.appendChild(viewer);
    }

    viewer.innerHTML = `
        <div style="margin-top:1rem;border-radius:12px;
                    overflow:hidden;border:1px solid #e8eaed">
            <iframe src="${url}" width="100%" height="500px"
                    style="display:block;border:none"></iframe>
        </div>`;
}

// ─── NOTES ───────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    const tbody = document.getElementById('notes-tbody');
    const forms = document.querySelectorAll('#notes-forms .note-form');
    if (!tbody || !forms.length) return;

    forms.forEach((form, idx) => {
        const student = form.dataset.student;
        const tr = document.createElement('tr');
        tr.dataset.formIndex = idx;
        tr.innerHTML = `
            <td>${student}</td>
            <td><input type="text" placeholder="Matière" class="inp-matiere"></td>
            <td><input type="text" placeholder="Note"    class="inp-note"></td>
            <td>
                <button type="button" class="save-btn"
                        onclick="submitNoteForm(this)">Valider</button>
            </td>
        `;
        tbody.appendChild(tr);
    });
});

function submitNoteForm(btn) {
    const tr = btn.closest('tr');
    const idx = tr.dataset.formIndex;
    const form = document.querySelectorAll('#notes-forms .note-form')[idx];

    const matiere = tr.querySelector('.inp-matiere').value.trim();
    const note = tr.querySelector('.inp-note').value.trim();

    if (!matiere || !note) {
        alert('Veuillez remplir la matière et la note.');
        return;
    }

    form.querySelector('[name=matiere]').value = matiere;
    form.querySelector('[name=note]').value = note;
    form.submit();
}

// ─── REMARQUES ───────────────────────────────────────────────────────────────
function sendRemarque() {
    const nom = document.getElementById('studentName').value.trim();
    const text = document.getElementById('remarqueText').value.trim();
    if (!nom || !text) { showToast('Remplissez le nom et la remarque.'); return; }

    const list = document.getElementById('remarqueList');
    const card = document.createElement('div');
    card.className = 'remarque-card';
    card.innerHTML = `<strong>${nom}</strong><p>${text}</p>`;
    list.prepend(card);

    document.getElementById('studentName').value = '';
    document.getElementById('remarqueText').value = '';
    showToast('Remarque envoyée !');
}

// ─── TOAST ───────────────────────────────────────────────────────────────────
function showToast(msg) {
    const toast = document.getElementById('toast');
    toast.textContent = msg;
    toast.style.display = 'block';
    setTimeout(() => toast.style.display = 'none', 2500);
}

// ─── DÉCONNEXION ─────────────────────────────────────────────────────────────
function deconnexion() {
    if (confirm('Voulez-vous vous déconnecter ?')) {
        window.location.href = 'login.html';
    }
}