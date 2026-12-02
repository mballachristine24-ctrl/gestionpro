// // Récupérer les liens du menu
// const liens = document.querySelectorAll(".sidebar nav a");

// // Parcourir les liens
// liens.forEach(function(lien) {

//     lien.addEventListener("click", function() {

//         // Retirer la classe active
//         liens.forEach(function(element) {
//             element.classList.remove("active");
//         });

//         // Ajouter la classe active
//         lien.classList.add("active");

//     });

// });
// // GRAPHIQUE CIRCULAIRE DES CONTRATS

// const contractCanvas = document.getElementById("contractChart");

// if (contractCanvas && typeof Chart !== "undefined") {

//     new Chart(contractCanvas, {

//         type: "doughnut",

//         data: {

//             labels: ["CDI", "CDD"],

//             datasets: [{

//                 data: [20, 18],

//                 backgroundColor: [
//                     "#ffc900",
//                     "#777777"
//                 ],

//                 borderWidth: 0,

//                 hoverOffset: 5

//             }]

//         },

//         options: {

//             responsive: true,

//             maintainAspectRatio: false,

//             cutout: "72%",

//             plugins: {

//                 legend: {
//                     display: false
//                 },

//                 tooltip: {
//                     enabled: true
//                 }

//             }

//         }

//     });

// }
// // GRAPHIQUE DE REPARTITION PAR DEPARTEMENT

// const departmentCanvas = document.getElementById("departmentChart");

// if (departmentCanvas && typeof Chart !== "undefined") {

//     new Chart(departmentCanvas, {

//         type: "bar",

//         data: {

//             labels: ["Tech", "Marketing", "Logistique"],

//             datasets: [

//                 {

//                     label: "Hommes",

//                     data: [170, 230, 165],

//                     backgroundColor: "#707070",

//                     borderRadius: 2,

//                     barThickness: 17

//                 },

//                 {

//                     label: "Femmes",

//                     data: [130, 185, 130],

//                     backgroundColor: "#ffc900",

//                     borderRadius: 2,

//                     barThickness: 17

//                 }

//             ]

//         },

//         options: {

//             responsive: true,

//             maintainAspectRatio: false,

//             plugins: {

//                 legend: {
//                     display: false
//                 }

//             },

//             scales: {

//                 y: {

//                     beginAtZero: true,

//                     max: 250,

//                     ticks: {

//                         stepSize: 50,

//                         font: {
//                             size: 9
//                         }

//                     },

//                     grid: {
//                         color: "#e5e5e5"
//                     }

//                 },

//                 x: {

//                     ticks: {

//                         font: {
//                             size: 10,
//                             weight: "bold"
//                         }

//                     },

//                     grid: {
//                         display: false
//                     }

//                 }

//             }

//         }

//     });

// }
// // GRAPHIQUE DE PRESENCE ET ABSENCE

// const attendanceCanvas = document.getElementById("attendanceChart");

// if (attendanceCanvas && typeof Chart !== "undefined") {

//     new Chart(attendanceCanvas, {

//         type: "bar",

//         data: {

//             labels: [
//                 "Janvier",
//                 "Février",
//                 "Mars",
//                 "Avril",
//                 "Mai"
//             ],

//             datasets: [

//                 {

//                     label: "Présence",

//                     data: [72, 68, 95, 65, 85],

//                     backgroundColor: "#707070",

//                     borderRadius: 2,

//                     barThickness: 10

//                 },

//                 {

//                     label: "Absence",

//                     data: [85, 48, 78, 85, 40],

//                     backgroundColor: "#ffc900",

//                     borderRadius: 2,

//                     barThickness: 10

//                 }

//             ]

//         },

//         options: {

//             responsive: true,

//             maintainAspectRatio: false,

//             plugins: {

//                 legend: {
//                     display: false
//                 }

//             },

//             scales: {

//                 y: {

//                     beginAtZero: true,

//                     max: 100,

//                     ticks: {

//                         stepSize: 25,

//                         font: {
//                             size: 9
//                         }

//                     },

//                     grid: {
//                         color: "#e5e5e5"
//                     }

//                 },

//                 x: {

//                     ticks: {

//                         font: {
//                             size: 9,
//                             weight: "bold"
//                         }

//                     },

//                     grid: {
//                         display: false
//                     }

//                 }

//             }

//         }

//     });

// }
// let employes = [
//     { id: 1, nom: "Jorge duroy", poste: "Comptable", departement: "IT", contrat: "CDD", statut: "Actif", avatar: "https://pravatar.cc" },
//     { id: 2, nom: "Jorge duroy", poste: "Développeur", departement: "RH", contrat: "CDI", statut: "Inactif", avatar: null },
//     { id: 3, nom: "Jorge duroy", poste: "Technicien", departement: "Design", contrat: "CDD", statut: "Actif", avatar: null },
//     { id: 4, nom: "Jorge duroy", poste: "juriste", departement: "Marketing", contrat: "CDD", statut: "Actif", avatar: "https://pravatar.cc" },
//     { id: 5, nom: "Jorge duroy", poste: "secretaire", departement: "Logistique", contrat: "Stagiaire", statut: "Actif", avatar: "https://pravatar.cc" },
//     { id: 6, nom: "Jorge duroy", poste: "commerciale", departement: "Transport", contrat: "CDD", statut: "Actif", avatar: "https://pravatar.cc" }
// ];

// const tableBody = document.getElementById("tableBody");
// const searchInput = document.getElementById("searchInput");
// const deptFilter = document.getElementById("deptFilter");

// // Fonction pour afficher le tableau
// function afficherEmployes(liste) {
//     tableBody.innerHTML = "";

//     liste.forEach(emp => {
//         // Gestion de l'avatar (image ou icône par défaut)
//         const avatarHTML = emp.avatar 
//             ? `<img src="${emp.avatar}" alt="avatar" class="avatar">`
//             : `<div class="avatar"><i class="fa-regular fa-user"></i></div>`;

//         const tr = document.createElement("tr");
//         tr.innerHTML = `
//             <td>
//                 <div class="employee-cell">
//                     ${avatarHTML}
//                     <span>${emp.nom}</span>
//                 </div>
//             </td>
//             <td>${emp.poste}</td>
//             <td>${emp.departement}</td>
//             <td>${emp.contrat}</td>
//             <td><span class="badge">${emp.statut}</span></td>
//             <td>
//                 <div class="action-icons">
//                     <i class="fa-regular fa-eye" title="Voir" onclick="voirEmploye(${emp.id})"></i>
//                     <i class="fa-solid fa-pencil" title="Modifier" onclick="modifierEmploye(${emp.id})"></i>
//                     <i class="fa-regular fa-trash-can" title="Supprimer" onclick="supprimerEmploye(${emp.id})"></i>
//                 </div>
//             </td>
//         `;
//         tableBody.appendChild(tr);
//     });
// }

// // Fonction de filtrage combinée (Recherche + Département)
// function filtrerDonnees() {
//     const texteRecherche = searchInput.value.toLowerCase();
//     const deptSelectionne = deptFilter.value;

//     const resultat = employes.filter(emp => {
//         const matchTexte = emp.nom.toLowerCase().includes(texteRecherche) || 
//                            emp.poste.toLowerCase().includes(texteRecherche) ||
//                            emp.contrat.toLowerCase().includes(texteRecherche);
//         const matchDept = deptSelectionne === "" || emp.departement === deptSelectionne;

//         return matchTexte && matchDept;
//     });

//     afficherEmployes(resultat);
// }

// // Écouteurs d'événements pour les filtres
// searchInput.addEventListener("input", filtrerDonnees);
// deptFilter.addEventListener("change", filtrerDonnees);

// // Actions des boutons
// function supprimerEmploye(id) {
//     if (confirm("Voulez-vous vraiment supprimer cet employé ?")) {
//         employes = employes.filter(emp => emp.id !== id);
//         filtrerDonnees();
//     }
// }

// function voirEmploye(id) {
//     const emp = employes.find(e => e.id === id);
//     alert(`Détails : ${emp.nom} - ${emp.poste} (${emp.departement})`);
// }

// function modifierEmploye(id) {
//     alert(`Ouverture du formulaire de modification pour l'ID : ${id}`);
// }

// function ajouterEmploye() {
//     const nom = prompt("Nom et prénom de l'employé :");
//     if (!nom) return;
//     const poste = prompt("Poste :", "Développeur");
//     const departement = prompt("Département (IT, RH, Design, Marketing...) :", "IT");

//     employes.push({
//         id: Date.now(),
//         nom: nom,
//         poste: poste || "Non défini",
//         departement: departement || "IT",
//         contrat: "CDI",
//         statut: "Actif",
//         avatar: null
//     });

//     filtrerDonnees();
// }



// document.addEventListener("DOMContentLoaded", function () {
//     const tabs = document.querySelectorAll(".tab-link");
//     const cards = document.querySelectorAll(".info-box");

//     // Active la première carte par défaut au chargement
//     if (cards.length > 0) {
//         cards[0].classList.add("highlighted");
//     }

//     tabs.forEach(tab => {
//         tab.addEventListener("click", function (e) {
//             e.preventDefault();

//             // 1. Met à jour l'onglet actif en haut
//             tabs.forEach(t => t.classList.remove("active"));
//             this.classList.add("active");

//             // 2. Récupère l'ID de la carte cible (ex: "infos", "contrat", "conges", "paie")
//             const targetId = this.getAttribute("href").substring(1);

//             // 3. Met en évidence la carte choisie et retire le contour des autres
//             cards.forEach(card => {
//                 if (card.id === targetId) {
//                     card.classList.add("highlighted");
//                     card.scrollIntoView({ behavior: "smooth", block: "nearest" });
//                 } else {
//                     card.classList.remove("highlighted");
//                 }
//             });
//         });
//     });
// });

// let fichesPaie = [];

// const paieModal = document.getElementById("paieModal");
// const addPaieForm = document.getElementById("addPaieForm");
// const paieTableBody = document.getElementById("paieTableBody");

// const paiePhotoInput = document.getElementById("paiePhoto");
// const paiePhotoPreview = document.getElementById("paiePhotoPreview");
// const paieAvatarPlaceholder = document.getElementById("paieAvatarPlaceholder");

// let paieImageBase64 = null;

// // Ouvrir et fermer la modale
// function ouvrirModalPaie() {
//     paieModal.style.display = "flex";
// }

// function fermerModalPaie() {
//     paieModal.style.display = "none";
//     addPaieForm.reset();
//     paiePhotoPreview.style.display = "none";
//     paiePhotoPreview.src = "";
//     paieAvatarPlaceholder.style.display = "flex";
//     paieImageBase64 = null;
// }

// window.addEventListener("click", function(event) {
//     if (event.target === paieModal) {
//         fermerModalPaie();
//     }
// });

// // Aperçu de la photo
// paiePhotoInput.addEventListener("change", function() {
//     const file = this.files[0];
//     if (file) {
//         const reader = new FileReader();
//         reader.onload = function(e) {
//             paieImageBase64 = e.target.result;
//             paiePhotoPreview.src = paieImageBase64;
//             paiePhotoPreview.style.display = "block";
//             paieAvatarPlaceholder.style.display = "none";
//         };
//         reader.readAsDataURL(file);
//     }
// });

// // Afficher les lignes dans le tableau
// function afficherPaies() {
//     paieTableBody.innerHTML = "";

//     fichesPaie.forEach(paie => {
//         const avatarHTML = paie.avatar
//             ? `<img src="${paie.avatar}" alt="avatar" class="avatar">`
//             : `<div class="avatar"><i class="fa-regular fa-user"></i></div>`;

//         const badgeClass = paie.statut === "En attente" ? "badge-attente" : "badge-paye";
//         const affichageAbsences = paie.absences > 0 ? `${paie.absences} FCFA` : "-";

//         const tr = document.createElement("tr");
//         tr.innerHTML = `
//             <td>
//                 <div class="employee-cell">
//                     ${avatarHTML}
//                     <span class="cell-underline">${paie.employe}</span>
//                 </div>
//             </td>
//             <td><span class="cell-underline">${paie.salaire} FCFA</span></td>
//             <td class="text-center"><span class="cell-underline">${paie.primes} FCFA</span></td>
//             <td class="text-center"><span class="cell-underline">${affichageAbsences}</span></td>
//             <td class="text-center"><span class="cell-underline">${paie.net} FCFA</span></td>
//             <td class="text-center"><span class="${badgeClass}">${paie.statut}</span></td>
//             <td class="text-center">
//                 <div class="action-icons justify-center">
//                     <i class="fa-regular fa-eye" title="Voir le bulletin" onclick="voirPaie(${paie.id})"></i>
//                     <i class="fa-solid fa-pencil" title="Modifier"></i>
//                     <i class="fa-regular fa-trash-can" title="Supprimer" onclick="supprimerPaie(${paie.id})"></i>
//                 </div>
//             </td>
//         `;
//         paieTableBody.appendChild(tr);
//     });
// }

// // Soumission du formulaire
// addPaieForm.addEventListener("submit", function(e) {
//     e.preventDefault();

//     const salaireBase = parseFloat(document.getElementById("paieSalaire").value) || 0;
//     const primes = parseFloat(document.getElementById("paiePrimes").value) || 0;
//     const retenueAbsences = parseFloat(document.getElementById("paieAbsences").value) || 0;

//     // Calcul automatique du Net à payer
//     const netAPayer = salaireBase + primes - retenueAbsences;

//     const nouvellePaie = {
//         id: Date.now(),
//         employe: document.getElementById("paieEmploye").value,
//         salaire: salaireBase,
//         primes: primes,
//         absences: retenueAbsences,
//         net: netAPayer > 0 ? netAPayer : 0,
//         statut: document.getElementById("paieStatut").value,
//         avatar: paieImageBase64
//     };

//     fichesPaie.unshift(nouvellePaie);
//     afficherPaies();
//     fermerModalPaie();
// });

// // Actions
// function supprimerPaie(id) {
//     if (confirm("Voulez-vous vraiment supprimer cette fiche de paie ?")) {
//         fichesPaie = fichesPaie.filter(p => p.id !== id);
//         afficherPaies();
//     }
// }

// function voirPaie(id) {
//     const p = fichesPaie.find(item => item.id === id);
//     alert(`Bulletin de ${p.employe} :\nSalaire de base : ${p.salaire} FCFA\nPrimes : ${p.primes} FCFA\nNet à payer : ${p.net} FCFA (${p.statut})`);
// }


// // Données pré-remplies affichées dès l'ouverture de la page
// let conges = [
//     { id: 1, employe: "Jorge Duroy", type: "CP", debut: "01/07/2026", fin: "15/07/2026", duree: "15", statut: "Approuvé", avatar: null },
//     { id: 2, employe: "Suzanne Dupont", type: "Maladie", debut: "10/08/2026", fin: "14/08/2026", duree: "05", statut: "En attente", avatar: null },
//     { id: 3, employe: "Solano Sterling", type: "RTT", debut: "03/09/2026", fin: "05/09/2026", duree: "03", statut: "Approuvé", avatar: null },
//     { id: 4, employe: "Marc Kamga", type: "Sans solde", debut: "20/10/2026", fin: "25/10/2026", duree: "06", statut: "Refusé", avatar: null }
// ];

// const congeModal = document.getElementById("congeModal");
// const addCongeForm = document.getElementById("addCongeForm");
// const congesTableBody = document.getElementById("congesTableBody");
// const congePhotoInput = document.getElementById("congePhoto");
// const congePhotoPreview = document.getElementById("congePhotoPreview");
// const congeAvatarPlaceholder = document.getElementById("congeAvatarPlaceholder");

// let congeImageBase64 = null;

// function ouvrirModalConge() {
//     congeModal.style.display = "flex";
// }

// function fermerModalConge() {
//     congeModal.style.display = "none";
//     addCongeForm.reset();
//     congePhotoPreview.style.display = "none";
//     congePhotoPreview.src = "";
//     congeAvatarPlaceholder.style.display = "flex";
//     congeImageBase64 = null;
// }

// window.addEventListener("click", function(event) {
//     if (event.target === congeModal) fermerModalConge();
// });

// congePhotoInput.addEventListener("change", function() {
//     const file = this.files[0];
//     if (file) {
//         const reader = new FileReader();
//         reader.onload = function(e) {
//             congeImageBase64 = e.target.result;
//             congePhotoPreview.src = congeImageBase64;
//             congePhotoPreview.style.display = "block";
//             congeAvatarPlaceholder.style.display = "none";
//         };
//         reader.readAsDataURL(file);
//     }
// });

// function formaterDateFR(dateStr) {
//     const [annee, mois, jour] = dateStr.split("-");
//     return `${jour}/${mois}/${annee}`;
// }

// function calculerDureeJours(debutStr, finStr) {
//     const debut = new Date(debutStr);
//     const fin = new Date(finStr);
//     const diffJours = Math.ceil((fin - debut) / (1000 * 60 * 60 * 24)) + 1;
//     const joursValides = diffJours > 0 ? diffJours : 1;
//     return joursValides < 10 ? `0${joursValides}` : `${joursValides}`;
// }

// function afficherConges() {
//     congesTableBody.innerHTML = "";

//     conges.forEach(conge => {
//         const avatarHTML = conge.avatar
//             ? `<img src="${conge.avatar}" alt="avatar" class="avatar">`
//             : `<div class="avatar"><i class="fa-regular fa-user"></i></div>`;

//         const tr = document.createElement("tr");
//         tr.innerHTML = `
//             <td>
//                 <div class="employee-cell">
//                     ${avatarHTML}
//                     <span>${conge.employe}</span>
//                 </div>
//             </td>
//             <td class="text-center">${conge.type}</td>
//             <td class="text-center">${conge.debut}</td>
//             <td class="text-center">${conge.fin}</td>
//             <td class="text-center">${conge.duree}</td>
//             <td class="text-center"><span class="badge-status">${conge.statut}</span></td>
//             <td class="text-center">
//                 <div class="action-icons justify-center">
//                     <i class="fa-regular fa-eye" title="Voir" onclick="voirConge(${conge.id})"></i>
//                     <i class="fa-solid fa-pencil" title="Modifier"></i>
//                     <i class="fa-regular fa-trash-can" title="Supprimer" onclick="supprimerConge(${conge.id})"></i>
//                 </div>
//             </td>
//         `;
//         congesTableBody.appendChild(tr);
//     });
// }

// addCongeForm.addEventListener("submit", function(e) {
//     e.preventDefault();

//     const debutBrut = document.getElementById("congeDebut").value;
//     const finBrut = document.getElementById("congeFin").value;

//     conges.unshift({
//         id: Date.now(),
//         employe: document.getElementById("congeEmploye").value,
//         type: document.getElementById("congeType").value,
//         debut: formaterDateFR(debutBrut),
//         fin: formaterDateFR(finBrut),
//         duree: calculerDureeJours(debutBrut, finBrut),
//         statut: document.getElementById("congeStatut").value,
//         avatar: congeImageBase64
//     });

//     afficherConges();
//     fermerModalConge();
// });

// function supprimerConge(id) {
//     if (confirm("Voulez-vous vraiment supprimer cette demande de congé ?")) {
//         conges = conges.filter(c => c.id !== id);
//         afficherConges();
//     }
// }

// function voirConge(id) {
//     const c = conges.find(item => item.id === id);
//     alert(`Congé (${c.type}) de ${c.employe} : du ${c.debut} au ${c.fin} (${c.duree} jours) - Statut : ${c.statut}`);
// }

// // Affichage initial au chargement de la page
// afficherConges();

    // =======================================================
    // RECHERCHE EN DIRECT & FILTRE PAR DÉPARTEMENT (EMPLOYÉS)
    // =======================================================
    const searchInputEmp = document.getElementById("searchInput");
    const deptFilterEmp = document.getElementById("deptFilter");

    function filtrerTableauEmployes() {
        const texteRecherche = searchInputEmp.value.toLowerCase().trim();
        const departementChoisi = deptFilterEmp.value.toLowerCase().trim();
        const lignes = employesTableBody.querySelectorAll("tr");

        lignes.forEach(ligne => {
            const cellules = ligne.querySelectorAll("td");
            if (cellules.length === 0) return;

            const contenuGlobal = ligne.textContent.toLowerCase();
            const departementLigne = cellules[2].textContent.toLowerCase().trim();

            const matchRecherche = contenuGlobal.includes(texteRecherche);
            const matchDepartement = departementChoisi === "" || departementLigne === departementChoisi;

            ligne.style.display = (matchRecherche && matchDepartement) ? "" : "none";
        });
    }

    if (searchInputEmp) {
        searchInputEmp.addEventListener("input", filtrerTableauEmployes);
    }

    if (deptFilterEmp) {
        deptFilterEmp.addEventListener("change", filtrerTableauEmployes);
    }

