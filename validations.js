function validarFormulario() {
    const email = document.querySelector("input[name='email']").value;

    if (!email.includes("@")) {
        alert("Email inválido");
        return false;
    }

    return true;
}