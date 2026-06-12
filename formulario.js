function salvar() {

    let nome,telefone,email,cpf,data;

    nome = document.getElementById("nome").value;
    telefone = document.getElementById("telefone").value;
    email = document.getElementById("email").value;
    cpf = Number(document.getElementById("cpf").value);
    datas = document.getElementById("datas").value;

    if (nome == "") {
        alert("Preencha todos os campos");
        return false;
    } else if (telefone == ""){
        alert("Preencha todos os campos");
        return false;
    } else if (email == "") {
        alert("Preencha todos os campos");
        return false;
    } else if (cpf == "") {
        alert("Preencha todos os campos");
        return false;
    } else if (data == "") {
        alert("Preencha todos os campos");
        return false;
    }

    alert("Salvo com Sucesso");
    return true;

}