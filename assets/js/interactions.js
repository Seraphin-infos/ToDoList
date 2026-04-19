
// Image profil
const imgProfil = document.querySelector('.img-profil');
const nomProfil = document.querySelector('.nom-profil');

imgProfil.innerHTML = nomProfil.innerHTML[0];


// gestion d'actif aside
// refa misy click
const btnAside = document.querySelectorAll(".btn-aside");
btnAside.forEach((btn, index) => {
    
    btn.addEventListener("click", () => {
        btnAside.forEach((b) => {
            b.classList.remove("active-aside");
        });
        btn.classList.add("active-aside");
        
        // mitahiry ilay index
        localStorage.setItem("activeAside", index);
    });
});


// rehefa miverina ny page
const activeIndex = localStorage.getItem("activeAside");

if (activeIndex !== null) {
    btnAside.forEach((b) => {
        b.classList.remove("active-aside");
    });
    btnAside[activeIndex].classList.add("active-aside");
    
};

// clique aside
const gestionUser = document.querySelector('.gestion-user');
const gestionTache = document.querySelector('.gestion-tache');
const containerUtilisateur = document.querySelector('.container-utilisateurs');
const containerTaches = document.querySelector('.container-taches');

gestionUser.addEventListener('click',() => {
    containerUtilisateur.style.display = "inherit";
    containerTaches.style.display = "none";
});

gestionTache.addEventListener('click',() => {
    containerUtilisateur.style.display = "none";
    containerTaches.style.display = "inherit";
});

if (activeIndex === "0") {
    containerUtilisateur.style.display = "none";
    containerTaches.style.display = "inherit";
} else if (activeIndex === "1") {
    containerUtilisateur.style.display = "inherit";
    containerTaches.style.display = "none";
}

const aside = document.querySelector('aside');
const btnX = document.querySelector('.btnX');
const humberger = document.querySelector('.humberger');

humberger.addEventListener('click',() => {
    aside.style.animation = "slide-gauche 2s ease";
    setTimeout(() => {
        aside.classList.add("afficher");
    }, 1990);
    aside.style.zIndex = "100";
});

btnX.addEventListener('click',() => {
    aside.style.animation = "slide-droite 2s ease";
    setTimeout(() => {
        aside.classList.remove("afficher");
    }, 1990);
})
