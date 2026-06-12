function salvar() {

    let idlocacao,status,observacao,horario,data_dia;

    idlocacao = Number(document.getElementById("idlocacao").value);
    status = document.getElementById("statu").value;
    observacao = document.getElementById("observacao").value;
    horario = document.getElementById("horario").value;
    data_dia = document.getElementById("data_dia").value;

    if (idlocacao == ""){
        alert("Preencha todos os campos");
        return false;
    } else if (status == "") {
        alert("Preencha todos os campos");
        return false;
    } else if (observacao == ""){
        alert("Preencha todos os campos");
        return false;
    } else if (horario == "") {
        alert("Preencha todos os campos");
        return false;
    } else if (data_dia == "") {
        alert("Preencha todos os campos");
        return false;
    }

    alert("Salvo com sucesso");
    return true;

}