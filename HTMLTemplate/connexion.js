
document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("form");
    const email = document.querySelector("input[name='email']");
    const mdp = document.querySelector("input[name='mdp']");

    form.addEventListener("submit", (e) => {

        
        if (email.value.trim() === "") {
            alert("Veuillez entrer votre email.");
            e.preventDefault();
            return;
        }

        
        if (mdp.value.trim() === "") {
            alert("Veuillez entrer votre mot de passe.");
            e.preventDefault();
            return;
        }

        
        const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!regexEmail.test(email.value)) {
            alert("Veuillez entrer un email valide.");
            e.preventDefault();
            return;
        }
    });
});
