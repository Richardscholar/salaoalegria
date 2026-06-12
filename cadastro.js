function cadastrar() {

    let idusuario, email, telefone, senha;

    idusuario = Number(document.getElementById("idusuario").value);
    email = document.getElementById("email").value;
    telefone = document.getElementById("telefone").value;
    senha = document.getElementById("senha").value;


    if (idusuario == "" || email == "" || telefone == "" || senha == "") {
        alert("Preencha todos os campos");
        return false;
    }

    alert("Cadastro realizado com sucesso");
    window.location.href = "menu.html";
    return true;

}