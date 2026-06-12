function logar() {

    let idusuario, email, telefone, senha;

    email = document.getElementById("email").value;
    senha = document.getElementById("email").value;

    if (email == "" || senha == "") {
        alert("Preencha os campos");
        return false;
    }

    alert("Logado com Sucesso");
    window.location.href = "menu.html";
    return true;


}