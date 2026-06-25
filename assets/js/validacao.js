document.addEventListener('DOMContentLoaded', function () {
  const formTarefa = document.querySelector('#form-tarefa');
  const formulariosExcluir = document.querySelectorAll('.form-excluir');
  const linksIndisponiveis = document.querySelectorAll('[data-indisponivel]');

  linksIndisponiveis.forEach(function (link) {
    link.addEventListener('click', function (event) {
      event.preventDefault();
      alert('Funcionalidade não disponível neste trabalho.');
    });
  });

  formulariosExcluir.forEach(function (formulario) {
    formulario.addEventListener('submit', function (event) {
      const confirmou = confirm('Deseja realmente excluir esta tarefa?');

      if (!confirmou) {
        event.preventDefault();
      }
    });
  });

  if (!formTarefa) {
    return;
  }

  formTarefa.addEventListener('submit', function (event) {
    const campoPrazo = document.querySelector('#prazo');
    const prazo = campoPrazo.value;

    if (!prazo) {
      alert('Informe uma data de prazo.');
      event.preventDefault();
      campoPrazo.focus();
      return;
    }

    const dataPrazo = new Date(prazo + 'T00:00:00');

    if (Number.isNaN(dataPrazo.getTime())) {
      alert('Informe uma data válida.');
      event.preventDefault();
      campoPrazo.focus();
      return;
    }

    const hoje = new Date();
    hoje.setHours(0, 0, 0, 0);

    if (dataPrazo < hoje) {
      alert('O prazo não pode ser anterior à data atual.');
      event.preventDefault();
      campoPrazo.focus();
    }
  });
});
