
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("form-inscription");
    if (!form) return;

    const nom = form.querySelector("input[name='nom']");
    const email = form.querySelector("input[name='email']");
    const mdp = form.querySelector("input[name='mdp']");
    const mdp2 = form.querySelector("input[name='mdp2']");

    form.addEventListener("submit", (e) => {

        
        if (nom.value.trim() === "") {
            alert("Veuillez entrer votre nom.");
            e.preventDefault();
            return;
        }

        
        if (email.value.trim() === "") {
            alert("Veuillez entrer votre email.");
            e.preventDefault();
            return;
        }

        
        const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!regexEmail.test(email.value)) {
            alert("Veuillez entrer un email valide.");
            e.preventDefault();
            return;
        }

        
        if (mdp.value.trim() === "") {
            alert("Veuillez entrer un mot de passe.");
            e.preventDefault();
            return;
        }

        
        if (mdp2.value.trim() === "") {
            alert("Veuillez confirmer votre mot de passe.");
            e.preventDefault();
            return;
        }

        
        if (mdp.value !== mdp2.value) {
            alert("Les mots de passe ne correspondent pas.");
            e.preventDefault();
            return;
        }
    });
});
