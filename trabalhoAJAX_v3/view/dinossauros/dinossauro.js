const urlBase = "../..";
const selDieta = document.querySelector("#selDieta");
const selLocomocao = document.querySelector("#selLocomocao");
const selPeriodo = document.querySelector("#selPeriodo");
const divMsgErro = document.getElementById("divMsgErro");

listarOpcoesAssinc(selDieta, "dieta");
listarOpcoesAssinc(selLocomocao, "locomocao");
listarOpcoesAssinc(selPeriodo, "periodo");

function listarOpcoesAssinc(select, tipo) {
    select.innerHTML = "";

    criarOpcao(select, 0, "---Selecione---");

    const url = urlBase + "/api/listar_opcoes.php?tipo=" + tipo;

    const idSelecionada = select.getAttribute("idSelecionada");

    var xhttp = new XMLHttpRequest();
    xhttp.open("GET", url, true);

    xhttp.onload = function() {
        var json = xhttp.responseText;

        var lista = JSON.parse(json);
        lista.forEach(item => {
            criarOpcao(select, item.id, item.descricao, idSelecionada);
        });
    }

    xhttp.send();
}

function criarOpcao(select, id, descricao, idSelecionada=-1) {
    var option = document.createElement("option");
    option.value = id;
    option.innerHTML = descricao;

    if(id == idSelecionada)
        option.selected = true;

    select.appendChild(option);
}

function gravarAjax() {
    var dados = new FormData();
    dados.append("id", document.querySelector("input[name='id']").value);
    dados.append("nome", document.querySelector("#txtNome").value);
    dados.append("altura", document.querySelector("#txtAltura").value);
    dados.append("comprimento", document.querySelector("#txtComprimento").value);
    dados.append("velocidade", document.querySelector("#txtVelocidade").value);
    dados.append("id_dieta", selDieta.value);
    dados.append("id_locomocao", selLocomocao.value);
    dados.append("id_periodo", selPeriodo.value);
    dados.append("foto", document.querySelector("#txtFoto").value);

    const url = urlBase + "/api/salvar_dinossauro.php";

    var xhttp = new XMLHttpRequest();
    xhttp.open("POST", url);

    xhttp.onload = function() {
        var resposta = xhttp.responseText.trim();

        if(resposta != "") {
            divMsgErro.innerHTML = resposta;
            divMsgErro.style.display = "block";
        } else {
            window.location = "listar.php";
        }
    }

    xhttp.send(dados);
}