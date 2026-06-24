let tarefas = [];

function entrar(event) {
  event.preventDefault();

  const usuario = document.getElementById("usuario").value;

  localStorage.setItem("usuario", usuario);

  window.location.href = "tarefas.html";
}

function carregarUsuario() {
  const nome = localStorage.getItem("usuario");

  if (document.getElementById("nomeUsuario")) {
    document.getElementById("nomeUsuario").innerText = nome || "Usuário";
  }
}

function mostrarFormulario() {
  const formulario = document.getElementById("formulario");
  formulario.style.display = "block";
}

function adicionarTarefa() {
  const titulo = document.getElementById("titulo").value;
  const prazo = document.getElementById("prazo").value;
  const observacao = document.getElementById("observacao").value;

  if (titulo === "" || prazo === "") {
    alert("Preencha o nome da tarefa e o prazo.");
    return;
  }

  const hoje = new Date();
  hoje.setHours(0, 0, 0, 0);

  const dataPrazo = new Date(prazo);

  if (dataPrazo < hoje) {
    alert("Data incorreta! O prazo não pode ser anterior ao dia atual.");
    return;
  }

  tarefas.push({
    titulo: titulo,
    prazo: prazo,
    observacao: observacao
  });

  limparFormulario();
  listarTarefas();
}

function listarTarefas() {
  const lista = document.getElementById("listaTarefas");
  lista.innerHTML = "";

  tarefas.forEach((tarefa, index) => {
    lista.innerHTML += `
      <div class="tarefa">
        <input type="checkbox" data-index="${index}">
        <span>${tarefa.titulo}</span>
        <span>${formatarData(tarefa.prazo)}</span>
        <span>${tarefa.observacao}</span>
      </div>
    `;
  });

  mostrarUrgente();
}

function excluirSelecionadas() {
  const selecionadas = document.querySelectorAll(".tarefa input:checked");

  const indices = Array.from(selecionadas).map(item => Number(item.dataset.index));

  tarefas = tarefas.filter((_, index) => !indices.includes(index));

  listarTarefas();
}

function mostrarUrgente() {
  const card = document.getElementById("cardUrgente");

  if (tarefas.length === 0) {
    card.innerHTML = "Nenhuma tarefa cadastrada";
    return;
  }

  const maisUrgente = tarefas[0];

  card.innerHTML = `
    <strong>${maisUrgente.titulo}</strong><br>
    ${maisUrgente.observacao}<br>
    ${formatarData(maisUrgente.prazo)}
  `;
}

function limparFormulario() {
  document.getElementById("titulo").value = "";
  document.getElementById("prazo").value = "";
  document.getElementById("observacao").value = "";
}

function formatarData(data) {
  const partes = data.split("-");
  return `${partes[2]}/${partes[1]}/${partes[0]}`;
}

carregarUsuario();